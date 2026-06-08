<?php

namespace App\Http\Requests\Reference;

use Illuminate\Foundation\Http\FormRequest;

class StoreReferenceRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $table = $this->route()->getAction('table') ?? 'authors';
        return [
            'name'   => ['required', 'string', 'max:200', "unique:{$table},name"],
            'email'  => ['nullable', 'email', 'max:200'],
            'mobile' => ['nullable', 'string', 'max:20'],
        ];
    }
}
