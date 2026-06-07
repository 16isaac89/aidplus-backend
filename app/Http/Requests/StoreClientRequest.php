<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClientRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $clientType = $this->input('client_type');

        return [
            'client_type'           => 'required|string|in:individual,company',
            'first_name'            => 'nullable|string|max:255|required_if:client_type,individual',
            'last_name'             => 'nullable|string|max:255|required_if:client_type,individual',
            'gender'                => 'nullable|string|in:male,female,other',
            'date_of_birth'         => 'nullable|date',
            'national_id'           => 'nullable|string|max:255',
            'company_name'          => 'nullable|string|max:255|required_if:client_type,company',
            'registration_number'   => 'nullable|string|max:255',
            'contact_person_name'   => 'nullable|string|max:255',
            'contact_person_phone'  => 'nullable|string|max:255',
            'contact_person_email'  => 'nullable|email|max:255',
            'phone'                 => 'nullable|string|max:255',
            'email'                 => 'nullable|email|max:255',
            'address'               => 'nullable|string',
            'district'              => 'nullable|string|max:255',
            'city'                  => 'nullable|string|max:255',
            'broker_id'             => 'nullable|exists:brokers,id',
            'status'                => 'required|string|in:active,inactive,suspended',
            'notes'                 => 'nullable|string',
        ];
    }
}
