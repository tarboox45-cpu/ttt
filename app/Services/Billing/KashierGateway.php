<?php

namespace App\Services\Billing;

use App\Extensions\PaymentGateways\Kashier\KashierSettings;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class KashierGateway
{
    public function __construct(private KashierSettings $settings)
    {
    }

    public function isEnabled(): bool
    {
        return (bool) $this->settings->enabled;
    }

    public function getDisplayName(): string
    {
        return 'Kashier';
    }

    public function getLogoPath(): string
    {
        return asset('images/Extensions/PaymentGateways/kashier_logo.png');
    }

    public function createSession(Payment $payment, User $user): string
    {
        [$baseUrl, $merchantId, $authorizationKey, $apiKey] = $this->resolveEnvironment();

        if (empty($merchantId) || empty($authorizationKey) || empty($apiKey)) {
            throw new \RuntimeException('Kashier credentials are missing.');
        }

        $amount = number_format($payment->total_price / 1000, 2, '.', '');
        $currency = strtoupper((string) $payment->currency_code);

        $webhook = route('payment.kashier.webhook');
        if (!empty($this->settings->webhook_token)) {
            $webhook = route('payment.kashier.webhook', ['token' => $this->settings->webhook_token]);
        }

        $payload = [
            'amount' => $amount,
            'currency' => $currency,
            'order' => (string) $payment->id,
            'merchantId' => $merchantId,
            'merchantRedirect' => route('checkout.show', ['payment' => $payment->id]),
            'serverWebhook' => $webhook,
            'display' => app()->getLocale() === 'ar' ? 'ar' : 'en',
            'paymentType' => 'credit',
            'type' => 'one-time',
            'allowedMethods' => 'card,wallet',
            'expireAt' => now()->addMinutes(30)->toISOString(),
            'maxFailureAttempts' => 3,
            'metaData' => [
                'payment_id' => (string) $payment->id,
                'user_id' => (string) $user->id,
            ],
        ];

        $response = Http::withHeaders([
            'Authorization' => $authorizationKey,
            'api-key' => $apiKey,
            'Accept' => 'application/json',
        ])->post(rtrim($baseUrl, '/') . '/v3/payment/sessions', $payload);

        if (!$response->successful()) {
            Log::error('Kashier create session failed', [
                'payment_id' => $payment->id,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            throw new \RuntimeException('Could not create Kashier payment session.');
        }

        $sessionUrl = $response->json('sessionUrl') ?? $response->json('data.sessionUrl');
        if (empty($sessionUrl)) {
            Log::error('Kashier response missing sessionUrl', [
                'payment_id' => $payment->id,
                'body' => $response->json(),
            ]);
            throw new \RuntimeException('Kashier response is missing sessionUrl.');
        }

        return $sessionUrl;
    }

    public function resolveApiKey(): string
    {
        [, , , $apiKey] = $this->resolveEnvironment();
        return $apiKey;
    }

    private function resolveEnvironment(): array
    {
        $useTest = (bool) $this->settings->test_mode;

        $baseUrl = $useTest ? 'https://test-api.kashier.io' : 'https://api.kashier.io';
        $merchantId = $useTest ? (string) $this->settings->test_merchant_id : (string) $this->settings->merchant_id;
        $authorizationKey = $useTest ? (string) $this->settings->test_authorization_key : (string) $this->settings->authorization_key;
        $apiKey = $useTest ? (string) $this->settings->test_api_key : (string) $this->settings->api_key;

        return [$baseUrl, $merchantId, $authorizationKey, $apiKey];
    }
}
