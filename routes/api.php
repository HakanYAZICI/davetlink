<?php

use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

// PayTR Callback - NO CSRF, NO SESSION required
// Must be at /payment/callback (not /api/payment/callback)
Route::post('payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');
