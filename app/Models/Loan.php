<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    public const LOAN_DAYS = 14;
    public const MAX_ACTIVE_PER_USER = 3;

    protected $fillable = ['user_id', 'book_id', 'borrowed_at', 'due_at', 'returned_at'];

    protected function casts(): array
    {
        return [
            'borrowed_at' => 'datetime',
            'due_at' => 'datetime',
            'returned_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    /** Loans that have not been returned yet. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('returned_at');
    }

    /** Active loans whose due date has passed. */
    public function scopeOverdue(Builder $query): Builder
    {
        return $query->whereNull('returned_at')->where('due_at', '<', now());
    }

    public function isActive(): bool
    {
        return $this->returned_at === null;
    }

    public function isOverdue(): bool
    {
        return $this->isActive() && $this->due_at->isPast();
    }

    /** Whole calendar days until the due date (0 if due today or overdue). */
    public function daysLeft(): int
    {
        return max(0, (int) now()->startOfDay()->diffInDays($this->due_at->copy()->startOfDay(), false));
    }

    /** Whole calendar days past the due date (0 if not overdue). */
    public function daysOverdue(): int
    {
        return max(0, (int) $this->due_at->copy()->startOfDay()->diffInDays(now()->startOfDay(), false));
    }
}
