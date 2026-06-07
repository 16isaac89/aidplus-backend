@extends('layouts.admin')
@section('content')
<x-ui.page-header title="Broker Claims" subtitle="Claims linked to broker-managed clients." />
<div class="card p-4"><table class="table"><thead><tr><th>Claim</th><th>Client</th><th>Provider</th><th>Status</th></tr></thead><tbody>@forelse($claims as $claim)<tr><td><a href="{{ route('broker.claims.show', $claim) }}">{{ $claim->claim_number }}</a></td><td>{{ $claim->client->display_name }}</td><td>{{ $claim->serviceProvider->name ?? '' }}</td><td><x-ui.status-badge :status="$claim->status" /></td></tr>@empty<tr><td colspan="4" class="text-center text-muted">No claims found.</td></tr>@endforelse</tbody></table>{{ $claims->links() }}</div>
@endsection
