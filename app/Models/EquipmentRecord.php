<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EquipmentRecord extends Model
{
    use HasFactory;

    protected $primaryKey = 'equipment_ID';
    public $timestamps = true;
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'equipment_name',
        'calatergy',
        'quantity',
        'condition',
        'status',
    ];

    /**
     * Get the route key for implicit binding.
     */
    public function getRouteKeyName()
    {
        return 'equipment_ID';
    }

    /**
     * Get the lending requests for this equipment.
     */
    public function lendingRequests()
    {
        return $this->hasMany(LendingRequest::class, 'equipment_ID', 'equipment_ID');
    }

    /**
     * Get the system administrator for this equipment.
     */
    public function administrator()
    {
        return $this->hasOne(SystemAdministrator::class, 'equipment_ID', 'equipment_ID');
    }

    /**
     * Check if equipment has active loans.
     */
    public function hasActiveLoans(): bool
    {
        return $this->lendingRequests()
            ->whereHas('lendingRecord', function ($query) {
                $query->whereNull('return_date');
            })
            ->exists();
    }

    /**
     * Check if equipment can be deleted.
     */
    public function canDelete(): bool
    {
        return !$this->hasActiveLoans();
    }
}
