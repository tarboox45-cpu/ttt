<?php

namespace App\Extensions\PaymentGateways\Kashier;

use App\Classes\PaymentExtension;
use App\Enums\PaymentStatus;
use App\Events\PaymentEvent;
use App\Events\UserUpdateCreditsEvent;
use App\Models\Payment;
use App\Models\ShopProduct;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class KashierExtension extends PaymentExtension
{
    public static function getConfig(): array
    {
        return [
            'name' => 'Kashier',
            'description' => 'Kashier payment gateway (Payment Sessions + Webhook)',
            'RoutesIgnoreCsrf' => [
                'payment/KashierWebhook',
            ],
        ];
    }

    /**
     * Create Kashier Payment Session and return the hosted URL to redirect the customer.
     */
    public static function getRedirectUrl(Payment $payment, ShopProduct $shopProduct, $totalPrice): string
    {
        $settings = new KashierSettings();

        [$baseUrl, $merchantId, $authorizationKey, $apiKey, $mode] = self::resolveEnvironment($settings);

        if (empty($merchantId) || empty($authorizationKey) || empty($apiKey)) {
            throw new \RuntimeException('Kashier credentials are missing. Please configure them in Admin -> Settings -> Kashier.');
        }

        // Prices in this project are stored in thousandths (see ShopProduct/CurrencyHelper).
        // Kashier expects a decimal string in currency units (e.g. "100.00").
        $amount = number_format(round(((float)$totalPrice) / 1000, 2), 2, '.', '');

        $serverWebhook = route('payment.KashierWebhook');
        if (!empty($settings->webhook_token)) {
            $serverWebhook = route('payment.KashierWebhook', ['token' => $settings->webhook_token]);
        }

        $payload = [
            // Core
            'expireAt' => now()->addMinutes(30)->toISOString(),
            'maxFailureAttempts' => 3,
            'paymentType' => 'credit',
            'amount' => $amount,
            'currency' => strtoupper($shopProduct->currency_code),

            // Order identifier
            // Kashier Payment Sessions API rejects unknown fields; some docs mention "orderId",
            // but the endpoint accepts "order" (and returns it as merchantOrderId in callbacks/webhooks).
            'order' => (string)$payment->id,

            // Keep merchantOrderId ONLY if your Kashier account accepts it.
            // If you ever see "\"merchantOrderId\" is not allowed", remove the next line.
            'merchantOrderId' => (string)$payment->id,

            // Merchant account
            'merchantId' => $merchantId,
// Redirects / UX
            'merchantRedirect' => route('payment.KashierSuccess', ['payment' => $payment->id]),
            'failureRedirect' => true,
            'display' => app()->getLocale() === 'ar' ? 'ar' : 'en',
            'type' => 'one-time',
            'allowedMethods' => 'card,wallet',

            // Server-to-server notifications
            'serverWebhook' => $serverWebhook,

            // Helpful metadata
            'metaData' => [
                'payment_id' => (string)$payment->id,
                'user_id' => (string)$payment->user_id,
                'product_id' => (string)$shopProduct->id,
                'product' => (string)$shopProduct->display,
            ],
        ];

        // Optional customer object (helps in Kashier dashboard; safe to omit if you prefer)
        $user = User::find($payment->user_id);
        if ($user) {
            $payload['customer'] = [
                'email' => (string)$user->email,
                'reference' => (string)$user->id,
            ];
        }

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

    /**
     * Customer browser redirect after payment.
     * We do NOT rely on this for state (webhook is the source of truth).
     */
    public static function success(string $paymentId)
    {
        $payment = Payment::findOrFail($paymentId);

        if ($payment->status === PaymentStatus::OPEN) {
            $payment->status = PaymentStatus::PROCESSING;
            $payment->save();
        }

        return redirect()->route('home')->with(
            'success',
            'تم استلام طلب الدفع. سيتم تأكيد العملية خلال ثوانٍ وتحديث رصيدك تلقائياً.'
        );
    }

    /**
     * Kashier server-to-server webhook endpoint.
     * Validates signature (x-kashier-signature) then updates the Payment + dispatches events.
     */
    public static function webhook(Request $request)
    {
        $settings = new KashierSettings();
        [, , , $apiKey, ] = self::resolveEnvironment($settings);

        if (!empty($settings->webhook_token)) {
            $token = (string)$request->query('token');
            if (!hash_equals((string)$settings->webhook_token, $token)) {
                return response('Invalid token', 401);
            }
        }

        $payload = $request->json()->all();
        if (empty($payload) || !isset($payload['data']) || !is_array($payload['data'])) {
            return response('Invalid payload', 400);
        }

        $event = (string)($payload['event'] ?? '');
        $data = $payload['data'];

        // Validate signature
        $receivedSignature = (string)$request->header('x-kashier-signature');
        if ($receivedSignature === '') {
            return response('Missing signature', 400);
        }

        $signatureKeys = $data['signatureKeys'] ?? [];
        if (!is_array($signatureKeys) || empty($signatureKeys)) {
            return response('Missing signatureKeys', 400);
        }

        sort($signatureKeys, SORT_STRING);

        $toSign = [];
        foreach ($signatureKeys as $key) {
            if (array_key_exists($key, $data)) {
                $toSign[$key] = is_scalar($data[$key]) ? (string)$data[$key] : json_encode($data[$key]);
            }
        }

        $queryString = http_build_query($toSign, '', '&', PHP_QUERY_RFC3986);
        $calculatedSignature = hash_hmac('sha256', $queryString, (string)$apiKey, false);

        if (!hash_equals($receivedSignature, $calculatedSignature)) {
            Log::warning('Kashier webhook invalid signature', [
                'event' => $event,
                'queryString' => $queryString,
                'received' => $receivedSignature,
                'calculated' => $calculatedSignature,
            ]);
            return response('Invalid signature', 400);
        }

        $merchantOrderId = (string)($data['merchantOrderId'] ?? $data['orderId'] ?? $data['order'] ?? '');
        if ($merchantOrderId === '') {
            return response('Missing merchantOrderId', 400);
        }

        $payment = Payment::find($merchantOrderId);
        if (!$payment) {
            Log::warning('Kashier webhook: payment not found', [
                'merchantOrderId' => $merchantOrderId,
                'event' => $event,
            ]);
            // Acknowledge to avoid endless retries.
            return response('OK', 200);
        }

        // Idempotency: if already PAID, acknowledge.
        if ($payment->status === PaymentStatus::PAID) {
            return response('OK', 200);
        }

        $status = strtoupper((string)($data['status'] ?? ''));
        $transactionId = (string)($data['transactionId'] ?? $data['kashierOrderId'] ?? '');

        // Map event/status to panel status
        $newStatus = null;
        $eventLower = strtolower($event);

        if (in_array($eventLower, ['pay', 'capture'], true) && $status === 'SUCCESS') {
            $newStatus = PaymentStatus::PAID;
        } elseif ($eventLower === 'authorize' && $status === 'SUCCESS') {
            $newStatus = PaymentStatus::PROCESSING;
        } elseif ($eventLower === 'void' && $status === 'SUCCESS') {
            $newStatus = PaymentStatus::CANCELED;
        } elseif ($eventLower === 'refund') {
            // No dedicated REFUNDED status in this panel; just log for now.
            Log::info('Kashier refund webhook received', [
                'payment' => $payment->id,
                'transactionId' => $transactionId,
                'data' => $data,
            ]);
            return response('OK', 200);
        } elseif ($status !== '' && $status !== 'SUCCESS') {
            $newStatus = PaymentStatus::CANCELED;
        }

        if ($transactionId !== '') {
            $payment->payment_id = $transactionId;
        }

        if ($newStatus) {
            $payment->status = $newStatus;
        }

        $payment->save();

        // Only fire the business logic once the payment is PAID.
        if ($payment->status === PaymentStatus::PAID) {
            $user = User::find($payment->user_id);
            if ($user) {
                $shopProduct = ShopProduct::find($payment->shop_item_product_id);

                event(new PaymentEvent($user, $payment, $shopProduct));
                event(new UserUpdateCreditsEvent($user));
            }
        }

        return response('OK', 200);
    }

    private static function resolveEnvironment(KashierSettings $settings): array
    {
        $useTest = (bool)$settings->test_mode;

        $baseUrl = $useTest ? 'https://test-api.kashier.io' : 'https://api.kashier.io';
        $merchantId = $useTest ? (string)$settings->test_merchant_id : (string)$settings->merchant_id;
        $authorizationKey = $useTest ? (string)$settings->test_authorization_key : (string)$settings->authorization_key;
        $apiKey = $useTest ? (string)$settings->test_api_key : (string)$settings->api_key;
        $mode = $useTest ? 'test' : 'live';

        return [$baseUrl, $merchantId, $authorizationKey, $apiKey, $mode];
    }
}
