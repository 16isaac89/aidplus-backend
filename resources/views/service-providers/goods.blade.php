@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <p class="aidplus-eyebrow mb-1">Supplies</p>
        <h2 class="h4 mb-1">Available Goods</h2>
        <p class="text-muted mb-0">Browse active stock items available for service provider ordering.</p>
    </div>
    <a href="{{ route('service-provider.orders.create') }}" class="btn btn-primary">Create Order</a>
</div>
<div class="card border-0 shadow-sm"><div class="card-body"><div class="table-responsive"><table class="table table-hover align-middle aidplus-datatable"><thead><tr><th>Good</th><th>Price</th><th>Stock</th><th>Status</th></tr></thead><tbody>@foreach($goods as $good)<tr><td><div class="fw-semibold">{{ $good->name }}</div><div class="text-muted small">{{ $good->sku }}</div></td><td>{{ number_format($good->unit_price, 2) }} / {{ $good->unit_of_measure }}</td><td>{{ $good->current_stock }}</td><td><span class="badge {{ $good->status === 'active' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($good->status) }}</span></td></tr>@endforeach</tbody></table></div></div></div>
@endsection
