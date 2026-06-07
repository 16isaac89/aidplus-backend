@extends('layouts.admin')
@section('content')
<x-ui.page-header title="Provider Reports" subtitle="Claims performance and payment visibility." />
<div class="row g-4 mb-4"><x-ui.stat-card title="Paid Amount" :value="number_format($paidClaims,2)" icon="fa-wallet" tone="success" /></div>
<div class="card p-4"><div class="table-responsive"><table class="table"><thead><tr><th>Claim</th><th>Client</th><th>Status</th><th>Claimed</th><th>Approved</th></tr></thead><tbody>@foreach($claims as $claim)<tr><td>{{ $claim->claim_number }}</td><td>{{ $claim->client->display_name }}</td><td><x-ui.status-badge :status="$claim->status" /></td><td>{{ number_format($claim->amount_claimed,2) }}</td><td>{{ number_format($claim->amount_approved ?? 0,2) }}</td></tr>@endforeach</tbody></table></div>{{ $claims->links() }}</div>
@endsection
