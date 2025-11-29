<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SystemAdministrator extends Model
{
    use HasFactory;

    protected $primaryKey = 'admin_ID';
    public $timestamps = true;
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'equipment_ID',
        'name',
    ];

    /**
     * Get the route key for implicit binding.
     */
    public function getRouteKeyName()
    {
        return 'admin_ID';
    }

    /**
     * Get the equipment record for this administrator.
     */
    public function equipmentRecord()
    {
        return $this->belongsTo(EquipmentRecord::class, 'equipment_ID', 'equipment_ID');
    }
}
