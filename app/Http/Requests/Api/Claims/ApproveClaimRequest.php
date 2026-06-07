<?php

namespace App\Http\Requests\Api\Claims;

use Illuminate\Foundation\Http\FormRequest;

class ApproveClaimRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'amount_approved' => ['required', 'numeric', 'min:0'],
            'review_notes' => ['nullable', 'string'],
        ];
    }
}
