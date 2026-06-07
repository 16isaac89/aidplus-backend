<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\WalletAdjustmentRequest;
use App\Models\ServiceProvider;
use App\Services\ServiceProviders\ServiceProviderWalletService;
use Gate;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ServiceProviderWalletsController extends Controller
{
    public function __construct(private readonly ServiceProviderWalletService $walletService)
    {
    }

    public function index(): View
    {
        abort_if(Gate::denies('service_provider_wallet_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $wallets = ServiceProvider::with('wallet')->orderBy('name')->get()->map(function (ServiceProvider $serviceProvider) {
            return $serviceProvider->wallet ?: $this->walletService->ensureWallet($serviceProvider);
        });

        return view('admin.wallets.index', compact('wallets'));
    }

    public function show(ServiceProvider $serviceProvider): View
    {
        abort_if(Gate::denies('service_provider_wallet_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $wallet = $this->walletService->ensureWallet($serviceProvider)->load(['transactions.claim', 'transactions.order', 'transactions.createdBy']);

        return view('admin.wallets.show', compact('wallet', 'serviceProvider'));
    }

    public function adjust(WalletAdjustmentRequest $request, ServiceProvider $serviceProvider): RedirectResponse
    {
        abort_if(Gate::denies('service_provider_wallet_adjust'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $this->walletService->manualAdjust(
            $serviceProvider,
            $request->string('type')->toString(),
            (float) $request->input('amount'),
            $request->string('description')->toString(),
            $request->user(),
        );

        return back()->with('message', 'Wallet adjusted successfully.');
    }
}
