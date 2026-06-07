@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <p class="aidplus-eyebrow mb-1">Supply Management</p>
        <h2 class="h4 mb-1">{{ $order->order_number }}</h2>
        <p class="text-muted mb-0">{{ $order->serviceProvider->name }}</p>
    </div>
    <div class="d-flex gap-2">
        @if($order->status === 'submitted')
            <form action="{{ route('admin.orders.approve', $order) }}" method="POST">@csrf<button class="btn btn-primary">Approve</button></form>
        @endif
        @if($order->status === 'approved')
            <form action="{{ route('admin.orders.fulfill', $order) }}" method="POST">@csrf<button class="btn btn-success">Fulfill Order</button></form>
        @endif
        @if(in_array($order->status, ['submitted', 'approved']))
            <form action="{{ route('admin.orders.cancel', $order) }}" method="POST">@csrf<button class="btn btn-outline-danger">Cancel</button></form>
        @endif
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <dl class="row mb-0">
                <dt class="col-5">Status</dt><dd class="col-7">{{ App\Models\ServiceProviderOrder::STATUS_SELECT[$order->status] ?? ucfirst($order->status) }}</dd>
                <dt class="col-5">Total</dt><dd class="col-7">{{ number_format($order->total_amount, 2) }}</dd>
                <dt class="col-5">Wallet Balance</dt><dd class="col-7">{{ number_format(optional($order->serviceProvider->wallet)->balance ?? 0, 2) }}</dd>
                <dt class="col-5">Ordered By</dt><dd class="col-7">{{ $order->orderedByUser?->name ?: 'N/A' }}</dd>
                <dt class="col-5">Notes</dt><dd class="col-7">{{ $order->notes ?: 'None' }}</dd>
            </dl>
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4"><div class="card-header bg-white"><h3 class="h6 mb-0">Items</h3></div><div class="card-body">
            <div class="table-responsive"><table class="table table-sm align-middle"><thead><tr><th>Good</th><th>Qty</th><th>Unit Price</th><th>Total</th></tr></thead><tbody>@foreach($order->items as $item)<tr><td>{{ $item->good->name }}</td><td>{{ $item->quantity }}</td><td>{{ number_format($item->unit_price, 2) }}</td><td>{{ number_format($item->line_total, 2) }}</td></tr>@endforeach</tbody></table></div>
        </div></div>
        <div class="card border-0 shadow-sm"><div class="card-header bg-white"><h3 class="h6 mb-0">Wallet Transactions</h3></div><div class="card-body">
            <div class="table-responsive"><table class="table table-sm align-middle"><thead><tr><th>Date</th><th>Type</th><th>Amount</th><th>Balance After</th><th>Description</th></tr></thead><tbody>@forelse($order->walletTransactions as $transaction)<tr><td>{{ $transaction->created_at?->format('Y-m-d H:i') }}</td><td>{{ App\Models\ServiceProviderWalletTransaction::TYPE_SELECT[$transaction->type] ?? $transaction->type }}</td><td>{{ number_format($transaction->amount, 2) }}</td><td>{{ number_format($transaction->balance_after, 2) }}</td><td>{{ $transaction->description }}</td></tr>@empty<tr><td colspan="5" class="text-center text-muted">No wallet transactions for this order yet.</td></tr>@endforelse</tbody></table></div>
        </div></div>
    </div>
</div>
@endsection
