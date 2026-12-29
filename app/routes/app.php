<?php

use App\Http\Controllers\App\UsersController;
use App\Http\Controllers\App\AvatarController;
use App\Http\Controllers\App\TicketsController;
use Illuminate\Support\Facades\Route;

/**
 * Dashboard route
 */
Route::view('/', 'app.dashboard')->name('dashboard');

/**
 * Avatar routes.
 */
Route::get('/avatar', [AvatarController::class, 'show'])->name('avatar.show');
Route::post('/avatar', [AvatarController::class, 'store'])->name('avatar.store');

/**
 * Users routes
 */
Route::prefix('users')->name('users.')->group(function () {
    Route::view('create', 'app.users')->name('create');
    Route::get('/', UsersController::class)->name('index');
    Route::get('/{user}', [UsersController::class, 'edit'])->name('edit');
    Route::get('/{user}/access-log', [UsersController::class, 'accessLog'])->name('access-log');
    Route::post('/', [UsersController::class, 'store'])->name('store');
    Route::put('/{user}', [UsersController::class, 'update'])->name('update');
    Route::delete('/{user}', [UsersController::class, 'destroy'])->name('destroy');
});

/**
 * Ticket routes.
 */
Route::prefix('tickets')->name('tickets.')->group(function () {
    Route::get('/', TicketsController::class)->name('index');
    Route::get('/{ticket}', [TicketsController::class, 'edit'])->name('edit');
    Route::post('/', [TicketsController::class, 'store'])->name('store');
    Route::put('/{ticket}', [TicketsController::class, 'update'])->name('update');
    Route::delete('/{ticket}', [TicketsController::class, 'destroy'])->name('destroy');
});

