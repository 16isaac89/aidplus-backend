<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WalletAdjustmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(['manual_credit', 'manual_debit'])],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'description' => ['required', 'string'],
        ];
    }
}
