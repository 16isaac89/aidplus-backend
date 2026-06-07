@extends('layouts.admin')
@section('content')
<x-ui.page-header title="Service History" subtitle="Historical services delivered through connected providers." />
<div class="card p-4"><table class="table"><thead><tr><th>Service Date</th><th>Provider</th><th>Description</th><th>Status</th></tr></thead><tbody>@forelse($claims as $claim)<tr><td>{{ optional($claim->service_date)->format('Y-m-d') }}</td><td>{{ $claim->serviceProvider->name ?? '' }}</td><td>{{ $claim->service_description }}</td><td><x-ui.status-badge :status="$claim->status" /></td></tr>@empty<tr><td colspan="4" class="text-center text-muted">No service history found.</td></tr>@endforelse</tbody></table>{{ $claims->links() }}</div>
@endsection
