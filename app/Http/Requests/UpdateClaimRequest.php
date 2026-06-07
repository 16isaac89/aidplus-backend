<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClaimRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'service_provider_id'  => 'required|exists:service_providers,id',
            'client_id'            => 'required|exists:clients,id',
            'broker_id'            => 'nullable|exists:brokers,id',
            'service_date'         => 'required|date',
            'claim_date'           => 'required|date',
            'service_description'  => 'required|string',
            'diagnosis'            => 'nullable|string',
            'amount_claimed'       => 'required|numeric|min:0',
            'status'               => 'nullable|string|in:draft,submitted,under_review,approved,partially_approved,rejected,paid',
        ];
    }
}
