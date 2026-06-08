<?php

namespace App\Http\Requests\Loan;

use Illuminate\Foundation\Http\FormRequest;

class IssueLoanRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'book_id' => ['required', 'string', 'exists:books,id'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ];
    }
}
