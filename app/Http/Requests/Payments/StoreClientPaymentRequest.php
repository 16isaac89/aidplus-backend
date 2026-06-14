<?php

namespace App\Http\Requests\Payments;

use App\Models\ClientPaymentTransaction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreClientPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'insurance_category_uuid' => ['required', 'exists:insurance_categories,uuid'],
            'payment_method' => ['required', Rule::in(array_keys(ClientPaymentTransaction::PAYMENT_METHOD_SELECT))],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'currency' => ['nullable', 'string', 'size:3'],
            'phone_number' => ['required', 'string', 'max:30'],
            'transaction_reference' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
