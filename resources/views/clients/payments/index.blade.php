@extends('layouts.admin')
@section('content')
<x-ui.page-header title="My Payments" subtitle="Track insurance-category payments submitted through mobile money or Airtel Money." />
<div class="mb-3">
    <a class="btn btn-primary" href="{{ route('client.payments.create') }}">New Payment</a>
</div>
<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Reference</th>
                    <th>Category</th>
                    <th>Method</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Submitted</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                    <tr>
                        <td>{{ $payment->reference_number }}</td>
                        <td>{{ $payment->insuranceCategory?->name }}</td>
                        <td>{{ \App\Models\ClientPaymentTransaction::PAYMENT_METHOD_SELECT[$payment->payment_method] ?? $payment->payment_method }}</td>
                        <td>{{ number_format((float) $payment->amount, 2) }} {{ $payment->currency }}</td>
                        <td><x-ui.status-badge :status="$payment->status" /></td>
                        <td>{{ optional($payment->created_at)->format('Y-m-d H:i') }}</td>
                        <td><a class="btn btn-sm btn-outline-primary" href="{{ route('client.payments.show', $payment) }}">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No payments submitted yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $payments->links() }}</div>
</div>
@endsection
