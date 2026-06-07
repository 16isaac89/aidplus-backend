<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceProviderOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.good_id' => ['required', 'integer', 'exists:goods,id'],
            'items.*.quantity' => ['required', 'integer', 'min:0'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $hasPositiveQuantity = collect($this->input('items', []))
                ->contains(fn ($item) => (int) ($item['quantity'] ?? 0) > 0);

            if (! $hasPositiveQuantity) {
                $validator->errors()->add('items', 'Select at least one good with a quantity greater than zero.');
            }
        });
    }
}
