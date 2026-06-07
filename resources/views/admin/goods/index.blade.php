@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <p class="aidplus-eyebrow mb-1">Supply Management</p>
        <h2 class="h4 mb-1">Goods & Stock</h2>
        <p class="text-muted mb-0">Manage inventory, restock items, and monitor low-stock goods.</p>
    </div>
    <a href="{{ route('admin.goods.create') }}" class="btn btn-primary">Add Good</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle aidplus-datatable">
                <thead>
                    <tr>
                        <th>Good</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Quick Adjustment</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($goods as $good)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $good->name }}</div>
                                <div class="text-muted small">SKU: {{ $good->sku }}</div>
                            </td>
                            <td>{{ number_format($good->unit_price, 2) }} / {{ $good->unit_of_measure }}</td>
                            <td>
                                <div class="fw-semibold {{ $good->current_stock <= $good->reorder_level ? 'text-danger' : '' }}">{{ $good->current_stock }}</div>
                                <div class="text-muted small">Reorder level: {{ $good->reorder_level }}</div>
                            </td>
                            <td><span class="badge {{ $good->status === 'active' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($good->status) }}</span></td>
                            <td>
                                <form action="{{ route('admin.goods.adjustStock', $good) }}" method="POST" class="row g-2 align-items-center">
                                    @csrf
                                    <div class="col-md-4"><input type="number" name="quantity" class="form-control form-control-sm" placeholder="Qty" required></div>
                                    <div class="col-md-4">
                                        <select name="movement_type" class="form-select form-select-sm">
                                            <option value="restock">Restock</option>
                                            <option value="adjustment">Adjustment</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4"><button class="btn btn-sm btn-outline-primary w-100">Apply</button></div>
                                </form>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.goods.show', $good) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                <a href="{{ route('admin.goods.edit', $good) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ route('admin.goods.destroy', $good) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this good?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
