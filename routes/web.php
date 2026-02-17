<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'home'])->name('home');

// Admin dashboard (no auth for demo)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [DashboardController::class, 'users'])->name('users');
    Route::get('/contacts', [DashboardController::class, 'contacts'])->name('contacts');
    Route::get('/bookings', [DashboardController::class, 'bookings'])->name('bookings');
    Route::get('/subscriptions', [DashboardController::class, 'subscriptions'])->name('subscriptions');
    Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');
});
