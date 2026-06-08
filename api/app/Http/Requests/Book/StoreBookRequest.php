<?php

namespace App\Http\Requests\Book;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'id'            => ['required', 'string', 'max:20', 'unique:books,id'],
            'title'         => ['required', 'string', 'max:1000'],
            'author_id'     => ['nullable', 'integer', 'exists:authors,id'],
            'publisher_id'  => ['nullable', 'integer', 'exists:publishers,id'],
            'book_type_id'  => ['nullable', 'integer', 'exists:book_types,id'],
            'category_id'   => ['nullable', 'integer', 'exists:categories,id'],
            'edition'       => ['nullable', 'string', 'max:10'],
            'pages'         => ['nullable', 'integer', 'min:1'],
            'price'         => ['nullable', 'numeric', 'min:0'],
            'source'        => ['nullable', 'string', 'max:500'],
            'copies_total'  => ['nullable', 'integer', 'min:1', 'max:9999'],
        ];
    }
}
