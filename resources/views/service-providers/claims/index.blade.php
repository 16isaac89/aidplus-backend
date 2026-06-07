@extends('layouts.admin')
@section('content')
<x-ui.page-header title="Provider Claims" subtitle="Draft, submit, and track provider-scoped claims.">
    <x-slot name="actions"><a href="{{ route('service-provider.claims.create') }}" class="btn btn-primary">New Claim</a></x-slot>
</x-ui.page-header>
<div class="card p-4"><div class="table-responsive"><table class="table aidplus-datatable"><thead><tr><th>Claim</th><th>Client</th><th>Amount</th><th>Status</th><th>Date</th></tr></thead><tbody>@foreach($claims as $claim)<tr><td><a href="{{ route('service-provider.claims.show', $claim) }}">{{ $claim->claim_number }}</a></td><td>{{ $claim->client->display_name }}</td><td>{{ number_format($claim->amount_claimed, 2) }}</td><td><x-ui.status-badge :status="$claim->status" /></td><td>{{ optional($claim->claim_date)->format('Y-m-d') }}</td></tr>@endforeach</tbody></table></div></div>
@endsection
