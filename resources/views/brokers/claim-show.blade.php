@extends('layouts.admin')
@section('content')
<x-ui.page-header :title="$claim->claim_number" subtitle="Claim detail with attachments and timeline." />
<div class="row g-4"><div class="col-lg-8"><div class="card p-4"><div class="row g-3"><div class="col-md-6"><strong>Client</strong>
<div>{{ $claim->client->display_name }}</div></div><div class="col-md-6"><strong>Provider</strong><div>{{ $claim->serviceProvider->name ?? '' }}
    
</div></div><div class="col-md-6"><strong>Claimed</strong><div>{{ number_format($claim->amount_claimed,2) }}</div></div><div class="col-md-6"><strong>Status</strong><div><x-ui.status-badge :status="$claim->status" /></div></div><div class="col-12"><strong>Description</strong><div>{{ $claim->service_description }}</div></div></div></div></div><div class="col-lg-4"><div class="card p-4 mb-4"><h5>Attachments</h5>@forelse($claim->attachments as $attachment)<div class="border rounded-4 p-3 mb-2"><div>{{ $attachment->original_name }}</div><a class="btn btn-sm btn-outline-primary mt-2" href="{{ route('api.claims.download', [$claim, $attachment]) }}">Download</a></div>@empty<div class="text-muted small">No attachments.</div>@endforelse</div><div class="card p-4"><h5>Timeline</h5>@forelse($claim->statusHistories as $history)<div class="timeline-item"><div class="fw-semibold">{{ str($history->new_status)->replace('_',' ')->title() }}</div><div class="small text-muted">{{ $history->notes }}</div></div>@empty<div class="text-muted small">No timeline yet.</div>@endforelse</div></div></div>
@endsection
