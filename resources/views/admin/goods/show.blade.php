@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <p class="aidplus-eyebrow mb-1">Supply Management</p>
        <h2 class="h4 mb-1">{{ $good->name }}</h2>
        <p class="text-muted mb-0">SKU {{ $good->sku }}</p>
    </div>
    <a href="{{ route('admin.goods.index') }}" class="btn btn-outline-secondary">Back to Goods</a>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <dl class="row mb-0">
                <dt class="col-5">Status</dt><dd class="col-7">{{ ucfirst($good->status) }}</dd>
                <dt class="col-5">Unit Price</dt><dd class="col-7">{{ number_format($good->unit_price, 2) }}</dd>
                <dt class="col-5">Stock</dt><dd class="col-7">{{ $good->current_stock }}</dd>
                <dt class="col-5">Reorder</dt><dd class="col-7">{{ $good->reorder_level }}</dd>
                <dt class="col-5">Description</dt><dd class="col-7">{{ $good->description ?: 'None' }}</dd>
            </dl>
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white"><h3 class="h6 mb-0">Stock Movements</h3></div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead><tr><th>Date</th><th>Type</th><th>Qty</th><th>Before</th><th>After</th><th>Notes</th></tr></thead>
                        <tbody>
                            @forelse($good->stockMovements as $movement)
                                <tr>
                                    <td>{{ $movement->created_at?->format('Y-m-d H:i') }}</td>
                                    <td>{{ ucwords(str_replace('_', ' ', $movement->movement_type)) }}</td>
                                    <td>{{ $movement->quantity }}</td>
                                    <td>{{ $movement->quantity_before }}</td>
                                    <td>{{ $movement->quantity_after }}</td>
                                    <td>{{ $movement->notes ?: 'N/A' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted">No stock movements recorded yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
