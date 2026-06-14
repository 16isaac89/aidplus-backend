@extends('layouts.admin')
@section('content')
<x-ui.page-header :title="$payment->reference_number" subtitle="Review, approve, fail, or cancel the client payment transaction." />
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card p-4">
            <dl class="row mb-0">
                <dt class="col-sm-4">Client</dt><dd class="col-sm-8">{{ $payment->client?->display_name }}</dd>
                <dt class="col-sm-4">Insurance Category</dt><dd class="col-sm-8">{{ $payment->insuranceCategory?->name }}</dd>
                <dt class="col-sm-4">Method</dt><dd class="col-sm-8">{{ \App\Models\ClientPaymentTransaction::PAYMENT_METHOD_SELECT[$payment->payment_method] ?? $payment->payment_method }}</dd>
                <dt class="col-sm-4">Amount</dt><dd class="col-sm-8">{{ number_format((float) $payment->amount, 2) }} {{ $payment->currency }}</dd>
                <dt class="col-sm-4">Phone</dt><dd class="col-sm-8">{{ $payment->phone_number }}</dd>
                <dt class="col-sm-4">Status</dt><dd class="col-sm-8"><x-ui.status-badge :status="$payment->status" /></dd>
                <dt class="col-sm-4">Transaction Ref</dt><dd class="col-sm-8">{{ $payment->transaction_reference ?: 'Not provided' }}</dd>
                <dt class="col-sm-4">Provider Ref</dt><dd class="col-sm-8">{{ $payment->provider_reference ?: 'Not provided' }}</dd>
                <dt class="col-sm-4">Notes</dt><dd class="col-sm-8">{{ $payment->notes ?: 'No notes' }}</dd>
                <dt class="col-sm-4">Failure Reason</dt><dd class="col-sm-8">{{ $payment->failure_reason ?: 'None' }}</dd>
            </dl>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card p-4 mb-4">
            <h5 class="mb-3">Mark Completed</h5>
            <form method="POST" action="{{ route('admin.payments.complete', $payment) }}" class="row g-3">
                @csrf
                <div class="col-12"><label class="form-label">Provider Reference</label><input class="form-control" name="provider_reference"></div>
                <div class="col-12"><label class="form-label">Transaction Reference</label><input class="form-control" name="transaction_reference"></div>
                <div class="col-12"><label class="form-label">Notes</label><textarea class="form-control" name="notes"></textarea></div>
                <div class="col-12"><button class="btn btn-success">Complete Payment</button></div>
            </form>
        </div>
        <div class="card p-4 mb-4">
            <h5 class="mb-3">Mark Failed</h5>
            <form method="POST" action="{{ route('admin.payments.fail', $payment) }}" class="row g-3">
                @csrf
                <div class="col-12"><label class="form-label">Failure Reason</label><input class="form-control" name="failure_reason" required></div>
                <div class="col-12"><label class="form-label">Notes</label><textarea class="form-control" name="notes"></textarea></div>
                <div class="col-12"><button class="btn btn-danger">Fail Payment</button></div>
            </form>
        </div>
        <div class="card p-4">
            <h5 class="mb-3">Cancel Transaction</h5>
            <form method="POST" action="{{ route('admin.payments.cancel', $payment) }}" class="row g-3">
                @csrf
                <div class="col-12"><label class="form-label">Notes</label><textarea class="form-control" name="notes"></textarea></div>
                <div class="col-12"><button class="btn btn-outline-secondary">Cancel Payment</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
