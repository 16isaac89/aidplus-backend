@extends('layouts.admin')

@section('content')
<x-ui.page-header
    title="Client Payments"
    subtitle="Track mobile-money insurance payments submitted by clients across categories."
/>

<div class="card aidplus-surface">
    <div class="card-header">
        <div>
            <h2 class="h5 mb-1">Payment ledger</h2>
            <div class="text-muted small">{{ $payments->count() }} records on this page.</div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive aidplus-table-shell">
            <table class="table table-hover align-middle aidplus-table mb-0">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Client</th>
                        <th>Category</th>
                        <th>Method</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th class="text-end"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td class="fw-semibold">{{ $payment->reference_number }}</td>
                            <td>{{ $payment->client?->display_name }}</td>
                            <td>{{ $payment->insuranceCategory?->name }}</td>
                            <td>{{ \App\Models\ClientPaymentTransaction::PAYMENT_METHOD_SELECT[$payment->payment_method] ?? $payment->payment_method }}</td>
                            <td>{{ number_format((float) $payment->amount, 2) }} {{ $payment->currency }}</td>
                            <td><x-ui.status-badge :status="$payment->status" /></td>
                            <td>{{ optional($payment->created_at)->format('Y-m-d H:i') }}</td>
                            <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.payments.show', $payment) }}">View</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8"><div class="empty-state my-3">No payment transactions found.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $payments->links() }}</div>
    </div>
</div>
@endsection
