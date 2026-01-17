<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('payment/KashierSuccess/{payment}', function ($payment) {
        return \App\Extensions\PaymentGateways\Kashier\KashierExtension::success($payment);
    })->name('payment.KashierSuccess');
});

// Public server-to-server webhook (no auth)
Route::post('payment/KashierWebhook', function () {
    return \App\Extensions\PaymentGateways\Kashier\KashierExtension::webhook(request());
})->name('payment.KashierWebhook');
