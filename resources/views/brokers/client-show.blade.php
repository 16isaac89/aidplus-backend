@extends('layouts.admin')
@section('content')
<x-ui.page-header :title="$client->display_name" subtitle="Client profile, broker-linked details, and claim visibility." />
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card p-4">
            <form method="POST" action="{{ route('broker.clients.update', $client) }}" class="row g-3">
                @csrf
                @method('PUT')
                <div class="col-md-6"><label class="form-label">Client Type</label><select class="form-select" name="client_type"><option value="individual" @selected($client->client_type==='individual')>Individual</option><option value="company" @selected($client->client_type==='company')>Company</option></select></div>
                <div class="col-md-6"><label class="form-label">Status</label><select class="form-select" name="status">@foreach(App\Models\Client::STATUS_SELECT as $key => $label)<option value="{{ $key }}" @selected($client->status===$key)>{{ $label }}</option>@endforeach</select></div>
                <div class="col-md-6"><label class="form-label">First Name</label><input class="form-control" name="first_name" value="{{ old('first_name', $client->first_name) }}"></div>
                <div class="col-md-6"><label class="form-label">Last Name</label><input class="form-control" name="last_name" value="{{ old('last_name', $client->last_name) }}"></div>
                <div class="col-12"><label class="form-label">Company Name</label><input class="form-control" name="company_name" value="{{ old('company_name', $client->company_name) }}"></div>
                <div class="col-md-6"><label class="form-label">Phone</label><input class="form-control" name="phone" value="{{ old('phone', $client->phone) }}"></div>
                <div class="col-md-6"><label class="form-label">Email</label><input class="form-control" name="email" value="{{ old('email', $client->email) }}"></div>
                <div class="col-md-6"><label class="form-label">Zone</label><select class="form-select" name="zone_id" id="client_show_zone"> <option value="">Select zone</option>@foreach($zones as $zone)<option value="{{ $zone->id }}" @selected($client->zone_id === $zone->id)>{{ $zone->name }}</option>@endforeach</select></div>
                <div class="col-md-6"><label class="form-label">Area / District</label><select class="form-select" name="area_id" id="client_show_area" data-current-value="{{ $client->area_id }}"><option value="">Select area</option></select></div>
                <input type="hidden" name="district" id="client_show_district" value="{{ $client->district }}">
                <div class="col-12"><label class="form-label">Address</label><textarea class="form-control" name="address">{{ old('address', $client->address) }}</textarea></div>
                <div class="col-12"><label class="form-label">Notes</label><textarea class="form-control" name="notes">{{ old('notes', $client->notes) }}</textarea></div>
                <div class="col-12"><button class="btn btn-primary">Save client</button></div>
            </form>
        </div>
    </div>
    <div class="col-lg-7 d-grid gap-4">
        <div class="card p-4">
            <h5 class="mb-3">Client Snapshot</h5>
            <dl class="row mb-0">
                <dt class="col-sm-4">Broker</dt><dd class="col-sm-8">{{ $client->broker?->display_name ?? 'Direct client' }}</dd>
                <dt class="col-sm-4">Zone</dt><dd class="col-sm-8">{{ $client->zone?->name ?? 'Not assigned' }}</dd>
                <dt class="col-sm-4">Area</dt><dd class="col-sm-8">{{ $client->area?->name ?? $client->district ?? 'Not assigned' }}</dd>
                <dt class="col-sm-4">City</dt><dd class="col-sm-8">{{ $client->city ?: 'Not provided' }}</dd>
            </dl>
        </div>
        <div class="card p-4">
            <h5 class="mb-3">Claims</h5>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Claim</th><th>Provider</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse($client->claims as $claim)
                        <tr>
                            <td><a href="{{ route('broker.claims.show', $claim) }}">{{ $claim->claim_number }}</a></td>
                            <td>{{ $claim->serviceProvider->name ?? '' }}</td>
                            <td><x-ui.status-badge :status="$claim->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted">No claims yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
@parent
<script>
const clientShowZones = @json($zones->map(fn ($zone) => ['id' => $zone->id, 'areas' => $zone->areas->map(fn ($area) => ['id' => $area->id, 'name' => $area->name])->values()])->values());
const clientShowZone = document.getElementById('client_show_zone');
const clientShowArea = document.getElementById('client_show_area');
const clientShowDistrict = document.getElementById('client_show_district');
function hydrateClientShowAreas() {
    const zone = clientShowZones.find(item => String(item.id) === String(clientShowZone.value));
    const selected = String(clientShowArea.dataset.currentValue || '');
    clientShowArea.innerHTML = '<option value="">Select area</option>';
    if (!zone) return;
    zone.areas.forEach(area => {
        const option = document.createElement('option');
        option.value = area.id;
        option.textContent = area.name;
        if (String(area.id) === selected) {
            option.selected = true;
            clientShowDistrict.value = area.name;
        }
        clientShowArea.appendChild(option);
    });
}
clientShowZone.addEventListener('change', () => { clientShowArea.dataset.currentValue = ''; hydrateClientShowAreas(); });
clientShowArea.addEventListener('change', () => { clientShowDistrict.value = clientShowArea.options[clientShowArea.selectedIndex]?.text || ''; });
hydrateClientShowAreas();
</script>
@endsection
