<?php

use App\Http\Controllers\Api\Admin\AuthController;
use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\PermissionsController;
use App\Http\Controllers\Api\Admin\RolesController;
use App\Http\Controllers\Api\Admin\UsersController;
use App\Http\Controllers\Api\Admin\ServiceProvidersController;
use App\Http\Controllers\Api\Admin\ServiceProviderUsersController;
use App\Http\Controllers\Api\Admin\BrokersController;
use App\Http\Controllers\Api\Admin\BrokerUsersController;
use App\Http\Controllers\Api\Admin\ClientsController;
use App\Http\Controllers\Api\Admin\ClientUsersController;
use App\Http\Controllers\Api\Admin\PaymentsController;
use App\Http\Controllers\Api\Admin\ClaimsController;
use App\Http\Controllers\Api\Admin\ReportsController;
use App\Http\Controllers\Api\Admin\LookupsController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->as('api.admin.')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('login', [AuthController::class, 'login'])->middleware('throttle:portal-auth');
        Route::middleware(['auth:api', 'portal:admin'])->group(function () {
            Route::post('logout', [AuthController::class, 'logout']);
            Route::post('refresh', [AuthController::class, 'refresh']);
            Route::get('me', [AuthController::class, 'me']);
            Route::put('profile', [AuthController::class, 'updateProfile']);
            Route::put('password', [AuthController::class, 'updatePassword']);
        });
    });

    Route::middleware(['auth:api', 'portal:admin'])->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index']);
        Route::get('dashboard/claims-summary', [DashboardController::class, 'claimsSummary']);
        Route::get('dashboard/recent-activity', [DashboardController::class, 'recentActivity']);
        Route::get('lookups/insurance-categories', [LookupsController::class, 'insuranceCategories']);
        Route::get('lookups/zones', [LookupsController::class, 'zones']);
        Route::get('lookups/areas', [LookupsController::class, 'areas']);

        Route::apiResource('users', UsersController::class);
        Route::apiResource('roles', RolesController::class)->except(['create', 'edit']);
        Route::get('permissions', [PermissionsController::class, 'index']);

        Route::apiResource('service-providers', ServiceProvidersController::class);
        Route::get('service-providers/{serviceProvider}/users', [ServiceProviderUsersController::class, 'index']);
        Route::post('service-providers/{serviceProvider}/users', [ServiceProviderUsersController::class, 'store']);
        Route::match(['put', 'patch'], 'service-providers/{serviceProvider}/users/{user}', [ServiceProviderUsersController::class, 'update']);
        Route::delete('service-providers/{serviceProvider}/users/{user}', [ServiceProviderUsersController::class, 'destroy']);

        Route::apiResource('brokers', BrokersController::class);
        Route::get('brokers/{broker}/users', [BrokerUsersController::class, 'index']);
        Route::post('brokers/{broker}/users', [BrokerUsersController::class, 'store']);
        Route::match(['put', 'patch'], 'brokers/{broker}/users/{user}', [BrokerUsersController::class, 'update']);
        Route::delete('brokers/{broker}/users/{user}', [BrokerUsersController::class, 'destroy']);

        Route::apiResource('clients', ClientsController::class);
        Route::get('clients/{client}/users', [ClientUsersController::class, 'index']);
        Route::post('clients/{client}/users', [ClientUsersController::class, 'store']);
        Route::match(['put', 'patch'], 'clients/{client}/users/{user}', [ClientUsersController::class, 'update']);
        Route::delete('clients/{client}/users/{user}', [ClientUsersController::class, 'destroy']);
        Route::get('payments', [PaymentsController::class, 'index']);
        Route::get('payments/{payment}', [PaymentsController::class, 'show']);
        Route::post('payments/{payment}/complete', [PaymentsController::class, 'complete']);
        Route::post('payments/{payment}/fail', [PaymentsController::class, 'fail']);
        Route::post('payments/{payment}/cancel', [PaymentsController::class, 'cancel']);

        Route::get('claims/{claim}/attachments', [ClaimsController::class, 'attachments']);
        Route::post('claims/{claim}/attachments', [ClaimsController::class, 'storeAttachment']);
        Route::delete('claims/{claim}/attachments/{attachment}', [ClaimsController::class, 'destroyAttachment']);
        Route::get('claims/{claim}/timeline', [ClaimsController::class, 'timeline']);
        Route::post('claims/{claim}/review', [ClaimsController::class, 'review']);
        Route::post('claims/{claim}/approve', [ClaimsController::class, 'approve']);
        Route::post('claims/{claim}/partial-approve', [ClaimsController::class, 'partialApprove']);
        Route::post('claims/{claim}/reject', [ClaimsController::class, 'reject']);
        Route::post('claims/{claim}/mark-paid', [ClaimsController::class, 'markPaid']);
        Route::apiResource('claims', ClaimsController::class);

        Route::get('reports/claims', [ReportsController::class, 'claims']);
        Route::get('reports/payments', [ReportsController::class, 'payments']);
        Route::get('reports/service-providers', [ReportsController::class, 'serviceProviders']);
        Route::get('reports/brokers', [ReportsController::class, 'brokers']);
        Route::get('reports/clients', [ReportsController::class, 'clients']);
    });
});
