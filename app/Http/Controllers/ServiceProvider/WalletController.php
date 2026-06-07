<?php

namespace App\Http\Controllers\ServiceProvider;

use App\Http\Controllers\Controller;
use App\Services\ServiceProviders\ServiceProviderWalletService;
use Gate;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class WalletController extends Controller
{
    public function __construct(private readonly ServiceProviderWalletService $walletService)
    {
    }

    public function show(): View
    {
        abort_if(Gate::denies('service_provider_wallet_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $serviceProvider = auth()->user()->serviceProvider()->firstOrFail();
        $wallet = $this->walletService->ensureWallet($serviceProvider)->load(['transactions.claim', 'transactions.order']);

        return view('service-providers.wallet.show', compact('wallet', 'serviceProvider'));
    }
}
