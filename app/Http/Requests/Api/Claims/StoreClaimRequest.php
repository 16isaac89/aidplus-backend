<?php

namespace App\Http\Requests\Api\Claims;

use Illuminate\Foundation\Http\FormRequest;

class StoreClaimRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'service_provider_id' => ['sometimes', 'exists:service_providers,id'],
            'client_id' => ['required', 'exists:clients,id'],
            'broker_id' => ['nullable', 'exists:brokers,id'],
            'service_date' => ['required', 'date'],
            'claim_date' => ['required', 'date'],
            'service_description' => ['required', 'string'],
            'diagnosis_notes' => ['nullable', 'string'],
            'amount_claimed' => ['required', 'numeric', 'min:0'],
        ];
    }
}
