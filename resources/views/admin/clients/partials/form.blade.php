@php
    $selectedZoneId = old('zone_id', $client->zone_id ?? null);
    $selectedAreaId = old('area_id', $client->area_id ?? null);
    $zonesPayload = $zones->map(fn ($zone) => [
        'id' => $zone->id,
        'name' => $zone->name,
        'areas' => $zone->areas->map(fn ($area) => ['id' => $area->id, 'name' => $area->name])->values(),
    ])->values();
@endphp

<div class="row g-4">
    <div class="col-12">
        <div class="card aidplus-surface p-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label required">Client Type</label>
                    <select class="form-select @error('client_type') is-invalid @enderror" name="client_type" id="client_type" required>
                        <option value="">Select type</option>
                        @foreach(App\Models\Client::CLIENT_TYPE_SELECT as $key => $label)
                            <option value="{{ $key }}" @selected(old('client_type', $client->client_type ?? '') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('client_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label required">Status</label>
                    <select class="form-select @error('status') is-invalid @enderror" name="status" required>
                        @foreach(App\Models\Client::STATUS_SELECT as $key => $label)
                            <option value="{{ $key }}" @selected(old('status', $client->status ?? 'active') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Broker</label>
                    <select class="form-select @error('broker_id') is-invalid @enderror" name="broker_id">
                        <option value="">Direct / none</option>
                        @foreach($brokers as $broker)
                            <option value="{{ $broker->id }}" @selected((string) old('broker_id', $client->broker_id ?? '') === (string) $broker->id)>{{ $broker->name }}</option>
                        @endforeach
                    </select>
                    @error('broker_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6" id="individual-fields">
        <div class="card aidplus-surface p-4 h-100">
            <h5 class="mb-3">Individual Details</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">First Name</label>
                    <input class="form-control @error('first_name') is-invalid @enderror" name="first_name" value="{{ old('first_name', $client->first_name ?? '') }}">
                    @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Last Name</label>
                    <input class="form-control @error('last_name') is-invalid @enderror" name="last_name" value="{{ old('last_name', $client->last_name ?? '') }}">
                    @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Gender</label>
                    <select class="form-select @error('gender') is-invalid @enderror" name="gender">
                        <option value="">Select gender</option>
                        @foreach(App\Models\Client::GENDER_SELECT as $key => $label)
                            <option value="{{ $key }}" @selected(old('gender', $client->gender ?? '') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" name="date_of_birth" value="{{ old('date_of_birth', isset($client) && $client->date_of_birth ? $client->date_of_birth->format('Y-m-d') : '') }}">
                    @error('date_of_birth')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">National ID / Passport</label>
                    <input class="form-control @error('national_id') is-invalid @enderror" name="national_id" value="{{ old('national_id', $client->national_id ?? '') }}">
                    @error('national_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6" id="company-fields">
        <div class="card aidplus-surface p-4 h-100">
            <h5 class="mb-3">Company Details</h5>
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Company Name</label>
                    <input class="form-control @error('company_name') is-invalid @enderror" name="company_name" value="{{ old('company_name', $client->company_name ?? '') }}">
                    @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Registration Number</label>
                    <input class="form-control @error('registration_number') is-invalid @enderror" name="registration_number" value="{{ old('registration_number', $client->registration_number ?? '') }}">
                    @error('registration_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Contact Person</label>
                    <input class="form-control @error('contact_person_name') is-invalid @enderror" name="contact_person_name" value="{{ old('contact_person_name', $client->contact_person_name ?? '') }}">
                    @error('contact_person_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Contact Phone</label>
                    <input class="form-control @error('contact_person_phone') is-invalid @enderror" name="contact_person_phone" value="{{ old('contact_person_phone', $client->contact_person_phone ?? '') }}">
                    @error('contact_person_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Contact Email</label>
                    <input type="email" class="form-control @error('contact_person_email') is-invalid @enderror" name="contact_person_email" value="{{ old('contact_person_email', $client->contact_person_email ?? '') }}">
                    @error('contact_person_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card aidplus-surface p-4">
            <h5 class="mb-3">Contact and Geography</h5>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Phone</label>
                    <input class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone', $client->phone ?? '') }}">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', $client->email ?? '') }}">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">City</label>
                    <input class="form-control @error('city') is-invalid @enderror" name="city" value="{{ old('city', $client->city ?? '') }}">
                    @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Zone</label>
                    <select class="form-select @error('zone_id') is-invalid @enderror" name="zone_id" id="zone_id">
                        <option value="">Select zone</option>
                        @foreach($zones as $zone)
                            <option value="{{ $zone->id }}" @selected((string) $selectedZoneId === (string) $zone->id)>{{ $zone->name }}</option>
                        @endforeach
                    </select>
                    @error('zone_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Area / District</label>
                    <select class="form-select @error('area_id') is-invalid @enderror" name="area_id" id="area_id">
                        <option value="">Select area</option>
                    </select>
                    @error('area_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <input type="hidden" name="district" id="district" value="{{ old('district', $client->district ?? '') }}">
                <div class="col-12">
                    <label class="form-label">Address</label>
                    <textarea class="form-control @error('address') is-invalid @enderror" name="address" rows="3">{{ old('address', $client->address ?? '') }}</textarea>
                    @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" name="notes" rows="3">{{ old('notes', $client->notes ?? '') }}</textarea>
                    @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
@parent
<script>
    const clientTypeField = document.getElementById('client_type');
    const individualFields = document.getElementById('individual-fields');
    const companyFields = document.getElementById('company-fields');
    const zoneField = document.getElementById('zone_id');
    const areaField = document.getElementById('area_id');
    const districtField = document.getElementById('district');
    const zoneOptions = @json($zonesPayload);
    const selectedAreaId = '{{ $selectedAreaId }}';

    function toggleClientTypeFields() {
        const isCompany = clientTypeField.value === 'company';
        companyFields.style.display = isCompany ? '' : 'none';
        individualFields.style.display = isCompany ? 'none' : '';
    }

    function hydrateAreas() {
        const zone = zoneOptions.find(item => String(item.id) === String(zoneField.value));
        areaField.innerHTML = '<option value="">Select area</option>';

        if (!zone) {
            areaField.disabled = true;
            districtField.value = '';
            return;
        }

        zone.areas.forEach(area => {
            const option = document.createElement('option');
            option.value = area.id;
            option.textContent = area.name;
            if (String(area.id) === String(selectedAreaId) || String(area.id) === String(areaField.dataset.currentValue || '')) {
                option.selected = true;
                districtField.value = area.name;
            }
            areaField.appendChild(option);
        });

        areaField.disabled = false;
        if (!areaField.value) {
            districtField.value = '';
        }
    }

    clientTypeField.addEventListener('change', toggleClientTypeFields);
    zoneField.addEventListener('change', () => {
        areaField.dataset.currentValue = '';
        hydrateAreas();
    });
    areaField.addEventListener('change', () => {
        districtField.value = areaField.options[areaField.selectedIndex]?.text || '';
    });

    areaField.dataset.currentValue = '{{ $selectedAreaId }}';
    toggleClientTypeFields();
    hydrateAreas();
</script>
@endsection
