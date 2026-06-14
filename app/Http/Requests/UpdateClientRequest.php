<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClientRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'client_type' => 'required|string|in:individual,company',
            'first_name' => 'nullable|string|max:255|required_if:client_type,individual',
            'last_name' => 'nullable|string|max:255|required_if:client_type,individual',
            'gender' => 'nullable|string|in:male,female,other',
            'date_of_birth' => 'nullable|date',
            'national_id' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255|required_if:client_type,company',
            'registration_number' => 'nullable|string|max:255',
            'contact_person_name' => 'nullable|string|max:255',
            'contact_person_phone' => 'nullable|string|max:255',
            'contact_person_email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'insurance_category_id' => 'nullable|exists:insurance_categories,id',
            'zone_id' => 'nullable|exists:zones,id',
            'area_id' => [
                'nullable',
                Rule::exists('areas', 'id')->where(fn ($query) => $query->when($this->filled('zone_id'), fn ($nestedQuery) => $nestedQuery->where('zone_id', $this->input('zone_id')))),
            ],
            'district' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'broker_id' => 'nullable|exists:brokers,id',
            'status' => 'required|string|in:active,inactive,suspended',
            'notes' => 'nullable|string',
        ];
    }
}
