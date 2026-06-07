<?php

namespace App\Http\Requests\Api\Claims;

use Illuminate\Foundation\Http\FormRequest;

class RejectClaimRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'rejection_reason' => ['required', 'string'],
            'review_notes' => ['nullable', 'string'],
        ];
    }
}
