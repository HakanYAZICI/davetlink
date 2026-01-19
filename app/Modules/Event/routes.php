<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Event\Controllers\EventController;

Route::middleware(['auth', 'verified_or_impersonating'])->group(function () {
    Route::resource('events', EventController::class);
    // Album Routes (Dashboard)
    Route::get('/album', [PhotoController::class, 'index'])->name('album.index');
    Route::post('/album', [PhotoController::class, 'store'])->name('album.store');
    Route::delete('/album/{photo}', [PhotoController::class, 'destroy'])->name('album.destroy');
});
