<?php

namespace App\Jobs;

use App\Classes\PterodactylClient;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Server;
use App\Models\User;
use App\Settings\PterodactylSettings;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class HandlePaidInvoiceJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public string $paymentId)
    {
    }

    public function handle(): void
    {
        DB::transaction(function () {
            $payment = Payment::lockForUpdate()->find($this->paymentId);
            if (!$payment || $payment->status->value !== 'paid') {
                return;
            }

            $meta = $payment->meta ?? [];
            $action = $meta['action'] ?? null;

            if (!$action) {
                Log::warning('Payment missing action meta', ['payment_id' => $payment->id]);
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
        $user = User::find($meta['user_id'] ?? null);
        if (!$user) {
            throw new ModelNotFoundException('User not found for purchase.');
        }

        $product = Product::find($meta['product_id'] ?? null);
        if (!$product) {
            throw new ModelNotFoundException('Product not found for purchase.');
        }

        $pteroSettings = new PterodactylSettings();
        $pterodactyl = new PterodactylClient($pteroSettings);

        $server = $user->servers()->create([
            'name' => $meta['name'] ?? 'New Server',
            'product_id' => $product->id,
            'last_billed' => now(),
            'billing_priority' => $meta['billing_priority'] ?? $product->default_billing_priority,
            'paid_until' => now()->addSeconds((int) $meta['period_seconds']),
            'period_price' => (int) $meta['amount'],
            'period_key' => $meta['period_key'] ?? null,
            'custom_cpu' => $meta['requested_resources']['cpu'] ?? null,
            'custom_memory' => $meta['requested_resources']['memory'] ?? null,
            'custom_disk' => $meta['requested_resources']['disk'] ?? null,
        ]);

        try {
            $node = $this->findAvailableNode($pterodactyl, $product, $meta['location_id'] ?? null, $meta['requested_resources'] ?? []);
            if (!$node) {
                throw new Exception('No available node for server purchase.');
            }

            $allocationId = $pterodactyl->getFreeAllocationId($node);
            if (!$allocationId) {
                throw new Exception('No allocation available for server purchase.');
            }

            $egg = $product->eggs()->findOrFail($meta['egg_id']);

            $server->setRelation('product', $product);
            $server->setAttribute('custom_cpu', $meta['requested_resources']['cpu'] ?? null);
            $server->setAttribute('custom_memory', $meta['requested_resources']['memory'] ?? null);
            $server->setAttribute('custom_disk', $meta['requested_resources']['disk'] ?? null);

            $response = $pterodactyl->createServer($server, $egg, $allocationId, $meta['egg_variables'] ?? null, [
                'cpu' => $meta['requested_resources']['cpu'] ?? $product->cpu,
                'memory' => $meta['requested_resources']['memory'] ?? $product->memory,
                'disk' => $meta['requested_resources']['disk'] ?? $product->disk,
            ]);

            if ($response->failed()) {
                Log::error('Failed to create server on Pterodactyl', [
                    'server_id' => $server->id,
                    'status' => $response->status(),
                    'error' => $response->json(),
                ]);
                throw new Exception('Pterodactyl server creation failed.');
            }

            $serverAttributes = $response->json()['attributes'];
            $server->update([
                'pterodactyl_id' => $serverAttributes['id'],
                'identifier' => $serverAttributes['identifier'],
            ]);

            $pterodactyl->powerAction($server, 'start');
        } catch (Exception $exception) {
            Log::error('Purchase provisioning failed', [
                'payment_id' => $payment->id,
                'server_id' => $server->id ?? null,
                'error' => $exception->getMessage(),
            ]);

            if (isset($server)) {
                $server->delete();
            }

            throw $exception;
        }
    }

    private function handleRenew(Payment $payment, array $meta): void
    {
        $server = Server::lockForUpdate()->find($meta['server_id'] ?? null);
        if (!$server) {
            throw new ModelNotFoundException('Server not found for renewal.');
        }

        $periodSeconds = (int) $meta['period_seconds'];
        $paidUntil = $server->paid_until && $server->paid_until->greaterThan(now())
            ? $server->paid_until
            : now();

        $server->update([
            'paid_until' => $paidUntil->addSeconds($periodSeconds),
            'period_price' => (int) $meta['amount'],
            'period_key' => $meta['period_key'] ?? $server->period_key,
        ]);

        if ($server->suspended && $server->paid_until && $server->paid_until->greaterThan(now())) {
            $server->unSuspend();
            $pterodactyl = new PterodactylClient(new PterodactylSettings());
            $pterodactyl->powerAction($server, 'start');
        }
    }

    private function handleUpgrade(Payment $payment, array $meta): void
    {
        $server = Server::lockForUpdate()->find($meta['server_id'] ?? null);
        if (!$server) {
            throw new ModelNotFoundException('Server not found for upgrade.');
        }

        $newProduct = Product::find($meta['product_id'] ?? null);
        if (!$newProduct) {
            throw new ModelNotFoundException('Product not found for upgrade.');
        }

        $server->allocation = $meta['allocation'] ?? null;
        $pterodactyl = new PterodactylClient(new PterodactylSettings());

        $cpu = $meta['requested_resources']['cpu'] ?? $newProduct->cpu;
        $memory = $meta['requested_resources']['memory'] ?? $newProduct->memory;
        $disk = $meta['requested_resources']['disk'] ?? $newProduct->disk;

        $response = $pterodactyl->updateServerBuild($server, $newProduct, [
            'cpu' => $cpu,
            'memory' => $memory,
            'disk' => $disk,
        ]);

        if ($response->failed()) {
            throw new Exception('Failed to update server build on Pterodactyl');
        }

        $server->update([
            'product_id' => $newProduct->id,
            'period_price' => (int) $meta['amount'],
            'period_key' => $meta['period_key'] ?? $server->period_key,
            'custom_cpu' => $meta['requested_resources']['cpu'] ?? null,
            'custom_memory' => $meta['requested_resources']['memory'] ?? null,
            'custom_disk' => $meta['requested_resources']['disk'] ?? null,
            'updated_at' => now(),
        ]);

        $pterodactyl->powerAction($server, 'restart');
    }

    private function findAvailableNode(PterodactylClient $pterodactyl, Product $product, ?string $locationId, array $requestedResources): ?\App\Models\Pterodactyl\Node
    {
        if (!$locationId) {
            return null;
        }

        $nodes = \App\Models\Pterodactyl\Node::where('location_id', $locationId)
            ->whereHas('products', fn($q) => $q->where('product_id', $product->id))
            ->get();

        foreach ($nodes as $node) {
            $requireMemory = $requestedResources['memory'] ?? $product->memory;
            $requireDisk = $requestedResources['disk'] ?? $product->disk;
            if ($pterodactyl->checkNodeResources($node, $requireMemory, $requireDisk)) {
                return $node;
            }
        }

        return null;
    }
}
