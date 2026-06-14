<?php

use App\Http\Controllers\Api\Client\AuthController;
use App\Http\Controllers\Api\Client\DashboardController;
use App\Http\Controllers\Api\Client\ProfileController;
use App\Http\Controllers\Api\Client\ClaimsController;
use App\Http\Controllers\Api\Client\PaymentsController;
use Illuminate\Support\Facades\Route;

Route::prefix('client')->as('api.client.')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('login', [AuthController::class, 'login'])->middleware('throttle:portal-auth');
        Route::middleware(['auth:api', 'portal:client'])->group(function () {
            Route::post('logout', [AuthController::class, 'logout']);
            Route::post('refresh', [AuthController::class, 'refresh']);
            Route::get('me', [AuthController::class, 'me']);
            Route::put('profile', [AuthController::class, 'updateProfile']);
            Route::put('password', [AuthController::class, 'updatePassword']);
        });
    });

    Route::middleware(['auth:api', 'portal:client'])->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index']);
        Route::get('dashboard/claims-summary', [DashboardController::class, 'claimsSummary']);

        Route::get('profile', [ProfileController::class, 'show']);
        Route::put('profile', [ProfileController::class, 'update']);

        Route::get('claims', [ClaimsController::class, 'index']);
        Route::get('claims/{claim}', [ClaimsController::class, 'show']);
        Route::get('claims/{claim}/attachments', [ClaimsController::class, 'attachments']);
        Route::get('claims/{claim}/timeline', [ClaimsController::class, 'timeline']);
        Route::get('broker', [ClaimsController::class, 'broker']);
        Route::get('service-history', [ClaimsController::class, 'serviceHistory']);
        Route::get('payments/categories', [PaymentsController::class, 'categories']);
        Route::get('payments', [PaymentsController::class, 'index']);
        Route::post('payments', [PaymentsController::class, 'store']);
        Route::get('payments/{payment}', [PaymentsController::class, 'show']);
    });
});
