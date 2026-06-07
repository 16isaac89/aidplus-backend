<?php

namespace App\Http\Requests\Api\Claims;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClaimAttachmentUploadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:10240'],
            'attachment_type' => ['required', Rule::in(array_keys(\App\Models\Claim::ATTACHMENT_TYPE_SELECT))],
        ];
    }
}
