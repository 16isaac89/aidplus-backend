<?php

namespace App\Services\Payments;

use App\Models\ClientPaymentTransaction;
use App\Models\InsuranceCategory;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ClientPaymentTransactionService
{
    public function createForClient(User $actor, array $data): ClientPaymentTransaction
    {
        return DB::transaction(function () use ($actor, $data) {
            $category = InsuranceCategory::where('uuid', $data['insurance_category_uuid'])->firstOrFail();

            return ClientPaymentTransaction::create([
                'reference_number' => $this->generateReferenceNumber(),
                'client_id' => $actor->client_id,
                'insurance_category_id' => $category->id,
                'payment_method' => $data['payment_method'],
                'amount' => $data['amount'],
                'currency' => $data['currency'] ?? 'UGX',
                'phone_number' => $data['phone_number'],
                'status' => 'pending',
                'transaction_reference' => $data['transaction_reference'] ?? null,
                'notes' => $data['notes'] ?? null,
                'created_by' => $actor->id,
                'meta' => [
                    'channel' => 'client_portal',
                ],
            ]);
        });
    }

    public function markStatus(ClientPaymentTransaction $payment, User $actor, string $status, array $data = []): ClientPaymentTransaction
    {
        return DB::transaction(function () use ($payment, $actor, $status, $data) {
            $payment->update([
                'status' => $status,
                'provider_reference' => $data['provider_reference'] ?? $payment->provider_reference,
                'transaction_reference' => $data['transaction_reference'] ?? $payment->transaction_reference,
                'failure_reason' => $status === 'failed' ? ($data['failure_reason'] ?? $payment->failure_reason) : null,
                'notes' => $data['notes'] ?? $payment->notes,
                'paid_at' => $status === 'completed' ? now() : $payment->paid_at,
                'updated_by' => $actor->id,
            ]);

            return $payment->fresh(['client', 'insuranceCategory', 'createdBy', 'updatedBy']);
        });
    }

    protected function generateReferenceNumber(): string
    {
        return 'PAY-'.now()->format('YmdHis').'-'.Str::upper(Str::random(6));
    }
}
