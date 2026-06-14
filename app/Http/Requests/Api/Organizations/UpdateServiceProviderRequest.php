<?php

namespace App\Http\Requests\Api\Organizations;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceProviderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $serviceProvider = $this->route('serviceProvider') ?? $this->user()?->serviceProvider;
        $isPrivate = $this->input('ownership_type') === 'private';
        $requiresLicense = $isPrivate && ! $serviceProvider?->practicing_license_path;

        return [
            'name' => ['required', 'string', 'max:255'],
            'provider_type' => ['required', Rule::in(array_keys(\App\Models\ServiceProvider::PROVIDER_TYPE_SELECT))],
            'ownership_type' => ['required', Rule::in(array_keys(\App\Models\ServiceProvider::OWNERSHIP_TYPE_SELECT))],
            'registration_number' => ['nullable', 'string', 'max:255', Rule::unique('service_providers', 'registration_number')->ignore($serviceProvider?->id)],
            'license_issuing_authority' => [$isPrivate ? 'required' : 'nullable', 'string', 'max:255'],
            'practicing_license' => [$requiresLicense ? 'required' : 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'owner_qualifications' => [$isPrivate ? 'required' : 'nullable', 'array', 'min:1'],
            'owner_qualifications.*.name' => [$isPrivate ? 'required' : 'nullable', 'string', 'max:255'],
            'owner_qualifications.*.qualification_level' => [$isPrivate ? 'required' : 'nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'district' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(array_keys(\App\Models\ServiceProvider::STATUS_SELECT))],
            'notes' => ['nullable', 'string'],
        ];
    }
}
