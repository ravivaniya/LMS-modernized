<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $userId = $this->route('user')?->id ?? $this->route('user');

        return [
            'member_id'  => ['nullable', 'string', 'max:20', "unique:users,member_id,{$userId}"],
            'name'       => ['sometimes', 'required', 'string', 'max:200'],
            'email'      => ['nullable', 'email', 'max:200', "unique:users,email,{$userId}"],
            'mobile'     => ['nullable', 'string', 'max:20'],
            'address'    => ['nullable', 'string', 'max:300'],
            'department' => ['nullable', 'string', 'max:100'],
            'role'       => ['sometimes', 'in:admin,librarian,member'],
        ];
    }
}
