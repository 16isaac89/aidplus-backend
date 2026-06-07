<?php

namespace App\Http\Requests\Api\Claims;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClaimRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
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
