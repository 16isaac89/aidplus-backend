@extends('layouts.admin')
@section('content')
<x-ui.page-header title="Client Profile" subtitle="Manage your profile, assigned zone, and linked broker relationship." />
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card p-4">
            <form method="POST" action="{{ route('client.profile.update') }}" class="row g-3">
                @csrf
                @method('PUT')
                <div class="col-md-6"><label class="form-label">First Name</label><input class="form-control" name="first_name" value="{{ old('first_name', $client->first_name) }}"></div>
                <div class="col-md-6"><label class="form-label">Last Name</label><input class="form-control" name="last_name" value="{{ old('last_name', $client->last_name) }}"></div>
                <div class="col-12"><label class="form-label">Company Name</label><input class="form-control" name="company_name" value="{{ old('company_name', $client->company_name) }}"></div>
                <div class="col-md-6"><label class="form-label">Email</label><input class="form-control" name="email" value="{{ old('email', $client->email) }}"></div>
                <div class="col-md-6"><label class="form-label">Phone</label><input class="form-control" name="phone" value="{{ old('phone', $client->phone) }}"></div>
                <div class="col-md-4"><label class="form-label">Client Type</label><select class="form-select" name="client_type"><option value="individual" @selected($client->client_type==='individual')>Individual</option><option value="company" @selected($client->client_type==='company')>Company</option></select></div>
                <div class="col-md-4"><label class="form-label">Status</label><select class="form-select" name="status">@foreach(App\Models\Client::STATUS_SELECT as $key => $label)<option value="{{ $key }}" @selected($client->status===$key)>{{ $label }}</option>@endforeach</select></div>
                <div class="col-md-4"><label class="form-label">City</label><input class="form-control" name="city" value="{{ old('city', $client->city) }}"></div>
                <div class="col-md-6"><label class="form-label">Zone</label><select class="form-select" name="zone_id" id="client_profile_zone"><option value="">Select zone</option>@foreach($zones as $zone)<option value="{{ $zone->id }}" @selected($client->zone_id === $zone->id)>{{ $zone->name }}</option>@endforeach</select></div>
                <div class="col-md-6"><label class="form-label">Area / District</label><select class="form-select" name="area_id" id="client_profile_area" data-current-value="{{ $client->area_id }}"><option value="">Select area</option></select></div>
                <input type="hidden" name="district" id="client_profile_district" value="{{ $client->district }}">
                <div class="col-12"><label class="form-label">Address</label><textarea class="form-control" name="address">{{ old('address', $client->address) }}</textarea></div>
                <div class="col-12"><button class="btn btn-primary">Save profile</button></div>
            </form>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card p-4 h-100">
            <h5 class="mb-3">Linked Broker</h5>
            @if($client->broker)
                <div class="fw-semibold">{{ $client->broker->display_name }}</div>
                <div class="text-muted small mb-2">{{ ucfirst($client->broker->broker_type) }}</div>
                <div class="small">Phone: {{ $client->broker->phone ?: 'Not provided' }}</div>
                <div class="small">Email: {{ $client->broker->email ?: 'Not provided' }}</div>
                <div class="small mb-3">Address: {{ $client->broker->address ?: 'Not provided' }}</div>
                <a class="btn btn-outline-secondary btn-sm" href="{{ route('client.broker.show') }}">View broker details</a>
            @else
                <p class="text-muted mb-0">No broker is linked to your profile.</p>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
@parent
<script>
const clientProfileZones = @json($zones->map(fn ($zone) => ['id' => $zone->id, 'areas' => $zone->areas->map(fn ($area) => ['id' => $area->id, 'name' => $area->name])->values()])->values());
const clientProfileZone = document.getElementById('client_profile_zone');
const clientProfileArea = document.getElementById('client_profile_area');
const clientProfileDistrict = document.getElementById('client_profile_district');
function hydrateClientProfileAreas() {
    const zone = clientProfileZones.find(item => String(item.id) === String(clientProfileZone.value));
    const selected = String(clientProfileArea.dataset.currentValue || '');
    clientProfileArea.innerHTML = '<option value="">Select area</option>';
    if (!zone) return;
    zone.areas.forEach(area => {
        const option = document.createElement('option');
        option.value = area.id;
        option.textContent = area.name;
        if (String(area.id) === selected) {
            option.selected = true;
            clientProfileDistrict.value = area.name;
        }
        clientProfileArea.appendChild(option);
    });
}
clientProfileZone.addEventListener('change', () => { clientProfileArea.dataset.currentValue = ''; hydrateClientProfileAreas(); });
clientProfileArea.addEventListener('change', () => { clientProfileDistrict.value = clientProfileArea.options[clientProfileArea.selectedIndex]?.text || ''; });
hydrateClientProfileAreas();
</script>
@endsection
