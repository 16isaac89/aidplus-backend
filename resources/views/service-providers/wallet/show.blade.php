@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4"><div><p class="aidplus-eyebrow mb-1">Finance</p><h2 class="h4 mb-1">Provider Wallet</h2><p class="text-muted mb-0">{{ $serviceProvider->name }} balance: {{ number_format($wallet->balance, 2) }}</p></div></div>
<div class="card border-0 shadow-sm"><div class="card-body"><div class="table-responsive"><table class="table table-hover align-middle aidplus-datatable"><thead><tr><th>Date</th><th>Type</th><th>Reference</th><th>Amount</th><th>Balance After</th><th>Description</th></tr></thead><tbody>@foreach($wallet->transactions as $transaction)<tr><td>{{ $transaction->created_at?->format('Y-m-d H:i') }}</td><td>{{ App\Models\ServiceProviderWalletTransaction::TYPE_SELECT[$transaction->type] ?? $transaction->type }}</td><td>{{ $transaction->reference ?: ($transaction->claim?->claim_number ?: $transaction->order?->order_number) }}</td><td>{{ number_format($transaction->amount, 2) }}</td><td>{{ number_format($transaction->balance_after, 2) }}</td><td>{{ $transaction->description }}</td></tr>@endforeach</tbody></table></div></div></div>
@endsection
