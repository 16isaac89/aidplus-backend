@extends('layouts.admin')
@section('content')
<x-ui.page-header :title="$payment->reference_number" subtitle="Review your submitted payment transaction and current processing state." />
<div class="card p-4">
    <dl class="row mb-0">
        <dt class="col-sm-4">Insurance Category</dt><dd class="col-sm-8">{{ $payment->insuranceCategory?->name }}</dd>
        <dt class="col-sm-4">Payment Method</dt><dd class="col-sm-8">{{ \App\Models\ClientPaymentTransaction::PAYMENT_METHOD_SELECT[$payment->payment_method] ?? $payment->payment_method }}</dd>
        <dt class="col-sm-4">Amount</dt><dd class="col-sm-8">{{ number_format((float) $payment->amount, 2) }} {{ $payment->currency }}</dd>
        <dt class="col-sm-4">Phone Number</dt><dd class="col-sm-8">{{ $payment->phone_number }}</dd>
        <dt class="col-sm-4">Status</dt><dd class="col-sm-8"><x-ui.status-badge :status="$payment->status" /></dd>
        <dt class="col-sm-4">Transaction Reference</dt><dd class="col-sm-8">{{ $payment->transaction_reference ?: 'Not provided' }}</dd>
        <dt class="col-sm-4">Provider Reference</dt><dd class="col-sm-8">{{ $payment->provider_reference ?: 'Pending' }}</dd>
        <dt class="col-sm-4">Failure Reason</dt><dd class="col-sm-8">{{ $payment->failure_reason ?: 'None' }}</dd>
        <dt class="col-sm-4">Notes</dt><dd class="col-sm-8">{{ $payment->notes ?: 'No notes' }}</dd>
        <dt class="col-sm-4">Submitted</dt><dd class="col-sm-8">{{ optional($payment->created_at)->format('Y-m-d H:i') }}</dd>
    </dl>
</div>
@endsection
