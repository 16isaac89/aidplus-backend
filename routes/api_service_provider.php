<?php

use App\Http\Controllers\Api\ServiceProvider\AuthController;
use App\Http\Controllers\Api\ServiceProvider\DashboardController;
use App\Http\Controllers\Api\ServiceProvider\ProfileController;
use App\Http\Controllers\Api\ServiceProvider\UsersController;
use App\Http\Controllers\Api\ServiceProvider\ClientsController;
use App\Http\Controllers\Api\ServiceProvider\ClaimsController;
use App\Http\Controllers\Api\ServiceProvider\ReportsController;
use Illuminate\Support\Facades\Route;

Route::prefix('service-provider')->as('api.service-provider.')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('login', [AuthController::class, 'login'])->middleware('throttle:portal-auth');
        Route::middleware(['auth:api', 'portal:service_provider'])->group(function () {
            Route::post('logout', [AuthController::class, 'logout']);
            Route::post('refresh', [AuthController::class, 'refresh']);
            Route::get('me', [AuthController::class, 'me']);
            Route::put('profile', [AuthController::class, 'updateProfile']);
            Route::put('password', [AuthController::class, 'updatePassword']);
        });
    });

    Route::middleware(['auth:api', 'portal:service_provider'])->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index']);
        Route::get('dashboard/claims-summary', [DashboardController::class, 'claimsSummary']);
        Route::get('dashboard/recent-claims', [DashboardController::class, 'recentClaims']);

        Route::get('profile', [ProfileController::class, 'show']);
        Route::put('profile', [ProfileController::class, 'update']);

        Route::apiResource('users', UsersController::class);

        Route::get('clients', [ClientsController::class, 'index']);
        Route::get('clients/{client}', [ClientsController::class, 'show']);

        Route::get('claims/{claim}/attachments', [ClaimsController::class, 'attachments']);
        Route::post('claims/{claim}/attachments', [ClaimsController::class, 'storeAttachment']);
        Route::delete('claims/{claim}/attachments/{attachment}', [ClaimsController::class, 'destroyAttachment']);
        Route::get('claims/{claim}/timeline', [ClaimsController::class, 'timeline']);
        Route::post('claims/{claim}/submit', [ClaimsController::class, 'submit']);
        Route::apiResource('claims', ClaimsController::class);

        Route::get('reports/claims', [ReportsController::class, 'claims']);
        Route::get('reports/payments', [ReportsController::class, 'payments']);
    });
});
