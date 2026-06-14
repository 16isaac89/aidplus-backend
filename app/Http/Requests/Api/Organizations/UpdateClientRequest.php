<?php

namespace App\Http\Requests\Api\Organizations;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_type' => ['required', Rule::in(array_keys(\App\Models\Client::CLIENT_TYPE_SELECT))],
            'first_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'gender' => ['nullable', Rule::in(array_keys(\App\Models\Client::GENDER_SELECT))],
            'date_of_birth' => ['nullable', 'date'],
            'national_id' => ['nullable', 'string', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'registration_number' => ['nullable', 'string', 'max:255'],
            'contact_person_name' => ['nullable', 'string', 'max:255'],
            'contact_person_phone' => ['nullable', 'string', 'max:255'],
            'contact_person_email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'insurance_category_id' => ['nullable', 'exists:insurance_categories,id'],
            'zone_id' => ['nullable', 'exists:zones,id'],
            'area_id' => [
                'nullable',
                Rule::exists('areas', 'id')->where(fn ($query) => $query->when($this->filled('zone_id'), fn ($nestedQuery) => $nestedQuery->where('zone_id', $this->input('zone_id')))),
            ],
            'district' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'broker_id' => ['nullable', 'exists:brokers,id'],
            'status' => ['required', Rule::in(array_keys(\App\Models\Client::STATUS_SELECT))],
            'notes' => ['nullable', 'string'],
        ];
    }
}
