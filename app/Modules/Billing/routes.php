<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Billing\Controllers\BillingController;

Route::middleware(['auth', 'verified_or_impersonating'])->group(function () {
    Route::get('/pricing', [BillingController::class, 'pricing'])->name('billing.pricing');
    Route::post('/checkout/{plan}', [BillingController::class, 'checkout'])->name('billing.checkout');
    Route::get('/billing/success', [BillingController::class, 'success'])->name('billing.success');
});
