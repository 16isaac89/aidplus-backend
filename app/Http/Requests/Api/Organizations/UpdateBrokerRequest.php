<?php

namespace App\Http\Requests\Api\Organizations;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBrokerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $broker = $this->route('broker');

        return [
            'broker_type' => ['required', Rule::in(array_keys(\App\Models\Broker::BROKER_TYPE_SELECT))],
            'name' => ['required', 'string', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'registration_number' => ['nullable', 'string', 'max:255', Rule::unique('brokers', 'registration_number')->ignore($broker?->id)],
            'national_id' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'district' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(array_keys(\App\Models\Broker::STATUS_SELECT))],
            'notes' => ['nullable', 'string'],
        ];
    }
}
