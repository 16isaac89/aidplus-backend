<?php

use App\Http\Controllers\Admin\AuditLogsController;
use App\Http\Controllers\Admin\BrokersController;
use App\Http\Controllers\Admin\ClaimsController as AdminClaimsController;
use App\Http\Controllers\Admin\ClientsController;
use App\Http\Controllers\Admin\GlobalSearchController;
use App\Http\Controllers\Admin\GoodsController;
use App\Http\Controllers\Admin\HomeController as AdminHomeController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\ModuleRolesController;
use App\Http\Controllers\Admin\PaymentsController as AdminPaymentsController;
use App\Http\Controllers\Admin\OrganizationUsersController;
use App\Http\Controllers\Admin\PermissionsController;
use App\Http\Controllers\Admin\RolesController;
use App\Http\Controllers\Admin\ServiceProvidersController;
use App\Http\Controllers\Admin\ServiceProviderOrdersController as AdminServiceProviderOrdersController;
use App\Http\Controllers\Admin\ServiceProviderWalletsController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Auth\ChangePasswordController;
use App\Http\Controllers\Auth\ConfirmPasswordController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Broker\DashboardController as BrokerDashboardController;
use App\Http\Controllers\Broker\ProfileController as BrokerProfileController;
use App\Http\Controllers\Broker\UsersController as BrokerUsersController;
use App\Http\Controllers\Broker\ClientsController as BrokerPortalClientsController;
use App\Http\Controllers\Broker\ClaimsController as BrokerClaimsController;
use App\Http\Controllers\Broker\ReportsController as BrokerReportsController;
use App\Http\Controllers\Client\DashboardController as ClientDashboardController;
use App\Http\Controllers\Client\BrokerController as ClientBrokerController;
use App\Http\Controllers\Client\ProfileController as ClientProfileController;
use App\Http\Controllers\Client\ClaimsController as ClientClaimsController;
use App\Http\Controllers\Client\PaymentsController as ClientPaymentsController;
use App\Http\Controllers\Client\ServiceHistoryController;
use App\Http\Controllers\ServiceProvider\DashboardController as ProviderDashboardController;
use App\Http\Controllers\ServiceProvider\ProfileController as ProviderProfileController;
use App\Http\Controllers\ServiceProvider\UsersController as ProviderUsersController;
use App\Http\Controllers\ServiceProvider\ClaimsController as ProviderClaimsController;
use App\Http\Controllers\ServiceProvider\GoodsController as ProviderGoodsController;
use App\Http\Controllers\ServiceProvider\OrdersController as ProviderOrdersController;
use App\Http\Controllers\ServiceProvider\ReportsController as ProviderReportsController;
use App\Http\Controllers\ServiceProvider\WalletController as ProviderWalletController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::get('/home', function () {
    if (! Auth::check()) {
        return redirect()->route('login');
    }

    return match (Auth::user()->user_type) {
        'service_provider' => redirect()->route('service-provider.dashboard'),
        'broker' => redirect()->route('broker.dashboard'),
        'client' => redirect()->route('client.dashboard'),
        default => redirect()->route('admin.home'),
    };
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);

    Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');
});

