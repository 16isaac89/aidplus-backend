<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceProviderRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name'                 => 'required|string|max:255',
            'provider_type'        => 'required|string|in:clinic,hospital,pharmacy,other',
            'ownership_type'       => 'required|string|in:private,government',
            'registration_number'  => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('service_providers', 'registration_number')->ignore($this->route('serviceProvider')?->id),
            ],
            'phone'                => 'nullable|string|max:255',
            'email'                => 'nullable|email|max:255',
            'address'              => 'nullable|string',
            'district'             => 'nullable|string|max:255',
            'city'                 => 'nullable|string|max:255',
            'status'               => 'required|string|in:active,inactive,suspended',
            'notes'                => 'nullable|string',
        ];
    }
}
