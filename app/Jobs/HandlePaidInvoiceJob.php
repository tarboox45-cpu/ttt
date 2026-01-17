<?php

namespace App\Jobs;

use App\Classes\PterodactylClient;
use App\Models\Egg;
use App\Models\Node;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Server;
use App\Models\User;
use App\Settings\PterodactylSettings;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class HandlePaidInvoiceJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private readonly string $paymentId)
    {
    }

    public function handle(): void
    {
        DB::transaction(function () {
            /** @var Payment $payment */
            $payment = Payment::whereKey($this->paymentId)->lockForUpdate()->first();
            if (!$payment || $payment->status !== \App\Enums\PaymentStatus::PAID) {
                return;
            }

            $meta = $payment->meta ?? [];
            $action = $meta['action'] ?? null;

            if (!$action) {
                Log::warning('Payment meta action missing', ['payment_id' => $payment->id]);
                return;
            }

            match ($action) {
                'purchase' => $this->handlePurchase($payment, $meta),
                'renew' => $this->handleRenew($payment, $meta),
                'upgrade' => $this->handleUpgrade($payment, $meta),
                default => Log::warning('Unknown payment action', ['payment_id' => $payment->id, 'action' => $action]),
            };
        });
    }

    private function handlePurchase(Payment $payment, array $meta): void
    {
        if (!empty($meta['server_id'])) {
            return;
        }

        $user = User::find($meta['user_id'] ?? null);
        $product = Product::find($meta['product_id'] ?? null);
        $egg = Egg::find($meta['egg_id'] ?? null);

        if (!$user || !$product || !$egg) {
            Log::error('Purchase meta missing core references', ['payment_id' => $payment->id, 'meta' => $meta]);
            return;
        }

        $ptero = new PterodactylClient(new PterodactylSettings());

        $requested = $meta['requested_resources'] ?? [];
        $server = $user->servers()->create([
            'name' => $meta['server_name'] ?? $product->name,
            'product_id' => $product->id,
            'last_billed' => now(),
            'billing_priority' => $meta['billing_priority'] ?? $product->default_billing_priority,
            'custom_cpu' => $requested['cpu'] ?? null,
            'custom_memory' => $requested['memory'] ?? null,
            'custom_disk' => $requested['disk'] ?? null,
            'paid_until' => now()->addSeconds((int) ($meta['period_seconds'] ?? 0)),
            'period_price' => (int) ($meta['amount'] ?? 0),
            'period_key' => $meta['period_key'] ?? null,
        ]);

        $node = $this->findAvailableNode((string) ($meta['location_id'] ?? ''), $product, $requested, $ptero);
        if (!$node) {
            Log::error('No available node for purchase', ['payment_id' => $payment->id, 'server_id' => $server->id]);
            $server->delete();
            return;
        }

        $allocationId = $ptero->getFreeAllocationId($node);
        if (!$allocationId) {
            Log::error('No allocation available for purchase', ['payment_id' => $payment->id, 'server_id' => $server->id]);
            $server->delete();
            return;
        }

        $response = $ptero->createServer($server, $egg, $allocationId, $meta['egg_variables'] ?? null);
        if ($response->failed()) {
            Log::error('Failed to create server on Pterodactyl', [
                'payment_id' => $payment->id,
                'server_id' => $server->id,
                'status' => $response->status(),
                'error' => $response->json(),
            ]);
            $server->delete();
            return;
        }

        $attributes = $response->json()['attributes'] ?? [];
        $server->update([
            'pterodactyl_id' => $attributes['id'] ?? null,
            'identifier' => $attributes['identifier'] ?? null,
        ]);

        $ptero->powerAction($server, 'start');

        $meta['server_id'] = $server->id;
        $payment->meta = $meta;
        $payment->save();
    }

    private function handleRenew(Payment $payment, array $meta): void
    {
        $server = Server::find($meta['server_id'] ?? null);
        if (!$server) {
            Log::warning('Renew payment missing server', ['payment_id' => $payment->id]);
            return;
        }

        $periodSeconds = (int) ($meta['period_seconds'] ?? 0);
        $base = $server->paid_until && $server->paid_until->isFuture() ? $server->paid_until : now();
        $server->paid_until = $base->copy()->addSeconds($periodSeconds);
        $server->period_price = (int) ($meta['amount'] ?? 0);
        $server->period_key = $meta['period_key'] ?? $server->period_key;
        $server->save();

        if ($server->isSuspended() && $server->paid_until && $server->paid_until->isFuture()) {
            $ptero = new PterodactylClient(new PterodactylSettings());
            try {
                $server->unSuspend();
                $ptero->powerAction($server, 'start');
            } catch (Exception $exception) {
                Log::error('Failed to unsuspend after renew', [
                    'server_id' => $server->id,
                    'error' => $exception->getMessage(),
                ]);
            }
        }
    }

    private function handleUpgrade(Payment $payment, array $meta): void
    {
        $server = Server::find($meta['server_id'] ?? null);
        $product = Product::find($meta['new_product_id'] ?? null);

        if (!$server || !$product) {
            Log::warning('Upgrade payment missing server/product', ['payment_id' => $payment->id]);
            return;
        }

        $requested = $meta['requested_resources'] ?? [];
        $ptero = new PterodactylClient(new PterodactylSettings());
        $attributes = $ptero->getServerAttributes($server->pterodactyl_id);
        $server->allocation = $attributes['allocation'] ?? null;
        $response = $ptero->updateServer($server, $product, [
            'memory' => $requested['memory'] ?? $product->memory,
            'disk' => $requested['disk'] ?? $product->disk,
            'cpu' => $requested['cpu'] ?? $product->cpu,
        ]);

        if ($response->failed()) {
            Log::error('Failed to update server build during upgrade', [
                'server_id' => $server->id,
                'payment_id' => $payment->id,
                'status' => $response->status(),
                'error' => $response->json(),
            ]);
            return;
        }

        $server->update([
            'product_id' => $product->id,
            'custom_cpu' => $requested['cpu'] ?? $server->custom_cpu,
            'custom_memory' => $requested['memory'] ?? $server->custom_memory,
            'custom_disk' => $requested['disk'] ?? $server->custom_disk,
            'period_price' => (int) ($meta['amount'] ?? $server->period_price),
            'period_key' => $meta['period_key'] ?? $server->period_key,
        ]);

        $ptero->powerAction($server, 'restart');
    }

    private function findAvailableNode(string $locationId, Product $product, array $requested, PterodactylClient $ptero): ?Node
    {
        if ($locationId === '') {
            return null;
        }

        $nodes = Node::where('location_id', $locationId)
            ->whereHas('products', fn($q) => $q->where('product_id', $product->id))
            ->get();

        $memory = (int) ($requested['memory'] ?? $product->memory);
        $disk = (int) ($requested['disk'] ?? $product->disk);

        $availableNodes = $nodes->reject(function ($node) use ($memory, $disk, $ptero) {
            return !$ptero->checkNodeResources($node, $memory, $disk);
        });

        return $availableNodes->isEmpty() ? null : $availableNodes->first();
    }
}
