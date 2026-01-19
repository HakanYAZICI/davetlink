<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Guest\Controllers\GuestController;
use App\Modules\Guest\Controllers\RsvpController;

// Dashboard Routes for Hosts
Route::middleware(['auth', 'verified_or_impersonating', 'role:host'])->group(function () {
    Route::resource('guests', GuestController::class);
});

// Public Routes for Guests
Route::get('/davet/{slug}', [RsvpController::class, 'show'])->name('invitation.show');
Route::post('/davet/{slug}/rsvp', [RsvpController::class, 'store'])->name('invitation.rsvp');
