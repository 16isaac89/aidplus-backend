@extends('layouts.admin')
@section('content')
<x-ui.page-header title="Broker Clients" subtitle="Create and manage clients assigned to your brokerage, including zone and district allocation." />
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card p-4">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Client</th><th>Zone</th><th>Claims</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse($clients as $client)
                        <tr>
                            <td>
                                <a href="{{ route('broker.clients.show', $client) }}">{{ $client->display_name }}</a>
                                <div class="text-muted small">{{ ucfirst($client->client_type) }}</div>
                            </td>
                            <td>{{ $client->zone?->name ?? 'Not assigned' }}</td>
                            <td>{{ $client->claims_count }}</td>
                            <td><x-ui.status-badge :status="$client->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">No clients yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $clients->links() }}</div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card p-4">
            <h5 class="mb-3">Add Client</h5>
            <form method="POST" action="{{ route('broker.clients.store') }}" class="row g-3">
                @csrf
                <div class="col-md-6"><label class="form-label">Client Type</label><select class="form-select" name="client_type" id="broker_client_type"><option value="individual">Individual</option><option value="company">Company</option></select></div>
                <div class="col-md-6"><label class="form-label">Status</label><select class="form-select" name="status"><option value="active">Active</option><option value="inactive">Inactive</option><option value="suspended">Suspended</option></select></div>
                <div class="col-md-6 individual-only"><label class="form-label">First Name</label><input class="form-control" name="first_name"></div>
                <div class="col-md-6 individual-only"><label class="form-label">Last Name</label><input class="form-control" name="last_name"></div>
                <div class="col-12 company-only d-none"><label class="form-label">Company Name</label><input class="form-control" name="company_name"></div>
                <div class="col-md-6"><label class="form-label">Phone</label><input class="form-control" name="phone"></div>
                <div class="col-md-6"><label class="form-label">Email</label><input type="email" class="form-control" name="email"></div>
                <div class="col-md-6"><label class="form-label">Zone</label><select class="form-select" name="zone_id" id="broker_zone_id"><option value="">Select zone</option>@foreach($zones as $zone)<option value="{{ $zone->id }}">{{ $zone->name }}</option>@endforeach</select></div>
                <div class="col-md-6"><label class="form-label">Area / District</label><select class="form-select" name="area_id" id="broker_area_id"><option value="">Select area</option></select></div>
                <input type="hidden" name="district" id="broker_district">
                <div class="col-12"><label class="form-label">Address</label><textarea class="form-control" name="address" rows="2"></textarea></div>
                <div class="col-12"><label class="form-label">Notes</label><textarea class="form-control" name="notes" rows="2"></textarea></div>
                <div class="col-12"><button class="btn btn-primary w-100">Create Client</button></div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
@parent
<script>
    const brokerTypeField = document.getElementById('broker_client_type');
    const individualOnly = document.querySelectorAll('.individual-only');
    const companyOnly = document.querySelectorAll('.company-only');
    const brokerZoneField = document.getElementById('broker_zone_id');
    const brokerAreaField = document.getElementById('broker_area_id');
    const brokerDistrictField = document.getElementById('broker_district');
    const brokerZones = @json($zones->map(fn ($zone) => ['id' => $zone->id, 'areas' => $zone->areas->map(fn ($area) => ['id' => $area->id, 'name' => $area->name])->values()])->values());

    function toggleBrokerClientType() {
        const isCompany = brokerTypeField.value === 'company';
        individualOnly.forEach(el => el.classList.toggle('d-none', isCompany));
        companyOnly.forEach(el => el.classList.toggle('d-none', !isCompany));
    }

    function hydrateBrokerAreas() {
        const zone = brokerZones.find(item => String(item.id) === String(brokerZoneField.value));
        brokerAreaField.innerHTML = '<option value="">Select area</option>';
        if (!zone) return;
        zone.areas.forEach(area => {
            const option = document.createElement('option');
            option.value = area.id;
            option.textContent = area.name;
            brokerAreaField.appendChild(option);
        });
    }

    brokerTypeField.addEventListener('change', toggleBrokerClientType);
    brokerZoneField.addEventListener('change', hydrateBrokerAreas);
    brokerAreaField.addEventListener('change', () => { brokerDistrictField.value = brokerAreaField.options[brokerAreaField.selectedIndex]?.text || ''; });
    toggleBrokerClientType();
</script>
@endsection
