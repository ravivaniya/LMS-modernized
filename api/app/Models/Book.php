<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'title', 'author_id', 'publisher_id',
        'book_type_id', 'category_id', 'edition', 'pages', 'price', 'source',
        'copies_total', 'copies_available',
    ];

    protected function casts(): array
    {
        return [
            'pages'            => 'integer',
            'price'            => 'decimal:2',
            'copies_total'     => 'integer',
            'copies_available' => 'integer',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class);
    }

    public function bookType(): BelongsTo
    {
        return $this->belongsTo(BookType::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class, 'book_id');
    }

    public function activeLoans(): HasMany
    {
        return $this->hasMany(Loan::class, 'book_id')->where('return_status', 0);
    }

    public function scopeSearch($query, string $term, string $field = 'all')
    {
        if ($field === 'all') {
            return $query->where(function ($q) use ($term) {
                $q->where('id', 'like', "%{$term}%")
                  ->orWhere('title', 'like', "%{$term}%")
                  ->orWhereHas('author', fn($a) => $a->where('name', 'like', "%{$term}%"))
                  ->orWhereHas('category', fn($c) => $c->where('name', 'like', "%{$term}%"));
            });
        }

        return match($field) {
            'title'     => $query->where('title', 'like', "%{$term}%"),
            'author'    => $query->whereHas('author', fn($q) => $q->where('name', 'like', "%{$term}%")),
            'publisher' => $query->whereHas('publisher', fn($q) => $q->where('name', 'like', "%{$term}%")),
            'category'  => $query->whereHas('category', fn($q) => $q->where('name', 'like', "%{$term}%")),
            default     => $query->where('id', 'like', "%{$term}%"),
        };
    }
}
