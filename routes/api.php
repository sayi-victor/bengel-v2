<?php

use App\Http\Controllers\API\V1\PaymentController;
use App\Http\Controllers\API\V1\TokenController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'name' => config('app.name'),
    'version' => '1',
]))->name('api.index');

Route::prefix('v1')->name('v1.')->group(function (): void {
    Route::get('/health', fn () => response()->json([
        'status' => 'ok',
        'message' => 'API is up and running',
        'version' => '1',
    ]))->name('health');

    Route::prefix('payments')
        ->name('payments.')
        ->controller(PaymentController::class)
        ->middleware('auth:sanctum')
        ->group(function (): void {
            Route::get('/', 'index')->name('index');
            Route::get('/show/{id}', 'show')->name('show');
        });

    Route::prefix('tokens')
        ->name('tokens.')
        ->controller(TokenController::class)
        ->middleware('auth:sanctum')
        ->group(function (): void {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });
});