Route::post('logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('password/confirm', [ConfirmPasswordController::class, 'showConfirmForm'])->middleware('auth')->name('password.confirm');
Route::post('password/confirm', [ConfirmPasswordController::class, 'confirm'])->middleware('auth');

Route::prefix('profile')->as('profile.')->middleware('auth')->group(function () {
    Route::get('password', [ChangePasswordController::class, 'edit'])->name('password.edit');
    Route::post('password', [ChangePasswordController::class, 'update'])->name('password.update');
    Route::post('profile', [ChangePasswordController::class, 'updateProfile'])->name('password.updateProfile');
    Route::post('profile/destroy', [ChangePasswordController::class, 'destroy'])->name('password.destroyProfile');
});

Route::prefix('admin')->as('admin.')->middleware(['auth', 'portal:admin'])->group(function () {
    Route::get('/', [AdminHomeController::class, 'index'])->name('home');
    Route::get('dashboard', [AdminHomeController::class, 'index'])->name('dashboard');

    Route::delete('permissions/destroy', [PermissionsController::class, 'massDestroy'])->name('permissions.massDestroy');
    Route::resource('permissions', PermissionsController::class);

    Route::delete('roles/destroy', [RolesController::class, 'massDestroy'])->name('roles.massDestroy');
    Route::resource('roles', RolesController::class);

    Route::delete('users/destroy', [UsersController::class, 'massDestroy'])->name('users.massDestroy');
    Route::post('users/media', [UsersController::class, 'storeMedia'])->name('users.storeMedia');
    Route::post('users/ckmedia', [UsersController::class, 'storeCKEditorImages'])->name('users.storeCKEditorImages');
    Route::post('users/parse-csv-import', [UsersController::class, 'parseCsvImport'])->name('users.parseCsvImport');
    Route::post('users/process-csv-import', [UsersController::class, 'processCsvImport'])->name('users.processCsvImport');
    Route::resource('users', UsersController::class);

    Route::resource('audit-logs', AuditLogsController::class)->except(['create', 'store', 'edit', 'update', 'destroy']);

    Route::delete('members/destroy', [MemberController::class, 'massDestroy'])->name('members.massDestroy');
    Route::post('members/parse-csv-import', [MemberController::class, 'parseCsvImport'])->name('members.parseCsvImport');
    Route::post('members/process-csv-import', [MemberController::class, 'processCsvImport'])->name('members.processCsvImport');
    Route::resource('members', MemberController::class);

    Route::get('service-providers/dashboard', [ServiceProvidersController::class, 'dashboard'])->name('service-providers.dashboard');
    Route::get('service-providers/{serviceProvider}/license', [ServiceProvidersController::class, 'downloadLicense'])->name('service-providers.license');
    Route::get('service-providers/{serviceProvider}/manage-users', [ServiceProvidersController::class, 'manageUsers'])->name('service-providers.manageUsers');
    Route::post('service-providers/{serviceProvider}/store-user', [ServiceProvidersController::class, 'storeUser'])->name('service-providers.storeUser');
    Route::delete('service-providers/destroy', [ServiceProvidersController::class, 'massDestroy'])->name('service-providers.massDestroy');
    Route::resource('service-providers', ServiceProvidersController::class);

    Route::get('brokers/dashboard', [BrokersController::class, 'dashboard'])->name('brokers.dashboard');
    Route::get('brokers/{broker}/manage-users', [BrokersController::class, 'manageUsers'])->name('brokers.manageUsers');
    Route::post('brokers/{broker}/store-user', [BrokersController::class, 'storeUser'])->name('brokers.storeUser');
    Route::delete('brokers/destroy', [BrokersController::class, 'massDestroy'])->name('brokers.massDestroy');
    Route::resource('brokers', BrokersController::class);

    Route::get('clients/dashboard', [ClientsController::class, 'dashboard'])->name('clients.dashboard');
    Route::delete('clients/destroy', [ClientsController::class, 'massDestroy'])->name('clients.massDestroy');
    Route::resource('clients', ClientsController::class);
    Route::get('payments', [AdminPaymentsController::class, 'index'])->name('payments.index');
    Route::get('payments/{payment}', [AdminPaymentsController::class, 'show'])->name('payments.show');
    Route::post('payments/{payment}/complete', [AdminPaymentsController::class, 'complete'])->name('payments.complete');
    Route::post('payments/{payment}/fail', [AdminPaymentsController::class, 'fail'])->name('payments.fail');
    Route::post('payments/{payment}/cancel', [AdminPaymentsController::class, 'cancel'])->name('payments.cancel');
    Route::resource('insurance-categories', \App\Http\Controllers\Admin\InsuranceCategoriesController::class)->except(['show']);
    Route::resource('insurance-services', \App\Http\Controllers\Admin\InsuranceServicesController::class)->except(['show']);
    Route::resource('zones', \App\Http\Controllers\Admin\ZonesController::class)->except(['show']);
    Route::resource('areas', \App\Http\Controllers\Admin\AreasController::class)->except(['show']);

    Route::get('claims/dashboard', [AdminClaimsController::class, 'dashboard'])->name('claims.dashboard');
    Route::post('claims/{claim}/submit', [AdminClaimsController::class, 'submit'])->name('claims.submit');
    Route::post('claims/{claim}/review', [AdminClaimsController::class, 'review'])->name('claims.review');
    Route::post('claims/{claim}/approve', [AdminClaimsController::class, 'approve'])->name('claims.approve');
    Route::post('claims/{claim}/partial-approve', [AdminClaimsController::class, 'partiallyApprove'])->name('claims.partiallyApprove');
    Route::post('claims/{claim}/reject', [AdminClaimsController::class, 'reject'])->name('claims.reject');
    Route::post('claims/{claim}/mark-paid', [AdminClaimsController::class, 'markAsPaid'])->name('claims.markAsPaid');
    Route::get('claims/{claim}/attachments/{attachment}/download', [AdminClaimsController::class, 'downloadAttachment'])->name('claims.downloadAttachment');
    Route::post('claims/{claim}/upload-attachment', [AdminClaimsController::class, 'uploadAttachment'])->name('claims.uploadAttachment');
    Route::delete('claims/attachments/{attachment}', [AdminClaimsController::class, 'deleteAttachment'])->name('claims.deleteAttachment');
    Route::delete('claims/destroy', [AdminClaimsController::class, 'massDestroy'])->name('claims.massDestroy');
    Route::resource('claims', AdminClaimsController::class);

    Route::resource('goods', GoodsController::class);
    Route::post('goods/{good}/adjust-stock', [GoodsController::class, 'adjustStock'])->name('goods.adjustStock');

    Route::get('orders', [AdminServiceProviderOrdersController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminServiceProviderOrdersController::class, 'show'])->name('orders.show');
    Route::post('orders/{order}/approve', [AdminServiceProviderOrdersController::class, 'approve'])->name('orders.approve');
    Route::post('orders/{order}/fulfill', [AdminServiceProviderOrdersController::class, 'fulfill'])->name('orders.fulfill');
    Route::post('orders/{order}/cancel', [AdminServiceProviderOrdersController::class, 'cancel'])->name('orders.cancel');

    Route::get('wallets', [ServiceProviderWalletsController::class, 'index'])->name('wallets.index');
    Route::get('wallets/{serviceProvider}', [ServiceProviderWalletsController::class, 'show'])->name('wallets.show');
    Route::post('wallets/{serviceProvider}/adjust', [ServiceProviderWalletsController::class, 'adjust'])->name('wallets.adjust');

    Route::get('{module}/{organization}/roles', [ModuleRolesController::class, 'index'])->name('module-roles.index');
    Route::get('{module}/{organization}/roles/create', [ModuleRolesController::class, 'create'])->name('module-roles.create');
    Route::post('{module}/{organization}/roles', [ModuleRolesController::class, 'store'])->name('module-roles.store');
    Route::get('{module}/{organization}/roles/{role}/edit', [ModuleRolesController::class, 'edit'])->name('module-roles.edit');
    Route::put('{module}/{organization}/roles/{role}', [ModuleRolesController::class, 'update'])->name('module-roles.update');
    Route::delete('{module}/{organization}/roles/{role}', [ModuleRolesController::class, 'destroy'])->name('module-roles.destroy');

    Route::get('{module}/{organization}/users', [OrganizationUsersController::class, 'index'])->name('organization-users.index');
    Route::get('{module}/{organization}/users/create', [OrganizationUsersController::class, 'create'])->name('organization-users.create');
    Route::post('{module}/{organization}/users', [OrganizationUsersController::class, 'store'])->name('organization-users.store');
    Route::get('{module}/{organization}/users/{user}/edit', [OrganizationUsersController::class, 'edit'])->name('organization-users.edit');
    Route::put('{module}/{organization}/users/{user}', [OrganizationUsersController::class, 'update'])->name('organization-users.update');
    Route::post('{module}/{organization}/users/{user}/toggle', [OrganizationUsersController::class, 'toggle'])->name('organization-users.toggle');
    Route::delete('{module}/{organization}/users/{user}', [OrganizationUsersController::class, 'destroy'])->name('organization-users.destroy');

    Route::get('reports', [AdminHomeController::class, 'reports'])->name('reports.index');
    Route::get('global-search', [GlobalSearchController::class, 'search'])->name('globalSearch');
});

Route::prefix('service-provider')->as('service-provider.')->middleware(['auth', 'portal:service_provider'])->group(function () {
    Route::get('dashboard', [ProviderDashboardController::class, 'index'])->name('dashboard');
    Route::get('profile', [ProviderProfileController::class, 'show'])->name('profile.show');
    Route::put('profile', [ProviderProfileController::class, 'update'])->name('profile.update');
    Route::get('profile/license', [ProviderProfileController::class, 'downloadLicense'])->name('profile.license');
    Route::get('users', [ProviderUsersController::class, 'index'])->name('users.index');
    Route::post('users', [ProviderUsersController::class, 'store'])->name('users.store');
    Route::get('goods', [ProviderGoodsController::class, 'index'])->name('goods.index');
    Route::get('orders', [ProviderOrdersController::class, 'index'])->name('orders.index');
    Route::get('orders/create', [ProviderOrdersController::class, 'create'])->name('orders.create');
    Route::post('orders', [ProviderOrdersController::class, 'store'])->name('orders.store');
    Route::get('orders/{order}', [ProviderOrdersController::class, 'show'])->name('orders.show');
    Route::get('wallet', [ProviderWalletController::class, 'show'])->name('wallet.show');
    Route::get('claims', [ProviderClaimsController::class, 'index'])->name('claims.index');
    Route::get('claims/create', [ProviderClaimsController::class, 'create'])->name('claims.create');
    Route::post('claims', [ProviderClaimsController::class, 'store'])->name('claims.store');
    Route::get('claims/{claim}', [ProviderClaimsController::class, 'show'])->name('claims.show');
    Route::put('claims/{claim}', [ProviderClaimsController::class, 'update'])->name('claims.update');
    Route::post('claims/{claim}/submit', [ProviderClaimsController::class, 'submit'])->name('claims.submit');
    Route::post('claims/{claim}/attachments', [ProviderClaimsController::class, 'uploadAttachment'])->name('claims.attachments.store');
    Route::get('reports', [ProviderReportsController::class, 'index'])->name('reports.index');
});

Route::prefix('broker')->as('broker.')->middleware(['auth', 'portal:broker'])->group(function () {
    Route::get('dashboard', [BrokerDashboardController::class, 'index'])->name('dashboard');
    Route::get('profile', [BrokerProfileController::class, 'show'])->name('profile.show');
    Route::put('profile', [BrokerProfileController::class, 'update'])->name('profile.update');
    Route::get('users', [BrokerUsersController::class, 'index'])->name('users.index');
    Route::post('users', [BrokerUsersController::class, 'store'])->name('users.store');
    Route::get('clients', [BrokerPortalClientsController::class, 'index'])->name('clients.index');
    Route::post('clients', [BrokerPortalClientsController::class, 'store'])->name('clients.store');
    Route::get('clients/{client}', [BrokerPortalClientsController::class, 'show'])->name('clients.show');
    Route::put('clients/{client}', [BrokerPortalClientsController::class, 'update'])->name('clients.update');
    Route::get('claims', [BrokerClaimsController::class, 'index'])->name('claims.index');
    Route::get('claims/{claim}', [BrokerClaimsController::class, 'show'])->name('claims.show');
    Route::get('reports', [BrokerReportsController::class, 'index'])->name('reports.index');
});

Route::prefix('client')->as('client.')->middleware(['auth', 'portal:client'])->group(function () {
    Route::get('dashboard', [ClientDashboardController::class, 'index'])->name('dashboard');
    Route::get('profile', [ClientProfileController::class, 'show'])->name('profile.show');
    Route::put('profile', [ClientProfileController::class, 'update'])->name('profile.update');
    Route::get('broker', [ClientBrokerController::class, 'show'])->name('broker.show');
    Route::get('claims', [ClientClaimsController::class, 'index'])->name('claims.index');
    Route::get('claims/{claim}', [ClientClaimsController::class, 'show'])->name('claims.show');
    Route::get('service-history', [ServiceHistoryController::class, 'index'])->name('service-history.index');
    Route::get('payments', [ClientPaymentsController::class, 'index'])->name('payments.index');
    Route::get('payments/create', [ClientPaymentsController::class, 'create'])->name('payments.create');
    Route::post('payments', [ClientPaymentsController::class, 'store'])->name('payments.store');
    Route::get('payments/{payment}', [ClientPaymentsController::class, 'show'])->name('payments.show');
});
