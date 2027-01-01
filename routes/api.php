<?php

use App\Http\Controllers\ApiController;
use App\Http\Middleware\CheckApiAccount;
use Illuminate\Support\Facades\Route;

Route::post('/login', [ApiController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [ApiController::class, 'logout']);

    Route::middleware(CheckApiAccount::class)->group(function () {
        Route::get('/periods', [ApiController::class, 'periods']);
        Route::get('/periods/{period}', [ApiController::class, 'period']);
    });
});
