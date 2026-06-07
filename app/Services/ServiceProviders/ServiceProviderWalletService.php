<?php

namespace App\Services\ServiceProviders;

use App\Models\Claim;
use App\Models\ServiceProvider;
use App\Models\ServiceProviderOrder;
use App\Models\ServiceProviderWallet;
use App\Models\ServiceProviderWalletTransaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ServiceProviderWalletService
{
    public function ensureWallet(ServiceProvider $serviceProvider): ServiceProviderWallet
    {
        return ServiceProviderWallet::firstOrCreate(
            ['service_provider_id' => $serviceProvider->id],
            ['balance' => 0]
        );
    }

    public function creditClaim(Claim $claim, User $actor): ?ServiceProviderWalletTransaction
    {
        if ($claim->amount_approved === null || $claim->service_provider_id === null) {
            return null;
        }

        return DB::transaction(function () use ($claim, $actor) {
            $existing = ServiceProviderWalletTransaction::where('claim_id', $claim->id)
                ->where('type', 'claim_credit')
                ->first();

            if ($existing) {
                return $existing;
            }

            $wallet = $this->ensureWallet($claim->serviceProvider()->firstOrFail());
            $before = (float) $wallet->balance;
            $amount = (float) $claim->amount_approved;
            $after = $before + $amount;

            $wallet->update(['balance' => $after]);

            return ServiceProviderWalletTransaction::create([
                'service_provider_wallet_id' => $wallet->id,
                'service_provider_id' => $claim->service_provider_id,
                'claim_id' => $claim->id,
                'type' => 'claim_credit',
                'amount' => $amount,
                'balance_before' => $before,
                'balance_after' => $after,
                'reference' => $claim->claim_number,
                'description' => 'Claim payout credited to provider wallet.',
                'created_by' => $actor->id,
            ]);
        });
    }

    public function debitOrder(ServiceProviderOrder $order, User $actor): ServiceProviderWalletTransaction
    {
        return DB::transaction(function () use ($order, $actor) {
            $existing = ServiceProviderWalletTransaction::where('service_provider_order_id', $order->id)
                ->where('type', 'order_debit')
                ->first();

            if ($existing) {
                return $existing;
            }

            $wallet = $this->ensureWallet($order->serviceProvider()->firstOrFail());
            $before = (float) $wallet->balance;
            $amount = (float) $order->total_amount;
            $after = $before - $amount;

            if ($after < 0) {
                throw new InvalidArgumentException('Insufficient provider wallet balance to fulfill this order.');
            }

            $wallet->update(['balance' => $after]);

            return ServiceProviderWalletTransaction::create([
                'service_provider_wallet_id' => $wallet->id,
                'service_provider_id' => $order->service_provider_id,
                'service_provider_order_id' => $order->id,
                'type' => 'order_debit',
                'amount' => $amount,
                'balance_before' => $before,
                'balance_after' => $after,
                'reference' => $order->order_number,
                'description' => 'Goods order fulfilled and charged to provider wallet.',
                'created_by' => $actor->id,
            ]);
        });
    }

    public function manualAdjust(ServiceProvider $serviceProvider, string $type, float $amount, string $description, User $actor): ServiceProviderWalletTransaction
    {
        return DB::transaction(function () use ($serviceProvider, $type, $amount, $description, $actor) {
            $wallet = $this->ensureWallet($serviceProvider);
            $before = (float) $wallet->balance;

            if (! in_array($type, ['manual_credit', 'manual_debit'], true)) {
                throw new InvalidArgumentException('Unsupported wallet adjustment type.');
            }

            $after = $type === 'manual_credit' ? $before + $amount : $before - $amount;

            if ($after < 0) {
                throw new InvalidArgumentException('Wallet balance cannot become negative.');
            }

            $wallet->update(['balance' => $after]);

            return ServiceProviderWalletTransaction::create([
                'service_provider_wallet_id' => $wallet->id,
                'service_provider_id' => $serviceProvider->id,
                'type' => $type,
                'amount' => $amount,
                'balance_before' => $before,
                'balance_after' => $after,
                'description' => $description,
                'created_by' => $actor->id,
            ]);
        });
    }
}
