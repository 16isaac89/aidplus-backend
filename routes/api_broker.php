<?php

use App\Http\Controllers\Api\Broker\AuthController;
use App\Http\Controllers\Api\Broker\DashboardController;
use App\Http\Controllers\Api\Broker\ProfileController;
use App\Http\Controllers\Api\Broker\UsersController;
use App\Http\Controllers\Api\Broker\ClientsController;
use App\Http\Controllers\Api\Broker\ClaimsController;
use App\Http\Controllers\Api\Broker\ReportsController;
use Illuminate\Support\Facades\Route;

Route::prefix('broker')->as('api.broker.')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('login', [AuthController::class, 'login'])->middleware('throttle:portal-auth');
        Route::middleware(['auth:api', 'portal:broker'])->group(function () {
            Route::post('logout', [AuthController::class, 'logout']);
            Route::post('refresh', [AuthController::class, 'refresh']);
            Route::get('me', [AuthController::class, 'me']);
            Route::put('profile', [AuthController::class, 'updateProfile']);
            Route::put('password', [AuthController::class, 'updatePassword']);
        });
    });

    Route::middleware(['auth:api', 'portal:broker'])->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index']);
        Route::get('dashboard/client-summary', [DashboardController::class, 'clientSummary']);
        Route::get('dashboard/claims-summary', [DashboardController::class, 'claimsSummary']);

        Route::get('profile', [ProfileController::class, 'show']);
        Route::put('profile', [ProfileController::class, 'update']);

        Route::apiResource('users', UsersController::class);
        Route::apiResource('clients', ClientsController::class);

        Route::get('claims', [ClaimsController::class, 'index']);
        Route::get('claims/{claim}', [ClaimsController::class, 'show']);
        Route::get('claims/{claim}/attachments', [ClaimsController::class, 'attachments']);
        Route::get('claims/{claim}/timeline', [ClaimsController::class, 'timeline']);

        Route::get('reports/clients', [ReportsController::class, 'clients']);
        Route::get('reports/claims', [ReportsController::class, 'claims']);
    });
});
