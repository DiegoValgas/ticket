<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\ForgotPasswordController;

/**
 * Web routes
 */
Route::view('/', 'index');

/**
 * Auth routes
 */
Route::middleware('guest')->prefix('auth')->name('auth.')->group(function () {
    Route::view('login', 'app.auth')->name('login');
    Route::view('register', 'app.auth');
    Route::view('forgot-password', 'app.auth');
    Route::view('reset-password/{token}', 'app.auth')->name('password.reset.form');

    Route::prefix('api')->name('api.')->group(function () {
        Route::post('login', LoginController::class)->name('login');
        Route::post('register', RegisterController::class)->name('register');
        Route::post('forgot-password', ForgotPasswordController::class)->name('password.email');
        Route::post('reset-password', ResetPasswordController::class)->name('password.update');
    });
});

/**
 * Logout Route
 */
Route::get('logout', LogoutController::class)->middleware('web', 'auth')->name('logout');

/**
 * CSRF token route
 */
Route::get('/csrf-token', fn () => response()->json(['csrf_token' => csrf_token()]));
