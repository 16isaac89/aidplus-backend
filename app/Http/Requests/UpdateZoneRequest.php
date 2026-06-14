<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateZoneRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $zone = $this->route('zone');

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('zones', 'name')->ignore($zone?->id)],
            'code' => ['nullable', 'string', 'max:255', Rule::unique('zones', 'code')->ignore($zone?->id)],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'notes' => ['nullable', 'string'],
        ];
    }
}
