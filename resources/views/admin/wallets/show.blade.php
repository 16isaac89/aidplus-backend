@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <p class="aidplus-eyebrow mb-1">Finance</p>
        <h2 class="h4 mb-1">{{ $serviceProvider->name }} Wallet</h2>
        <p class="text-muted mb-0">Current balance: {{ number_format($wallet->balance, 2) }}</p>
    </div>
    <a href="{{ route('admin.wallets.index') }}" class="btn btn-outline-secondary">Back to Wallets</a>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white"><h3 class="h6 mb-0">Manual Adjustment</h3></div>
            <div class="card-body">
                <form action="{{ route('admin.wallets.adjust', $serviceProvider) }}" method="POST" class="row g-3">
                    @csrf
                    <div class="col-12"><label class="form-label">Type</label><select name="type" class="form-select"><option value="manual_credit">Credit</option><option value="manual_debit">Debit</option></select></div>
                    <div class="col-12"><label class="form-label">Amount</label><input type="number" step="0.01" name="amount" class="form-control" required></div>
                    <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="4" required></textarea></div>
                    <div class="col-12"><button class="btn btn-primary w-100">Post Adjustment</button></div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white"><h3 class="h6 mb-0">Transactions</h3></div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle aidplus-datatable">
                        <thead><tr><th>Date</th><th>Type</th><th>Reference</th><th>Amount</th><th>Balance After</th><th>Description</th></tr></thead>
                        <tbody>
                            @foreach($wallet->transactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->created_at?->format('Y-m-d H:i') }}</td>
                                    <td>{{ App\Models\ServiceProviderWalletTransaction::TYPE_SELECT[$transaction->type] ?? $transaction->type }}</td>
                                    <td>{{ $transaction->reference ?: ($transaction->claim?->claim_number ?: $transaction->order?->order_number) }}</td>
                                    <td>{{ number_format($transaction->amount, 2) }}</td>
                                    <td>{{ number_format($transaction->balance_after, 2) }}</td>
                                    <td>{{ $transaction->description }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
