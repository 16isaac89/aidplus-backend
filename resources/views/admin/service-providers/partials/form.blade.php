@php
    $ownerRows = old('owner_qualifications', $serviceProvider->owner_qualifications ?? [['name' => '', 'qualification_level' => '']]);
@endphp

<div class="row g-4">
    <div class="col-12">
        <div class="card aidplus-surface p-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label required">Provider Name</label>
                    <input class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $serviceProvider->name ?? '') }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label required">Provider Type</label>
                    <select class="form-select @error('provider_type') is-invalid @enderror" name="provider_type" required>
                        <option value="">Select type</option>
                        @foreach(App\Models\ServiceProvider::PROVIDER_TYPE_SELECT as $key => $label)
                            <option value="{{ $key }}" @selected(old('provider_type', $serviceProvider->provider_type ?? '') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('provider_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label required">Ownership</label>
                    <select class="form-select @error('ownership_type') is-invalid @enderror" name="ownership_type" id="ownership_type" required>
                        <option value="">Select ownership</option>
                        @foreach(App\Models\ServiceProvider::OWNERSHIP_TYPE_SELECT as $key => $label)
                            <option value="{{ $key }}" @selected(old('ownership_type', $serviceProvider->ownership_type ?? '') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('ownership_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Registration Number</label>
                    <input class="form-control @error('registration_number') is-invalid @enderror" name="registration_number" value="{{ old('registration_number', $serviceProvider->registration_number ?? '') }}">
                    @error('registration_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Phone</label>
                    <input class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone', $serviceProvider->phone ?? '') }}">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', $serviceProvider->email ?? '') }}">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">District</label>
                    <input class="form-control @error('district') is-invalid @enderror" name="district" value="{{ old('district', $serviceProvider->district ?? '') }}">
                    @error('district')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">City</label>
                    <input class="form-control @error('city') is-invalid @enderror" name="city" value="{{ old('city', $serviceProvider->city ?? '') }}">
                    @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Address</label>
                    <textarea class="form-control @error('address') is-invalid @enderror" name="address" rows="3">{{ old('address', $serviceProvider->address ?? '') }}</textarea>
                    @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label required">Status</label>
                    <select class="form-select @error('status') is-invalid @enderror" name="status" required>
                        @foreach(App\Models\ServiceProvider::STATUS_SELECT as $key => $label)
                            <option value="{{ $key }}" @selected(old('status', $serviceProvider->status ?? 'active') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" name="notes" rows="3">{{ old('notes', $serviceProvider->notes ?? '') }}</textarea>
                    @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>

    <div class="col-12" id="private-compliance-card">
        <div class="card aidplus-surface p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="mb-1">Private Practice Compliance</h5>
                    <p class="text-muted mb-0">Required when ownership type is private.</p>
                </div>
                @if(!empty($serviceProvider->practicing_license_original_name))
                    <a href="{{ auth()->user()->canAccessAdminPortal() ? route('admin.service-providers.license', $serviceProvider) : route('service-provider.profile.license') }}" class="btn btn-outline-secondary btn-sm">Download current license</a>
                @endif
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Practicing License</label>
                    <input type="file" class="form-control @error('practicing_license') is-invalid @enderror" name="practicing_license" accept=".pdf,.jpg,.jpeg,.png">
                    @error('practicing_license')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @if(!empty($serviceProvider->practicing_license_original_name))
                        <div class="form-text">Current file: {{ $serviceProvider->practicing_license_original_name }}</div>
                    @endif
                </div>
                <div class="col-md-6">
                    <label class="form-label">Issuing Authority</label>
                    <input class="form-control @error('license_issuing_authority') is-invalid @enderror" name="license_issuing_authority" value="{{ old('license_issuing_authority', $serviceProvider->license_issuing_authority ?? '') }}">
                    @error('license_issuing_authority')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <hr>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="mb-1">Owner Qualifications</h6>
                    <p class="text-muted mb-0">Capture each owner name and qualification level.</p>
                </div>
                <button class="btn btn-outline-primary btn-sm" type="button" id="add-owner-row">Add Owner</button>
            </div>
            <div id="owner-rows" class="d-grid gap-3">
                @foreach($ownerRows as $index => $owner)
                    <div class="row g-3 align-items-end owner-row">
                        <div class="col-md-6">
                            <label class="form-label">Owner Name</label>
                            <input class="form-control @error('owner_qualifications.'.$index.'.name') is-invalid @enderror" name="owner_qualifications[{{ $index }}][name]" value="{{ data_get($owner, 'name', '') }}">
                            @error('owner_qualifications.'.$index.'.name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Qualification Level</label>
                            <input class="form-control @error('owner_qualifications.'.$index.'.qualification_level') is-invalid @enderror" name="owner_qualifications[{{ $index }}][qualification_level]" value="{{ data_get($owner, 'qualification_level', '') }}">
                            @error('owner_qualifications.'.$index.'.qualification_level')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-1 d-grid">
                            <button type="button" class="btn btn-outline-danger remove-owner-row">Remove</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@section('scripts')
@parent
<script>
    const ownershipTypeField = document.getElementById('ownership_type');
    const complianceCard = document.getElementById('private-compliance-card');
    const ownerRows = document.getElementById('owner-rows');
    const addOwnerButton = document.getElementById('add-owner-row');
    let ownerIndex = {{ count($ownerRows) }};

    function toggleComplianceCard() {
        complianceCard.style.display = ownershipTypeField.value === 'private' ? '' : 'none';
    }

    function bindRemoveButtons() {
        ownerRows.querySelectorAll('.remove-owner-row').forEach(button => {
            button.onclick = () => {
                if (ownerRows.querySelectorAll('.owner-row').length === 1) {
                    ownerRows.querySelector('.owner-row').querySelectorAll('input').forEach(input => input.value = '');
                    return;
                }
                button.closest('.owner-row').remove();
            };
        });
    }

    addOwnerButton.addEventListener('click', () => {
        const row = document.createElement('div');
        row.className = 'row g-3 align-items-end owner-row';
        row.innerHTML = `
            <div class="col-md-6">
                <label class="form-label">Owner Name</label>
                <input class="form-control" name="owner_qualifications[${ownerIndex}][name]">
            </div>
            <div class="col-md-5">
                <label class="form-label">Qualification Level</label>
                <input class="form-control" name="owner_qualifications[${ownerIndex}][qualification_level]">
            </div>
            <div class="col-md-1 d-grid">
                <button type="button" class="btn btn-outline-danger remove-owner-row">Remove</button>
            </div>`;
        ownerRows.appendChild(row);
        ownerIndex += 1;
        bindRemoveButtons();
    });

    ownershipTypeField.addEventListener('change', toggleComplianceCard);
    toggleComplianceCard();
    bindRemoveButtons();
</script>
@endsection
