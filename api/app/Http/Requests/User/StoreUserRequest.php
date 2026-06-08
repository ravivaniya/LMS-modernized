<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'member_id'  => ['nullable', 'string', 'max:20', 'unique:users,member_id'],
            'name'       => ['required', 'string', 'max:200'],
            'email'      => ['nullable', 'email', 'max:200', 'unique:users,email'],
            'mobile'     => ['nullable', 'string', 'max:20'],
            'address'    => ['nullable', 'string', 'max:300'],
            'department' => ['nullable', 'string', 'max:100'],
            'role'       => ['required', 'in:admin,librarian,member'],
            'password'   => ['required', Password::min(8)],
        ];
    }
}
