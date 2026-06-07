@extends('layouts.admin')
@section('content')
<x-ui.page-header title="My Claims" subtitle="All claims linked to your client account." />
<div class="card p-4"><table class="table"><thead><tr><th>Claim</th><th>Provider</th><th>Claimed</th><th>Status</th></tr></thead><tbody>@forelse($claims as $claim)<tr><td><a href="{{ route('client.claims.show', $claim) }}">{{ $claim->claim_number }}</a></td><td>{{ $claim->serviceProvider->name ?? '' }}</td><td>{{ number_format($claim->amount_claimed, 2) }}</td><td><x-ui.status-badge :status="$claim->status" /></td></tr>@empty<tr><td colspan="4" class="text-center text-muted">No claims found.</td></tr>@endforelse</tbody></table>{{ $claims->links() }}</div>
@endsection
