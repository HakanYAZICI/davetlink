<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Dealer\Controllers\DealerController;

Route::middleware(['auth', 'verified_or_impersonating', 'role:admin|dealer'])->group(function () {
    Route::resource('dealers', DealerController::class);
});
