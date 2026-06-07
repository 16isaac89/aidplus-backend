@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <p class="aidplus-eyebrow mb-1">Supply Management</p>
        <h2 class="h4 mb-1">Service Provider Orders</h2>
        <p class="text-muted mb-0">Review submitted orders, approve stock allocation, and fulfill from provider wallets.</p>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form class="row g-3">
            <div class="col-md-5">
                <label class="form-label">Service Provider</label>
                <select name="service_provider_id" class="form-select">
                    <option value="">All providers</option>
                    @foreach($serviceProviders as $serviceProvider)
                        <option value="{{ $serviceProvider->id }}" {{ request('service_provider_id') == $serviceProvider->id ? 'selected' : '' }}>{{ $serviceProvider->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All statuses</option>
                    @foreach(App\Models\ServiceProviderOrder::STATUS_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end"><button class="btn btn-outline-primary w-100">Filter Orders</button></div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle aidplus-datatable">
                <thead>
                    <tr><th>Order</th><th>Provider</th><th>Total</th><th>Status</th><th>Submitted</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td><div class="fw-semibold">{{ $order->order_number }}</div><div class="text-muted small">{{ $order->items->count() }} items</div></td>
                            <td>{{ $order->serviceProvider->name }}</td>
                            <td>{{ number_format($order->total_amount, 2) }}</td>
                            <td><span class="badge text-bg-light border">{{ App\Models\ServiceProviderOrder::STATUS_SELECT[$order->status] ?? ucfirst($order->status) }}</span></td>
                            <td>{{ optional($order->submitted_at)->format('Y-m-d H:i') }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-secondary">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
