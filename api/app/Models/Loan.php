<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Loan extends Model
{
    protected $fillable = [
        'book_id', 'user_id', 'issued_at', 'due_at',
        'returned_at', 'return_status', 'fine', 'fine_paid', 'fine_paid_at', 'renewal_count',
    ];

    protected function casts(): array
    {
        return [
            'issued_at'     => 'datetime',
            'due_at'        => 'datetime',
            'returned_at'   => 'datetime',
            'fine_paid_at'  => 'datetime',
            'return_status' => 'integer',
            'fine'          => 'decimal:2',
            'fine_paid'     => 'boolean',
            'renewal_count' => 'integer',
        ];
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class, 'book_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isOverdue(): bool
    {
        return $this->return_status === 0 && $this->due_at->isPast();
    }

    public function daysOverdue(): int
    {
        if (!$this->isOverdue()) {
            return 0;
        }
        return (int) $this->due_at->diffInDays(now());
    }

    public function scopeActive($query)
    {
        return $query->where('return_status', 0);
    }

    public function scopeOverdue($query)
    {
        return $query->where('return_status', 0)->where('due_at', '<', now());
    }

    public function scopeWithFine($query)
    {
        return $query->where('fine', '>', 0);
    }
}
