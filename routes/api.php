<?php

use App\Http\Controllers\API\V1\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get("/", fn () => response()->json([
    "name" => config("app.name"),
    "version" => "1",
]))->name("api.index");

Route::prefix("v1")->name("v1.")->group(function (): void {
    Route::get("/health", fn () => response()->json([
        "status" => "ok",
        "message" => "API is up and running",
        "version" => "1",
    ]))->name("health");

    Route::controller(PaymentController::class)
        ->prefix("payments")
        ->name("payments.")
        ->group(
            function () {
                Route::get("/", "index")->name("index");
                Route::get("/show/{id}", "show")->named("show");
            });
});
