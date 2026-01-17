<?php

namespace App\Http\Controllers;

use App\Models\Pterodactyl\Egg;
use App\Models\Pterodactyl\Location;
use App\Models\Pterodactyl\Nest;
use App\Models\Pterodactyl\Node;
use App\Models\Product;
use App\Models\Server;
use App\Models\User;
use App\Models\Payment;
use App\Enums\PaymentStatus;
use App\Jobs\HandlePaidInvoiceJob;
use App\Notifications\ServerCreationError;
use App\Settings\DiscordSettings;
use Carbon\Carbon;
use App\Settings\UserSettings;
use App\Settings\ServerSettings;
use App\Settings\PterodactylSettings;
use App\Classes\PterodactylClient;
use App\Enums\BillingPriority;
use App\Settings\GeneralSettings;
use App\Services\Billing\BillingPeriod;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Client\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Request as FacadesRequest;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class ServerController extends Controller
{
    private const CREATE_PERMISSION = 'user.server.create';
    private const UPGRADE_PERMISSION = 'user.server.upgrade';
    private const BILLING_PERIODS = BillingPeriod::PERIODS;

    private PterodactylClient $pterodactyl;
    private PterodactylSettings $pteroSettings;
    private GeneralSettings $generalSettings;
    private ServerSettings $serverSettings;
    private UserSettings $userSettings;
    private DiscordSettings $discordSettings;

    public function __construct(
        PterodactylSettings $pteroSettings,
        GeneralSettings $generalSettings,
        ServerSettings $serverSettings,
        UserSettings $userSettings,
        DiscordSettings $discordSettings
    ) {
        $this->pteroSettings = $pteroSettings;
        $this->pterodactyl = new PterodactylClient($pteroSettings);
        $this->generalSettings = $generalSettings;
        $this->serverSettings = $serverSettings;
        $this->userSettings = $userSettings;
        $this->discordSettings = $discordSettings;
    }

    public function index(): \Illuminate\View\View
    {
        $servers = $this->getServersWithInfo();

        return view('servers.index')->with([
            'servers' => $servers,
            'pterodactyl_url' => $this->pteroSettings->panel_url,
            'phpmyadmin_url' => $this->generalSettings->phpmyadmin_url
        ]);
    }

    public function create(): \Illuminate\View\View|RedirectResponse
    {
        $this->checkPermission(self::CREATE_PERMISSION);

        $validationResult = $this->validateServerCreation(app(Request::class));
        if ($validationResult) {
            return $validationResult;
        }

        return view('servers.create')->with([
            'productCount' => Product::where('disabled', false)->count(),
            'nodeCount' => Node::whereHas('products', function (Builder $builder) {
                $builder->where('disabled', false);
            })->count(),
            'nests' => Nest::whereHas('eggs', function (Builder $builder) {
                $builder->whereHas('products', function (Builder $builder) {
                    $builder->where('disabled', false);
                });
            })->get(),
            'locations' => Location::all(),
            'eggs' => Egg::whereHas('products', function (Builder $builder) {
                $builder->where('disabled', false);
            })->get(),
            'user' => Auth::user(),
            'server_creation_enabled' => $this->serverSettings->creation_enabled,
            'location_description_enabled' => $this->serverSettings->location_description_enabled,
            'store_enabled' => $this->generalSettings->store_enabled,
            'periods' => self::BILLING_PERIODS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        return $this->purchase($request);
    }

    private function validateServerCreation(Request $request): ?RedirectResponse
    {
        $user = Auth::user();

        if ($user->servers()->count() >= $user->server_limit) {
            return redirect()->route('servers.index')
                ->with('error', __('Server limit reached!'));
        }

        if ($request->has('product')) {
            $product = Product::findOrFail($request->input('product'));

            $validationResult = $this->validateProductRequirements($product, $request);
            if ($validationResult !== true) {
                return redirect()->route('servers.index')
                    ->with('error', $validationResult);
            }
        }

        if (!$this->validateUserRequirements()) {
            return redirect()->route('profile.index')
                ->with('error', __('User requirements not met'));
        }

        return null;
    }

    private function validateProductRequirements(Product $product, Request $request): string|bool
    {
        $location = $request->input('location');
        $requestedMemory = $request->input('memory');
        $requestedDisk = $request->input('disk');
        $availableNode = $this->findAvailableNode($location, $product, $requestedMemory, $requestedDisk);

        if (!$availableNode) {
            return __("The chosen location doesn't have the required memory or disk left to allocate this product.");
        }

        $user = Auth::user();
        $productCount = $user->servers()->where("product_id", $product->id)->count();
        if ($productCount >= $product->serverlimit && $product->serverlimit != 0) {
            return __('You can not create any more Servers with this product!');
        }

        return true;
    }

    private function validateUserRequirements(): bool
    {
        $user = Auth::user();

        if ($this->userSettings->force_email_verification && !$user->hasVerifiedEmail()) {
            return false;
        }

        if (!$this->serverSettings->creation_enabled && $user->cannot("admin.servers.bypass_creation_enabled")) {
            return false;
        }

        if ($this->userSettings->force_discord_verification && !$user->discordUser) {
            return false;
        }

        return true;
    }

    private function getServersWithInfo(): \Illuminate\Database\Eloquent\Collection
    {
        $servers = Auth::user()->servers;

        foreach ($servers as $server) {
            $serverInfo = $this->pterodactyl->getServerAttributes($server->pterodactyl_id);
            if (!$serverInfo) continue;

            $this->updateServerInfo($server, $serverInfo);
        }

        return $servers;
    }

    private function updateServerInfo(Server $server, array $serverInfo): void
    {
        try {
            if (!isset($serverInfo['relationships'])) {
                return;
            }

            $relationships = $serverInfo['relationships'];
            $locationAttrs = $relationships['location']['attributes'] ?? [];
            $eggAttrs = $relationships['egg']['attributes'] ?? [];
            $nestAttrs = $relationships['nest']['attributes'] ?? [];
            $nodeAttrs = $relationships['node']['attributes'] ?? [];

            $server->location = $locationAttrs['long'] ?? $locationAttrs['short'] ?? null;
            $server->egg = $eggAttrs['name'] ?? null;
            $server->nest = $nestAttrs['name'] ?? null;
            $server->node = $nodeAttrs['name'] ?? null;

            if (isset($serverInfo['name']) && $server->name !== $serverInfo['name']) {
                $server->name = $serverInfo['name'];
                $server->save();
            }

            if ($server->product_id) {
                $server->setRelation('product', Product::find($server->product_id));
            }
        } catch (Exception $e) {
            Log::error('Failed to update server info', [
                'server_id' => $server->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    private function createServer(Request $request): ?Server
    {
        $product = Product::findOrFail($request->input('product'));
        $egg = $product->eggs()->findOrFail($request->input('egg'));
        $node = $this->findAvailableNode($request->input('location'), $product);

        if (!$node) return null;

        $server = $request->user()->servers()->create([
            'name' => $request->input('name'),
            'product_id' => $product->id,
            'last_billed' => Carbon::now(),
            'billing_priority' => $request->input('billing_priority', $product->default_billing_priority),
        ]);

        $allocationId = $this->pterodactyl->getFreeAllocationId($node);
        if (!$allocationId) {
            Log::error('No AllocationID found.', [
                'server_id' => $server->id,
                'node_id' => $node->id,
            ]);
            $server->delete();
            return null;
        }

        $response = $this->pterodactyl->createServer($server, $egg, $allocationId, $request->input('egg_variables'));
        if ($response->failed()) {
            Log::error('Failed to create server on Pterodactyl', [
                'server_id' => $server->id,
                'status' => $response->status(),
                'error' => $response->json()
            ]);
            $server->delete();
            return null;
        }

        $serverAttributes = $response->json()['attributes'];
        $server->update([
            'pterodactyl_id' => $serverAttributes['id'],
            'identifier' => $serverAttributes['identifier']
        ]);

        return $server;
    }

    public function destroy(Server $server): RedirectResponse
    {
        if ($server->user_id !== Auth::id()) {
            return back()->with('error', __('This is not your Server!'));
        }

        try {
            $serverInfo = $this->pterodactyl->getServerAttributes($server->pterodactyl_id);

            if (!$serverInfo) {
                throw new Exception("Server not found on Pterodactyl panel");
            }

            $this->handleServerDeletion($server);

            return redirect()->route('servers.index')
                ->with('success', __('Server removed'));
        } catch (Exception $e) {
            Log::error('Server deletion failed', [
                'server_id' => $server->id,
                'pterodactyl_id' => $server->pterodactyl_id,
                'error' => $e->getMessage()
            ]);

            return redirect()->route('servers.index')
                ->with('error', __('Server removal failed: ') . $e->getMessage());
        }
    }

    private function handleServerDeletion(Server $server): void
    {
        DB::transaction(function () use ($server) {
            $server = Server::lockForUpdate()->find($server->id);
            if (!$server) {
                return;
            }

            if ($server->paid_until) {
                $periodSeconds = BillingPeriod::secondsFor((string) $server->period_key);
                $remainingSeconds = max(0, $server->paid_until->timestamp - now()->timestamp);
                $ratio = $periodSeconds > 0 ? ($remainingSeconds / $periodSeconds) : 0;
                $refundAmount = (int) round($server->period_price * $ratio);

                if ($refundAmount > 0) {
                    $user = User::lockForUpdate()->find($server->user_id);
                    $user->increment('wallet_balance', $refundAmount);
                }
            }

            $server->delete();
        });
    }

    public function cancel(Server $server): RedirectResponse
    {
        if ($server->user_id !== Auth::id()) {
            return back()->with('error', __('This is not your Server!'));
        }

        try {
            $server->update(['canceled' => now()]);
            return redirect()->route('servers.index')
                ->with('success', __('Server canceled'));
        } catch (Exception $e) {
            return redirect()->route('servers.index')
                ->with('error', __('Server cancellation failed: ') . $e->getMessage());
        }
    }

    public function show(Server $server): \Illuminate\View\View
    {
        if ($server->user_id !== Auth::id()) {
            return back()->with('error', __('This is not your Server!'));
        }

        $serverAttributes = $this->pterodactyl->getServerAttributes($server->pterodactyl_id);
        $upgradeOptions = $this->getUpgradeOptions($server, $serverAttributes);
        return view('servers.settings')->with([
            'server' => $server,
            'serverAttributes' => $serverAttributes,
            'products' => $upgradeOptions,
            'server_enable_upgrade' => $this->serverSettings->enable_upgrade,
            'location_description_enabled' => $this->serverSettings->location_description_enabled,
            'periods' => self::BILLING_PERIODS,
        ]);
    }

    private function getUpgradeOptions(Server $server, array $serverInfo): \Illuminate\Database\Eloquent\Collection
    {
        $currentProduct = Product::find($server->product_id);
        $nodeId = $serverInfo['relationships']['node']['attributes']['id'];
        $pteroNode = $this->pterodactyl->getNode($nodeId);
        $currentEgg = $serverInfo['egg'];

        //$currentProductEggs = $currentProduct->eggs->pluck('id')->toArray();

        return Product::orderBy('created_at')
            ->with('nodes')->with('eggs')
            ->whereHas('nodes', function (Builder $builder) use ($nodeId) {
                $builder->where('id', $nodeId);
            })
            ->whereHas('eggs', function (Builder $builder) use ($currentEgg) {
                $builder->where('id', $currentEgg);
            })
            ->get()
            ->map(function ($product) use ($currentProduct, $pteroNode) {
                $product->eggs = $product->eggs->pluck('name')->toArray();

                $memoryDiff = $product->memory - $currentProduct->memory;
                $diskDiff = $product->disk - $currentProduct->disk;

                $maxMemory = ($pteroNode['memory'] * ($pteroNode['memory_overallocate'] + 100) / 100);
                $maxDisk = ($pteroNode['disk'] * ($pteroNode['disk_overallocate'] + 100) / 100);

                if ($memoryDiff > $maxMemory - $pteroNode['allocated_resources']['memory'] ||
                    $diskDiff > $maxDisk - $pteroNode['allocated_resources']['disk']) {
                    $product->doesNotFit = true;
                }

                return $product;
            });
    }

    public function upgrade(Server $server, Request $request): RedirectResponse
    {
        $this->checkPermission(self::UPGRADE_PERMISSION);

        if ($server->user_id !== Auth::id()) {
            return redirect()->route('servers.index')
                ->with('error', __('This is not your Server!'));
        }

        if (!$request->has('product_upgrade')) {
            return redirect()->route('servers.show', ['server' => $server->id])
                ->with('error', __('No product selected for upgrade'));
        }

        $oldProduct = Product::find($server->product->id);
        $newProduct = Product::find($request->product_upgrade);

        if (!$newProduct) {
            return redirect()->route('servers.show', ['server' => $server->id])
                ->with('error', __('Selected product not found'));
        }

        if (!$this->validateUpgrade($server, $oldProduct, $newProduct)) {
            return redirect()->route('servers.show', ['server' => $server->id])
                ->with('error', __('Insufficient resources for upgrade'));
        }

        try {
            if (!$this->validateResourceWithinLimit($request->input('cpu'), $newProduct->cpu) ||
                !$this->validateResourceWithinLimit($request->input('memory'), $newProduct->memory) ||
                !$this->validateResourceWithinLimit($request->input('disk'), $newProduct->disk)) {
                return redirect()->route('servers.show', ['server' => $server->id])
                    ->with('error', __('Requested resources exceed the plan limits.'));
            }

            return $this->processUpgrade($server, $oldProduct, $newProduct, $request);
        } catch (Exception $e) {
            Log::error('Server upgrade failed', [
                'server_id' => $server->id,
                'old_product' => $oldProduct->id,
                'new_product' => $newProduct->id,
                'error' => $e->getMessage()
            ]);

            return redirect()->route('servers.show', ['server' => $server->id])
                ->with('error', __('Upgrade failed: ') . $e->getMessage());
        }
    }

    public function updateBillingPriority(Server $server, Request $request): RedirectResponse
    {
        $data = $request->validate([
            'billing_priority' => ['required', new Enum(BillingPriority::class)],
        ]);

        if ($server->user_id !== Auth::id()) {
            return redirect()->route('servers.index')
                ->with('error', __('This is not your Server!'));
        }

        $server->update($data);

        return redirect()->route('servers.show', ['server' => $server->id])
            ->with('success', __('Billing priority updated successfully'));
    }

    private function validateUpgrade(Server $server, Product $oldProduct, Product $newProduct): bool
    {
        if (!$server->product) {
            return false;
        }

        $serverInfo = $this->pterodactyl->getServerAttributes($server->pterodactyl_id);
        if (!$serverInfo) {
            return false;
        }

        $nodeId = $serverInfo['relationships']['node']['attributes']['id'];
        $node = Node::findOrFail($nodeId);

        // Check node resources
        $requireMemory = $newProduct->memory - $oldProduct->memory;
        $requireDisk = $newProduct->disk - $oldProduct->disk;
        if (!$this->pterodactyl->checkNodeResources($node, $requireMemory, $requireDisk)) {
            return false;
        }

        return true;
    }

    private function processUpgrade(Server $server, Product $oldProduct, Product $newProduct, Request $request): RedirectResponse
    {
        $periodKey = $request->input('period_key', $server->period_key ?? 'month');
        $periodSeconds = BillingPeriod::secondsFor($periodKey);
        $remaining = $server->paid_until ? max(0, $server->paid_until->timestamp - now()->timestamp) : 0;
        $oldPeriodSeconds = BillingPeriod::secondsFor((string) $server->period_key);
        $oldRemainingValue = $oldPeriodSeconds > 0
            ? (int) round($server->period_price * ($remaining / $oldPeriodSeconds))
            : 0;
        $newRemainingCost = (int) round($newProduct->price * ($remaining / BillingPeriod::MONTH_SECONDS));
        $upgradeDue = max(0, $newRemainingCost - $oldRemainingValue);

        if ($upgradeDue === 0) {
            $this->applyUpgrade($server, $newProduct, $request);
            return redirect()->route('servers.show', ['server' => $server->id])
                ->with('success', __('Server Successfully Upgraded'));
        }

        $payment = Payment::create([
            'user_id' => $server->user_id,
            'payment_id' => null,
            'payment_method' => null,
            'type' => 'server-upgrade',
            'status' => PaymentStatus::OPEN,
            'amount' => $upgradeDue,
            'price' => $upgradeDue,
            'tax_value' => 0,
            'tax_percent' => 0,
            'total_price' => $upgradeDue,
            'currency_code' => 'EGP',
            'shop_item_product_id' => null,
            'meta' => [
                'action' => 'upgrade',
                'user_id' => $server->user_id,
                'server_id' => $server->id,
                'product_id' => $newProduct->id,
                'period_key' => $periodKey,
                'period_seconds' => $periodSeconds,
                'amount' => $upgradeDue,
                'currency' => 'EGP',
                'requested_resources' => [
                    'cpu' => $request->input('cpu'),
                    'memory' => $request->input('memory'),
                    'disk' => $request->input('disk'),
                ],
                'allocation' => $this->pterodactyl->getServerAttributes($server->pterodactyl_id)['allocation'],
            ],
        ]);

        $user = $request->user();
        if ($user->wallet_balance >= $upgradeDue) {
            $user->decrement('wallet_balance', $upgradeDue);
            $payment->update([
                'status' => PaymentStatus::PAID,
                'payment_method' => 'wallet',
                'gateway_transaction_id' => 'wallet-' . $payment->id,
            ]);
            HandlePaidInvoiceJob::dispatch($payment->id);

            return redirect()->route('servers.show', ['server' => $server->id])
                ->with('success', __('Upgrade paid from wallet. Applying changes now.'));
        }

        return redirect()->route('checkout.show', ['payment' => $payment->id]);
    }

    private function calculateRefund(Server $server, Product $oldProduct): float
    {
        $billingPeriod = $oldProduct->billing_period;
        $billingPeriodSeconds = self::BILLING_PERIODS[$billingPeriod] ?? BillingPeriod::MONTH_SECONDS;
        $timeUsed = now()->diffInSeconds($server->last_billed, true);

        return $oldProduct->price - ($oldProduct->price * ($timeUsed / $billingPeriodSeconds));
    }

    public function purchase(Request $request): RedirectResponse
    {
        $this->checkPermission(self::CREATE_PERMISSION);

        $validationResult = $this->validateServerCreation($request);
        if ($validationResult) {
            return $validationResult;
        }

        $request->validate([
            'name' => 'required|max:191',
            'location' => 'required|exists:locations,id',
            'egg' => 'required|exists:eggs,id',
            'product' => 'required|exists:products,id',
            'period_key' => ['required', 'string', Rule::in(array_keys(self::BILLING_PERIODS))],
            'egg_variables' => 'nullable|string',
            'billing_priority' => ['nullable', new Enum(BillingPriority::class)],
            'cpu' => 'nullable|integer|min:1',
            'memory' => 'nullable|integer|min:1',
            'disk' => 'nullable|integer|min:1',
        ]);

        $product = Product::findOrFail($request->input('product'));
        $periodKey = $request->input('period_key');
        $periodSeconds = BillingPeriod::secondsFor($periodKey);
        $amount = BillingPeriod::amountForPeriod($product->price, $periodKey);
        $currency = 'EGP';

        $requestedResources = [
            'cpu' => $this->clampResource($request->input('cpu'), $product->cpu),
            'memory' => $this->clampResource($request->input('memory'), $product->memory),
            'disk' => $this->clampResource($request->input('disk'), $product->disk),
        ];

        if (!$this->validateResourceWithinLimit($request->input('cpu'), $product->cpu) ||
            !$this->validateResourceWithinLimit($request->input('memory'), $product->memory) ||
            !$this->validateResourceWithinLimit($request->input('disk'), $product->disk)) {
            return back()->with('error', __('Requested resources exceed the plan limits.'));
        }

        $user = $request->user();

        $payment = Payment::create([
            'user_id' => $user->id,
            'payment_id' => null,
            'payment_method' => null,
            'type' => 'server-purchase',
            'status' => PaymentStatus::OPEN,
            'amount' => $amount,
            'price' => $amount,
            'tax_value' => 0,
            'tax_percent' => 0,
            'total_price' => $amount,
            'currency_code' => $currency,
            'shop_item_product_id' => null,
            'meta' => [
                'action' => 'purchase',
                'user_id' => $user->id,
                'product_id' => $product->id,
                'period_key' => $periodKey,
                'period_seconds' => $periodSeconds,
                'amount' => $amount,
                'currency' => $currency,
                'requested_resources' => $requestedResources,
                'location_id' => $request->input('location'),
                'egg_id' => $request->input('egg'),
                'name' => $request->input('name'),
                'billing_priority' => $request->input('billing_priority', $product->default_billing_priority),
                'egg_variables' => $request->input('egg_variables'),
            ],
        ]);

        if ($user->wallet_balance >= $amount) {
            $user->decrement('wallet_balance', $amount);
            $payment->update([
                'status' => PaymentStatus::PAID,
                'payment_method' => 'wallet',
                'gateway_transaction_id' => 'wallet-' . $payment->id,
            ]);
            HandlePaidInvoiceJob::dispatch($payment->id);

            return redirect()->route('servers.index')->with('success', __('Payment completed from wallet. Provisioning your server now.'));
        }

        return redirect()->route('checkout.show', ['payment' => $payment->id]);
    }

    public function renew(Server $server, Request $request): RedirectResponse
    {
        if ($server->user_id !== Auth::id()) {
            return back()->with('error', __('This is not your Server!'));
        }

        $request->validate([
            'period_key' => ['required', 'string', Rule::in(array_keys(self::BILLING_PERIODS))],
        ]);

        $periodKey = $request->input('period_key');
        $periodSeconds = BillingPeriod::secondsFor($periodKey);
        $amount = BillingPeriod::amountForPeriod($server->product->price, $periodKey);
        $currency = 'EGP';

        $payment = Payment::create([
            'user_id' => $server->user_id,
            'payment_method' => null,
            'type' => 'server-renew',
            'status' => PaymentStatus::OPEN,
            'amount' => $amount,
            'price' => $amount,
            'tax_value' => 0,
            'tax_percent' => 0,
            'total_price' => $amount,
            'currency_code' => $currency,
            'shop_item_product_id' => null,
            'meta' => [
                'action' => 'renew',
                'user_id' => $server->user_id,
                'server_id' => $server->id,
                'period_key' => $periodKey,
                'period_seconds' => $periodSeconds,
                'amount' => $amount,
                'currency' => $currency,
            ],
        ]);

        $user = $request->user();
        if ($user->wallet_balance >= $amount) {
            $user->decrement('wallet_balance', $amount);
            $payment->update([
                'status' => PaymentStatus::PAID,
                'payment_method' => 'wallet',
                'gateway_transaction_id' => 'wallet-' . $payment->id,
            ]);
            HandlePaidInvoiceJob::dispatch($payment->id);

            return redirect()->route('servers.show', ['server' => $server->id])
                ->with('success', __('Server renewed from wallet balance.'));
        }

        return redirect()->route('checkout.show', ['payment' => $payment->id]);
    }

    public function updateResources(Server $server, Request $request): RedirectResponse
    {
        if ($server->user_id !== Auth::id()) {
            return back()->with('error', __('This is not your Server!'));
        }

        $product = $server->product;
        $request->validate([
            'cpu' => 'required|integer|min:1',
            'memory' => 'required|integer|min:1',
            'disk' => 'required|integer|min:1',
        ]);

        $cpu = $this->clampResource($request->input('cpu'), $product->cpu);
        $memory = $this->clampResource($request->input('memory'), $product->memory);
        $disk = $this->clampResource($request->input('disk'), $product->disk);

        $server->allocation = $this->pterodactyl->getServerAttributes($server->pterodactyl_id)['allocation'];
        $response = $this->pterodactyl->updateServerBuild($server, $product, [
            'cpu' => $cpu,
            'memory' => $memory,
            'disk' => $disk,
        ]);

        if ($response->failed()) {
            Log::error('Failed to update server resources', [
                'server_id' => $server->id,
                'status' => $response->status(),
                'error' => $response->json(),
            ]);

            return back()->with('error', __('Failed to update server resources.'));
        }

        $server->update([
            'custom_cpu' => $cpu,
            'custom_memory' => $memory,
            'custom_disk' => $disk,
        ]);

        return back()->with('success', __('Server resources updated.'));
    }

    private function clampResource(?int $value, int $limit): ?int
    {
        if ($limit === 0) {
            return $value;
        }

        if ($value === null) {
            return $limit;
        }

        return min($value, $limit);
    }

    private function validateResourceWithinLimit(?int $value, int $limit): bool
    {
        if ($value === null) {
            return true;
        }

        if ($limit === 0) {
            return true;
        }

        return $value <= $limit;
    }

    private function applyUpgrade(Server $server, Product $newProduct, Request $request): void
    {
        $server->allocation = $this->pterodactyl->getServerAttributes($server->pterodactyl_id)['allocation'];

        $cpu = $this->clampResource($request->input('cpu'), $newProduct->cpu);
        $memory = $this->clampResource($request->input('memory'), $newProduct->memory);
        $disk = $this->clampResource($request->input('disk'), $newProduct->disk);

        $response = $this->pterodactyl->updateServerBuild($server, $newProduct, [
            'cpu' => $cpu,
            'memory' => $memory,
            'disk' => $disk,
        ]);

        if ($response->failed()) {
            throw new Exception('Failed to update server on Pterodactyl');
        }

        $restartResponse = $this->pterodactyl->powerAction($server, 'restart');
        if ($restartResponse->failed()) {
            throw new Exception('Could not restart the server: ' . $restartResponse->json()['errors'][0]['detail']);
        }

        unset($server->allocation);
        $server->update([
            'product_id' => $newProduct->id,
            'updated_at' => now(),
            'last_billed' => now(),
            'canceled' => null,
            'custom_cpu' => $cpu,
            'custom_memory' => $memory,
            'custom_disk' => $disk,
        ]);
    }

    private function findAvailableNode(string $locationId, Product $product, ?int $memoryOverride = null, ?int $diskOverride = null): ?Node
    {
        $nodes = Node::where('location_id', $locationId)
            ->whereHas('products', fn($q) => $q->where('product_id', $product->id))
            ->get();

        $availableNodes = $nodes->reject(function ($node) use ($product, $memoryOverride, $diskOverride) {
            return !$this->pterodactyl->checkNodeResources(
                $node,
                $memoryOverride ?? $product->memory,
                $diskOverride ?? $product->disk
            );
        });

        return $availableNodes->isEmpty() ? null : $availableNodes->first();
    }

    public function validateDeploymentVariables(Request $request)
    {
        $variables = $request->input('variables');

        $errors = [];

        foreach ($variables as $variable) {
            $rules = $variable['rules'];
            $envVariable = $variable['env_variable'];
            $filledValue = $variable['filled_value'];

            $validator = Validator::make(
                [$envVariable => $filledValue],
                [$envVariable => $rules]
            );

            $validator->setAttributeNames([
                $envVariable => $variable['name'],
            ]);

            if ($validator->fails()) {
                $errors[$envVariable] = $validator->errors()->get($envVariable);
            }
        }

        if (!empty($errors)) {
            return response()->json([
                'errors' => $errors
            ], 422);
        }

        return response()->json([
            'success' => true,
            'variables' => $variables,
        ]);
    }
}
