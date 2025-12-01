<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LendingRequest extends Model
{
    use HasFactory;

    protected $primaryKey = 'request_ID';
    public $timestamps = true;
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'borrower_ID',
        'equipment_ID',
        'approver_ID',
        'request_date',
        'purpose',
        'return_date',
        'status',
    ];

    /**
     * Get the route key for implicit binding.
     */
    public function getRouteKeyName()
    {
        return 'request_ID';
    }

    /**
     * Get the borrower for this request.
     */
    public function borrower()
    {
        return $this->belongsTo(Borrower::class, 'borrower_ID', 'borrower_ID');
    }

    /**
     * Get the equipment for this request.
     */
    public function equipment()
    {
        return $this->belongsTo(EquipmentRecord::class, 'equipment_ID', 'equipment_ID');
    }

    /**
     * Get the approver for this request.
     */
    public function approver()
    {
        return $this->belongsTo(Approver::class, 'approver_ID', 'approver_ID');
    }

    /**
     * Get the lending record for this request.
     */
    public function lendingRecord()
    {
        return $this->hasOne(Record::class, 'request_ID', 'request_ID');
    }

    /**
     * Check if request can be updated (only if pending).
     */
    public function canUpdate(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if request can be cancelled (only if pending).
     */
    public function canCancel(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Approve the lending request and create a lending record.
     */
    public function approve(): bool
    {
        if ($this->status !== 'pending') {
            return false;
        }

        // Update status to approved
        $this->update(['status' => 'approved']);

        // Create a new lending record
        Record::create([
            'request_ID' => $this->request_ID,
            'borrow_date' => now()->toDateString(),
            'due_date' => $this->return_date, 
        ]);

        return true;
    }

    /**
     * Decline the lending request.
     */
    public function decline(): bool
    {
        if ($this->status !== 'pending') {
            return false;
        }
        return $this->update(['status' => 'declined']);
    }
}
