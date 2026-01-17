<?php

namespace App\Http\Controllers;

use App\Enums\PaymentStatus;
use App\Helpers\ExtensionHelper;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function show(Payment $payment)
    {
        if ($payment->user_id !== Auth::id()) {
            return redirect()->route('servers.index')->with('error', __('This payment does not belong to you.'));
        }

        if ($payment->status === PaymentStatus::PAID) {
            return redirect()->route('servers.index')->with('success', __('Payment already processed.'));
        }

        $paymentGateways = [];
        $extensions = ExtensionHelper::getAllExtensionsByNamespace('PaymentGateways');
        foreach ($extensions as $extension) {
            $extensionName = basename($extension);
            $extensionSettings = ExtensionHelper::getExtensionSettings($extensionName);
            if ($extensionSettings->enabled == false) {
                continue;
            }

            $paymentGateway = new \stdClass();
            $paymentGateway->key = $extensionName;
            $paymentGateway->name = ExtensionHelper::getExtensionConfig($extensionName, 'name');
            $paymentGateway->image = asset('images/Extensions/PaymentGateways/' . strtolower($extensionName) . '_logo.png');
            $paymentGateways[] = $paymentGateway;
        }

        return view('checkout.show')->with([
            'payment' => $payment,
            'paymentGateways' => $paymentGateways,
        ]);
    }

    public function pay(Request $request, Payment $payment): RedirectResponse
    {
        if ($payment->user_id !== Auth::id()) {
            return redirect()->route('servers.index')->with('error', __('This payment does not belong to you.'));
        }

        if ($payment->status !== PaymentStatus::OPEN) {
            return redirect()->route('servers.index')->with('error', __('Payment is not available for checkout.'));
        }

        $request->validate([
            'payment_method' => 'required|string',
        ]);

        $paymentGateway = $request->input('payment_method');
        $payment->update(['payment_method' => $paymentGateway]);

        $paymentGatewayExtension = ExtensionHelper::getExtensionClass($paymentGateway);
        $currency = $payment->meta['currency'] ?? $payment->currency_code ?? 'EGP';
        $description = $payment->meta['action'] ?? 'Server Purchase';

        try {
            $redirectUrl = $paymentGatewayExtension::getRedirectUrl(
                $payment,
                null,
                (int) $payment->total_price,
                $currency,
                ucfirst((string) $description)
            );
        } catch (\Throwable $exception) {
            Log::error('Checkout redirect failed', [
                'payment_id' => $payment->id,
                'error' => $exception->getMessage(),
            ]);

            return redirect()->route('checkout.show', ['payment' => $payment->id])
                ->with('error', __('Failed to initialize payment.'));
        }

        return redirect()->away($redirectUrl);
    }
}
