<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Penalty extends Model
{
    use HasFactory;

    protected $primaryKey = 'penalty_ID';
    public $timestamps = true;
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'lendingRecord_ID',
        'penalty_type',
        'amount',
        'notes',
    ];

    /**
     * Get the route key for implicit binding.
     */
    public function getRouteKeyName()
    {
        return 'penalty_ID';
    }

    /**
     * Get the lending record for this penalty.
     */
    public function record()
    {
        return $this->belongsTo(Record::class, 'lendingRecord_ID', 'lendingRecord_ID');
    }
}
