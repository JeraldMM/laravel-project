<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Record extends Model
{
    use HasFactory;

    protected $primaryKey = 'lendingRecord_ID';
    public $timestamps = true;
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'request_ID',
        'borrow_date',
        'due_date',
        'return_date',
        'condition_on_return',
    ];

    /**
     * Get the route key for implicit binding.
     */
    public function getRouteKeyName()
    {
        return 'lendingRecord_ID';
    }

    /**
     * Get the lending request for this record.
     */
    public function lendingRequest()
    {
        return $this->belongsTo(LendingRequest::class, 'request_ID', 'request_ID');
    }

    /**
     * Get the penalties for this record.
     */
    public function penalties()
    {
        return $this->hasMany(Penalty::class, 'lendingRecord_ID', 'lendingRecord_ID');
    }

    /**
     * Check if equipment is overdue.
     */
    public function isOverdue(): bool
    {
        return $this->return_date === null && now()->toDateString() > $this->due_date;
    }

    /**
     * Check if equipment has been returned.
     */
    public function isReturned(): bool
    {
        return $this->return_date !== null;
    }

    /**
     * Record the return of equipment.
     */
    public function recordReturn(string $conditionOnReturn): bool
    {
        return $this->update([
            'return_date' => now()->toDateString(),
            'condition_on_return' => $conditionOnReturn,
        ]);
    }

    /**
     * Calculate days overdue.
     */
    public function daysOverdue(): int
    {
        if ($this->isReturned() || !$this->isOverdue()) {
            return 0;
        }
        return now()->diffInDays($this->due_date);
    }
}
