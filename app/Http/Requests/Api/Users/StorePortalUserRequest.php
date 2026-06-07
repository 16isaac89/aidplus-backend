<?php

namespace App\Http\Requests\Api\Users;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePortalUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'second_name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'username' => ['nullable', 'string', 'max:255', 'unique:users,username'],
            'phonenumber' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
            'status' => ['nullable', Rule::in(array_keys(\App\Models\User::STATUS_SELECT))],
            'user_type' => ['nullable', Rule::in(array_keys(\App\Models\User::USER_TYPE_SELECT))],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['integer', 'exists:roles,id'],
        ];
    }
}
