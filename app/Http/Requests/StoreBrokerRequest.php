<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBrokerRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'broker_type'         => 'required|string|in:individual,company',
            'name'                => 'required|string|max:255',
            'company_name'        => 'nullable|string|max:255',
            'registration_number' => 'nullable|string|max:255|unique:brokers,registration_number',
            'national_id'         => 'nullable|string|max:255',
            'phone'               => 'nullable|string|max:255',
            'email'               => 'nullable|email|max:255',
            'address'             => 'nullable|string',
            'district'            => 'nullable|string|max:255',
            'city'                => 'nullable|string|max:255',
            'status'              => 'required|string|in:active,inactive,suspended',
            'notes'               => 'nullable|string',
        ];
    }
}
