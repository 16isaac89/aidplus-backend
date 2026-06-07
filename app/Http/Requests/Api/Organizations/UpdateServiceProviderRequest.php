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
        $serviceProvider = $this->route('serviceProvider');

        return [
            'name' => ['required', 'string', 'max:255'],
            'provider_type' => ['required', Rule::in(array_keys(\App\Models\ServiceProvider::PROVIDER_TYPE_SELECT))],
            'ownership_type' => ['required', Rule::in(array_keys(\App\Models\ServiceProvider::OWNERSHIP_TYPE_SELECT))],
            'registration_number' => ['nullable', 'string', 'max:255', Rule::unique('service_providers', 'registration_number')->ignore($serviceProvider?->id)],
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
