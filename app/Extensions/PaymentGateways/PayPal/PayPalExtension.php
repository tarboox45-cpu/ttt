<?php

namespace App\Extensions\PaymentGateways\PayPal;

use App\Classes\PaymentExtension;
use App\Enums\PaymentStatus;
use App\Events\PaymentEvent;
use App\Events\UserUpdateCreditsEvent;
use App\Models\Payment;
use App\Models\ShopProduct;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;
use PayPalCheckoutSdk\Core\PayPalHttpClient;
use PayPalCheckoutSdk\Core\ProductionEnvironment;
use PayPalCheckoutSdk\Core\SandboxEnvironment;
use PayPalCheckoutSdk\Orders\OrdersCaptureRequest;
use PayPalCheckoutSdk\Orders\OrdersCreateRequest;
use PayPalHttp\HttpException;

class PayPalExtension extends PaymentExtension
{
    /* -------------------------------------------------------------------------- */
    /*                                CONFIGURATION                                */
    /* -------------------------------------------------------------------------- */

    public static function getConfig(): array
    {
        return [
            'name' => 'PayPal',
            'RoutesIgnoreCsrf' => [],
        ];
    }

    /* -------------------------------------------------------------------------- */
    /*                             CREATE PAYPAL ORDER                             */
    /* -------------------------------------------------------------------------- */

    public static function getRedirectUrl(
        Payment $payment,
        ShopProduct $shopProduct,
        int $totalPrice
    ): string {
        // Convert credits → USD (2 decimal places)
        $amountUsd = number_format($totalPrice / 1000, 2, '.', '');

        Log::info('PayPal Order Create', [
            'payment_id' => $payment->id,
            'amount_usd' => $amountUsd,
        ]);

        $request = new OrdersCreateRequest();
        $request->prefer('return=representation');

        $request->body = [
            'intent' => 'CAPTURE',
            'purchase_units' => [[
                'reference_id' => uniqid('xhost_', true),
                'description'  => $shopProduct->display,
                'amount' => [
                    'currency_code' => 'USD',
                    'value' => $amountUsd,
                    'breakdown' => [
                        'item_total' => [
                            'currency_code' => 'USD',
                            'value' => $amountUsd,
                        ],
                    ],
                ],
            ]],
            'application_context' => [
                'brand_name' => config('app.name', 'X-Host'),
                'return_url' => route('payment.PayPalSuccess', ['payment' => $payment->id]),
                'cancel_url' => route('payment.Cancel'),
                'shipping_preference' => 'NO_SHIPPING',
            ],
        ];

        try {
            $response = self::getPayPalClient()->execute($request);

            if ($response->statusCode !== 201) {
                throw new \RuntimeException('Invalid PayPal response');
            }

            foreach ($response->result->links as $link) {
                if ($link->rel === 'approve') {
                    return $link->href;
                }
            }

            throw new \RuntimeException('PayPal approval link not found');

        } catch (HttpException|\Throwable $e) {
            Log::error('PayPal Create Order Failed', [
                'error' => $e->getMessage(),
            ]);

            throw new \Exception('Unable to initialize PayPal payment');
        }
    }

    /* -------------------------------------------------------------------------- */
    /*                              CAPTURE PAYMENT                                */
    /* -------------------------------------------------------------------------- */

    public static function PaypalSuccess(Request $request): void
    {
        $user = User::findOrFail(Auth::id());
        $payment = Payment::findOrFail($request->payment);
        $shopProduct = ShopProduct::findOrFail($payment->shop_item_product_id);

        $captureRequest = new OrdersCaptureRequest($request->get('token'));
        $captureRequest->prefer('return=representation');

        try {
            $response = self::getPayPalClient()->execute($captureRequest);

            if (!in_array($response->statusCode, [200, 201])) {
                throw new \RuntimeException('PayPal capture failed');
            }

            $payment->update([
                'status' => PaymentStatus::PAID,
                'payment_id' => $response->result->id,
            ]);

            event(new UserUpdateCreditsEvent($user));
            event(new PaymentEvent($user, $payment, $shopProduct));

            Redirect::route('home')
                ->with('success', 'Payment completed successfully')
                ->send();

        } catch (\Throwable $e) {
            Log::error('PayPal Capture Error', [
                'payment_id' => $payment->id,
                'error' => $e->getMessage(),
            ]);

            $payment->update([
                'status' => PaymentStatus::CANCELED,
            ]);

            abort(422, 'Payment could not be completed');
        }
    }

    /* -------------------------------------------------------------------------- */
    /*                             PAYPAL CLIENT SETUP                             */
    /* -------------------------------------------------------------------------- */

    protected static function getPayPalClient(): PayPalHttpClient
    {
        $environment = self::hasLiveCredentials()
            ? new ProductionEnvironment(
                self::getPaypalClientId(),
                self::getPaypalClientSecret()
            )
            : new SandboxEnvironment(
                self::getPaypalClientId(),
                self::getPaypalClientSecret()
            );

        return new PayPalHttpClient($environment);
    }

    protected static function getPaypalClientId(): string
    {
        $settings = new PayPalSettings();

        return $settings->client_id
            ?: $settings->sandbox_client_id;
    }

    protected static function getPaypalClientSecret(): string
    {
        $settings = new PayPalSettings();

        return $settings->client_secret
            ?: $settings->sandbox_client_secret;
    }

    protected static function hasLiveCredentials(): bool
    {
        $settings = new PayPalSettings();

        return !empty($settings->client_id)
            && !empty($settings->client_secret);
    }
}
