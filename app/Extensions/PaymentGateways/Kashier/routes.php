<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('payment/KashierSuccess/{payment}', function ($payment) {
        return \App\Extensions\PaymentGateways\Kashier\KashierExtension::success($payment);
    })->name('payment.KashierSuccess');
});
