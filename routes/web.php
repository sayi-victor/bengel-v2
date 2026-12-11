<?php

use App\Http\Controllers\Dev\LoginController;
use App\Http\Controllers\Dev\TokenController;
use Illuminate\Support\Facades\Route;

Route::get('/developer/login', [LoginController::class, 'show'])->name('dev.login');

Route::post('/developer/login', [LoginController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('dev.login.store');

Route::post('/developer/logout', [LoginController::class, 'logout'])->name('dev.logout');

Route::post('/developer/tokens', [TokenController::class, 'store'])->name('dev.tokens.store');

Route::delete('/developer/tokens/{id}', [TokenController::class, 'destroy'])
    ->whereNumber('id')
    ->name('dev.tokens.destroy');
