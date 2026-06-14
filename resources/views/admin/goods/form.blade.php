@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <p class="aidplus-eyebrow mb-1">Supply Management</p>
        <h2 class="h4 mb-1">{{ $good->exists ? 'Edit Good' : 'Create Good' }}</h2>
        <p class="text-muted mb-0">Maintain catalog details, pricing, and stock posture.</p>
    </div>
    <a href="{{ route('admin.goods.index') }}" class="btn btn-outline-secondary">Back to Goods</a>
</div>

<form action="{{ $action }}" method="POST" class="card aidplus-surface">
    @csrf
    @if($method !== 'POST') @method($method) @endif
    <div class="card-body row g-4">
        <div class="col-12">
            <div class="aidplus-form-section">
                <div class="aidplus-form-section-title">
                    <div>
                        <h5>Catalogue Details</h5>
                        <div class="aidplus-form-section-hint">Keep item identity and commercial data consistent.</div>
                    </div>
                </div>
                <div class="row g-4">
                    <div class="col-md-6"><label class="form-label">Name</label><input type="text" name="name" class="form-control" value="{{ old('name', $good->name) }}" required></div>
                    <div class="col-md-6"><label class="form-label">SKU</label><input type="text" name="sku" class="form-control" value="{{ old('sku', $good->sku) }}" required></div>
                    <div class="col-md-4"><label class="form-label">Unit</label><input type="text" name="unit_of_measure" class="form-control" value="{{ old('unit_of_measure', $good->unit_of_measure) }}" required></div>
                    <div class="col-md-4"><label class="form-label">Unit Price</label><input type="number" step="0.01" name="unit_price" class="form-control" value="{{ old('unit_price', $good->unit_price) }}" required></div>
                    <div class="col-md-4"><label class="form-label">Current Stock</label><input type="number" name="current_stock" class="form-control" value="{{ old('current_stock', $good->current_stock ?? 0) }}" required></div>
                    <div class="col-md-4"><label class="form-label">Reorder Level</label><input type="number" name="reorder_level" class="form-control" value="{{ old('reorder_level', $good->reorder_level ?? 0) }}"></div>
                    <div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select">@foreach(App\Models\Good::STATUS_SELECT as $key => $label)<option value="{{ $key }}" {{ old('status', $good->status) === $key ? 'selected' : '' }}>{{ $label }}</option>@endforeach</select></div>
                    <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="4">{{ old('description', $good->description) }}</textarea></div>
                </div>
            </div>
        </div>
    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
        <button type="submit" class="btn btn-primary">{{ $good->exists ? 'Update Good' : 'Create Good' }}</button>
    </div>
</form>
@endsection
