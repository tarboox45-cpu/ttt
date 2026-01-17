<?php

namespace App\Http\Controllers;

use App\Models\Pterodactyl\Egg;
use App\Models\Pterodactyl\Location;
use App\Models\Pterodactyl\Nest;
use App\Models\Pterodactyl\Node;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Server;
use App\Models\User;
use App\Services\BillingService;
use App\Enums\PaymentStatus;
use App\Jobs\HandlePaidInvoiceJob;
use App\Settings\DiscordSettings;
use App\Settings\UserSettings;
use App\Settings\ServerSettings;
use App\Settings\PterodactylSettings;
use App\Classes\PterodactylClient;
use App\Enums\BillingPriority;
use App\Settings\GeneralSettings;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class ServerController extends Controller
{
    private const CREATE_PERMISSION = 'user.server.create';
    private const UPGRADE_PERMISSION = 'user.server.upgrade';
    private const BILLING_PERIODS = BillingService::PERIODS;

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
            'billing_periods' => self::BILLING_PERIODS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validationResult = $this->validateServerCreation($request);
        if ($validationResult) return $validationResult;

        $request->validate([
            'name' => 'required|max:191',
            'location' => 'required|exists:locations,id',
            'egg' => 'required|exists:eggs,id',
            'product' => 'required|exists:products,id',
            'egg_variables' => 'nullable|string',
            'billing_priority' => ['nullable', new Enum(BillingPriority::class)],
            'period_key' => ['required', Rule::in(array_keys(self::BILLING_PERIODS))],
            'cpu' => 'nullable|integer|min:1',
            'memory' => 'nullable|integer|min:1',
            'disk' => 'nullable|integer|min:1',
        ]);

        $product = Product::findOrFail($request->input('product'));
        $periodKey = $request->input('period_key');
        $periodSeconds = BillingService::periodSeconds($periodKey);
        $amount = BillingService::calculateAmount($product->getMonthlyPrice(), $periodSeconds);

        $requestedResources = $this->resolveRequestedResources($request, $product);
        if (!$this->validateRequestedResources($requestedResources, $product)) {
            return redirect()->route('servers.index')->with('error', __('Invalid resource selection.'));
        }

        $user = $request->user();
        if ($user->wallet_balance >= $amount) {
            return $this->handleWalletPurchase($user, $request, $product, $periodKey, $periodSeconds, $amount, $requestedResources);
        }

        $payment = Payment::create([
            'user_id' => $user->id,
            'payment_id' => null,
            'payment_method' => null,
            'type' => 'server',
            'status' => PaymentStatus::OPEN,
            'amount' => $amount,
            'price' => $amount,
            'tax_value' => 0,
            'tax_percent' => 0,
            'total_price' => $amount,
            'currency_code' => $product->currency_code ?? 'EGP',
            'shop_item_product_id' => null,
            'meta' => [
                'action' => 'purchase',
                'user_id' => $user->id,
                'product_id' => $product->id,
                'period_key' => $periodKey,
                'period_seconds' => $periodSeconds,
                'amount' => $amount,
                'currency' => $product->currency_code ?? 'EGP',
                'requested_resources' => $requestedResources,
                'server_name' => $request->input('name'),
                'location_id' => $request->input('location'),
                'egg_id' => $request->input('egg'),
                'egg_variables' => $request->input('egg_variables'),
                'billing_priority' => $request->input('billing_priority', $product->default_billing_priority),
            ],
        ]);

        return redirect()->route('checkout.show', ['payment' => $payment->id]);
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
        $requestedResources = $this->resolveRequestedResources($request, $product);
        $availableNode = $this->findAvailableNode($location, $product, $requestedResources);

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
            $server->refresh();
            if ($server->deleted_at ?? false) {
                return;
            }

            $remainingSeconds = max(0, now()->diffInSeconds($server->paid_until ?? now(), false));
            $periodSeconds = $server->period_key ? BillingService::periodSeconds($server->period_key) : BillingService::MONTH_SECONDS;
            $refund = BillingService::calculateRefund($server->period_price, $periodSeconds, $remainingSeconds);

            if ($refund > 0) {
                $server->user()->lockForUpdate()->increment('wallet_balance', $refund);
            }

            if ($this->discordSettings->role_for_active_clients) {
                $user = User::findOrFail($server->user_id);
                if ($user->discordUser && $user->servers->count() <= 1) {
                    $user->discordUser->addOrRemoveRole(
                        'remove',
                        $this->discordSettings->role_id_for_active_clients
                    );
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
            'billing_periods' => self::BILLING_PERIODS,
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

        $request->validate([
            'period_key' => ['nullable', Rule::in(array_keys(self::BILLING_PERIODS))],
        ]);

        $user = Auth::user();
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
            $periodKey = $request->input('period_key', $server->period_key ?? 'month');
            $periodSeconds = BillingService::periodSeconds($periodKey);
            $remaining = max(0, now()->diffInSeconds($server->paid_until ?? now(), false));
            $oldPeriodSeconds = $server->period_key ? BillingService::periodSeconds($server->period_key) : BillingService::MONTH_SECONDS;
            $upgradeDue = BillingService::calculateUpgradeDue(
                (int) $server->period_price,
                $oldPeriodSeconds,
                (int) $newProduct->getMonthlyPrice(),
                $remaining
            );

            $requestedResources = $this->resolveRequestedResources($request, $newProduct);

            if ($upgradeDue === 0) {
                $this->applyUpgrade($server, $newProduct, $requestedResources, $periodKey);
                return redirect()->route('servers.show', ['server' => $server->id])
                    ->with('success', __('Server Successfully Upgraded'));
            }

            $payment = Payment::create([
                'user_id' => $user->id,
                'payment_id' => null,
                'payment_method' => null,
                'type' => 'server-upgrade',
                'status' => PaymentStatus::OPEN,
                'amount' => $upgradeDue,
                'price' => $upgradeDue,
                'tax_value' => 0,
                'tax_percent' => 0,
                'total_price' => $upgradeDue,
                'currency_code' => $newProduct->currency_code ?? 'EGP',
                'shop_item_product_id' => null,
                'meta' => [
                    'action' => 'upgrade',
                    'user_id' => $user->id,
                    'server_id' => $server->id,
                    'new_product_id' => $newProduct->id,
                    'period_key' => $periodKey,
                    'period_seconds' => $periodSeconds,
                    'amount' => $upgradeDue,
                    'currency' => $newProduct->currency_code ?? 'EGP',
                    'requested_resources' => $requestedResources,
                ],
            ]);

            return redirect()->route('checkout.show', ['payment' => $payment->id]);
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

    private function applyUpgrade(Server $server, Product $newProduct, array $requestedResources, string $periodKey): void
    {
        $server->allocation = $this->pterodactyl->getServerAttributes($server->pterodactyl_id)['allocation'] ?? null;

        $response = $this->pterodactyl->updateServer($server, $newProduct, [
            'memory' => $requestedResources['memory'] ?? $newProduct->memory,
            'disk' => $requestedResources['disk'] ?? $newProduct->disk,
            'cpu' => $requestedResources['cpu'] ?? $newProduct->cpu,
        ]);
        if ($response->failed()) {
            throw new Exception("Failed to update server on Pterodactyl");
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
            'custom_cpu' => $requestedResources['cpu'] ?? $server->custom_cpu,
            'custom_memory' => $requestedResources['memory'] ?? $server->custom_memory,
            'custom_disk' => $requestedResources['disk'] ?? $server->custom_disk,
            'period_key' => $periodKey,
        ]);
    }

    private function findAvailableNode(string $locationId, Product $product, ?array $requestedResources = null): ?Node
    {
        $nodes = Node::where('location_id', $locationId)
            ->whereHas('products', fn($q) => $q->where('product_id', $product->id))
            ->get();

        $memory = $requestedResources['memory'] ?? $product->memory;
        $disk = $requestedResources['disk'] ?? $product->disk;

        $availableNodes = $nodes->reject(function ($node) use ($memory, $disk) {
            return !$this->pterodactyl->checkNodeResources($node, $memory, $disk);
        });

        return $availableNodes->isEmpty() ? null : $availableNodes->first();
    }

    public function renew(Server $server, Request $request): RedirectResponse
    {
        if ($server->user_id !== Auth::id()) {
            return back()->with('error', __('This is not your Server!'));
        }

        $request->validate([
            'period_key' => ['required', Rule::in(array_keys(self::BILLING_PERIODS))],
        ]);

        $periodKey = $request->input('period_key');
        $periodSeconds = BillingService::periodSeconds($periodKey);
        $amount = BillingService::calculateAmount($server->product->getMonthlyPrice(), $periodSeconds);

        $user = $request->user();
        if ($user->wallet_balance >= $amount) {
            DB::transaction(function () use ($user, $server, $amount, $periodSeconds, $periodKey) {
                $user->lockForUpdate();
                if ($user->wallet_balance < $amount) {
                    throw new Exception('Insufficient wallet balance.');
                }
                $user->decrement('wallet_balance', $amount);
                $base = $server->paid_until && $server->paid_until->isFuture() ? $server->paid_until : now();
                $server->update([
                    'paid_until' => $base->copy()->addSeconds($periodSeconds),
                    'period_price' => $amount,
                    'period_key' => $periodKey,
                ]);
            });

            return redirect()->route('servers.show', ['server' => $server->id])
                ->with('success', __('Server renewed successfully.'));
        }

        $payment = Payment::create([
            'user_id' => $user->id,
            'payment_id' => null,
            'payment_method' => null,
            'type' => 'server-renew',
            'status' => PaymentStatus::OPEN,
            'amount' => $amount,
            'price' => $amount,
            'tax_value' => 0,
            'tax_percent' => 0,
            'total_price' => $amount,
            'currency_code' => $server->product->currency_code ?? 'EGP',
            'shop_item_product_id' => null,
            'meta' => [
                'action' => 'renew',
                'user_id' => $user->id,
                'server_id' => $server->id,
                'period_key' => $periodKey,
                'period_seconds' => $periodSeconds,
                'amount' => $amount,
                'currency' => $server->product->currency_code ?? 'EGP',
            ],
        ]);

        return redirect()->route('checkout.show', ['payment' => $payment->id]);
    }

    public function updateResources(Server $server, Request $request): RedirectResponse
    {
        if ($server->user_id !== Auth::id()) {
            return back()->with('error', __('This is not your Server!'));
        }

        $request->validate([
            'cpu' => 'required|integer|min:1',
            'memory' => 'required|integer|min:1',
            'disk' => 'required|integer|min:1',
        ]);

        $requestedResources = $this->resolveRequestedResources($request, $server->product);
        if (!$this->validateRequestedResources($requestedResources, $server->product)) {
            return redirect()->route('servers.show', ['server' => $server->id])
                ->with('error', __('Invalid resource selection.'));
        }

        $server->allocation = $this->pterodactyl->getServerAttributes($server->pterodactyl_id)['allocation'] ?? null;
        $response = $this->pterodactyl->updateServer($server, $server->product, [
            'memory' => $requestedResources['memory'],
            'disk' => $requestedResources['disk'],
            'cpu' => $requestedResources['cpu'],
        ]);

        if ($response->failed()) {
            return redirect()->route('servers.show', ['server' => $server->id])
                ->with('error', __('Failed to update server resources.'));
        }

        $server->update([
            'custom_cpu' => $requestedResources['cpu'],
            'custom_memory' => $requestedResources['memory'],
            'custom_disk' => $requestedResources['disk'],
        ]);

        return redirect()->route('servers.show', ['server' => $server->id])
            ->with('success', __('Resources updated successfully.'));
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

    private function resolveRequestedResources(Request $request, Product $product): array
    {
        return [
            'cpu' => (int) ($request->input('cpu') ?? $product->cpu),
            'memory' => (int) ($request->input('memory') ?? $product->memory),
            'disk' => (int) ($request->input('disk') ?? $product->disk),
        ];
    }

    private function validateRequestedResources(array $requested, Product $product): bool
    {
        return $requested['cpu'] <= $product->cpu
            && $requested['memory'] <= $product->memory
            && $requested['disk'] <= $product->disk;
    }

    private function handleWalletPurchase(User $user, Request $request, Product $product, string $periodKey, int $periodSeconds, int $amount, array $requestedResources): RedirectResponse
    {
        $payment = null;

        DB::transaction(function () use ($user, $product, $request, $periodKey, $periodSeconds, $amount, $requestedResources, &$payment) {
            $user->lockForUpdate();
            if ($user->wallet_balance < $amount) {
                throw new Exception('Insufficient wallet balance.');
            }

            $user->decrement('wallet_balance', $amount);

            $payment = Payment::create([
                'user_id' => $user->id,
                'payment_id' => 'wallet-' . uniqid(),
                'payment_method' => 'wallet',
                'type' => 'server',
                'status' => PaymentStatus::PAID,
                'amount' => $amount,
                'price' => $amount,
                'tax_value' => 0,
                'tax_percent' => 0,
                'total_price' => $amount,
                'currency_code' => $product->currency_code ?? 'EGP',
                'shop_item_product_id' => null,
                'meta' => [
                    'action' => 'purchase',
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                    'period_key' => $periodKey,
                    'period_seconds' => $periodSeconds,
                    'amount' => $amount,
                    'currency' => $product->currency_code ?? 'EGP',
                    'requested_resources' => $requestedResources,
                    'server_name' => $request->input('name'),
                    'location_id' => $request->input('location'),
                    'egg_id' => $request->input('egg'),
                    'egg_variables' => $request->input('egg_variables'),
                    'billing_priority' => $request->input('billing_priority', $product->default_billing_priority),
                ],
            ]);
        });

        if ($payment) {
            HandlePaidInvoiceJob::dispatch($payment->id);
        }

        return redirect()->route('servers.index')
            ->with('success', __('Payment received. Your server will be provisioned shortly.'));
    }
}
