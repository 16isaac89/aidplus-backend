@extends('layouts.admin')
@section('content')
<x-ui.page-header title="Submit Payment" subtitle="Pay for an insurance category using MTN Mobile Money or Airtel Money." />
<div class="card p-4">
    <form method="POST" action="{{ route('client.payments.store') }}" class="row g-3">
        @csrf
        <div class="col-md-6">
            <label class="form-label">Insurance Category</label>
            <select class="form-select" name="insurance_category_uuid" required>
                <option value="">Select category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->uuid }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Payment Method</label>
            <select class="form-select" name="payment_method" required>
                @foreach(\App\Models\ClientPaymentTransaction::PAYMENT_METHOD_SELECT as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4"><label class="form-label">Amount</label><input type="number" step="0.01" min="0.01" class="form-control" name="amount" required></div>
        <div class="col-md-4"><label class="form-label">Currency</label><input class="form-control" name="currency" value="UGX"></div>
        <div class="col-md-4"><label class="form-label">Payer Phone</label><input class="form-control" name="phone_number" required></div>
        <div class="col-12"><label class="form-label">Transaction Reference</label><input class="form-control" name="transaction_reference"></div>
        <div class="col-12"><label class="form-label">Notes</label><textarea class="form-control" name="notes"></textarea></div>
        <div class="col-12 d-flex gap-2">
            <button class="btn btn-primary">Submit Payment</button>
            <a class="btn btn-outline-secondary" href="{{ route('client.payments.index') }}">Cancel</a>
        </div>
    </form>
</div>
@endsection
