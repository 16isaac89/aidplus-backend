@extends('layouts.admin')
@section('content')
<x-ui.page-header title="Broker Reports" subtitle="Client mix and claim activity across this broker book." />
<div class="row g-4"><div class="col-lg-5"><div class="card p-4"><h5>Clients</h5><table class="table"><thead><tr><th>Name</th><th>Claims</th></tr></thead><tbody>@foreach($clients as $client)<tr><td>{{ $client->display_name }}</td><td>{{ $client->claims_count }}</td></tr>@endforeach</tbody></table>{{ $clients->links() }}</div></div><div class="col-lg-7"><div class="card p-4"><h5>Claims</h5><table class="table"><thead><tr><th>Claim</th><th>Client</th><th>Status</th></tr></thead><tbody>@foreach($claims as $claim)<tr><td>{{ $claim->claim_number }}</td><td>{{ $claim->client->display_name }}</td><td><x-ui.status-badge :status="$claim->status" /></td></tr>@endforeach</tbody></table>{{ $claims->links() }}</div></div></div>
@endsection
