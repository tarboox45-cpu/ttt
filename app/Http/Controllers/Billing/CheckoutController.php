<?php

namespace App\Http\Controllers\Billing;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\Billing\KashierGateway;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function show(Payment $payment)
    {
        if ($payment->user_id !== Auth::id()) {
            return redirect()->route('home')->with('error', __('Payment not found.'));
        }

        $gateways = [];
        $kashier = app(KashierGateway::class);
        if ($kashier->isEnabled()) {
            $gateways[] = [
                'key' => 'kashier',
                'name' => $kashier->getDisplayName(),
                'image' => $kashier->getLogoPath(),
            ];
        }

        return view('checkout.show')->with([
            'payment' => $payment,
            'gateways' => $gateways,
        ]);
    }

    public function pay(Request $request, Payment $payment): RedirectResponse
    {
        if ($payment->user_id !== Auth::id()) {
            return redirect()->route('home')->with('error', __('Payment not found.'));
        }

        if ($payment->status === PaymentStatus::PAID) {
            return redirect()->route('servers.index')->with('success', __('Payment already completed.'));
        }

        $request->validate([
            'gateway' => 'required|string|in:kashier',
        ]);

        $gateway = $request->input('gateway');
        if ($gateway === 'kashier') {
            $kashier = app(KashierGateway::class);
            $payment->update([
                'payment_method' => 'kashier',
                'status' => PaymentStatus::OPEN,
            ]);

            $redirectUrl = $kashier->createSession($payment, $payment->user);
            return redirect()->away($redirectUrl);
        }

        return redirect()->route('checkout.show', ['payment' => $payment->id])
            ->with('error', __('Unsupported payment gateway.'));
    }
}
