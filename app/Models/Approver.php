<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Approver extends Model
{
    use HasFactory;

    protected $primaryKey = 'approver_ID';
    public $timestamps = true;
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'Name',
        'email',
    ];

    /**
     * Get the route key for implicit binding.
     */
    public function getRouteKeyName()
    {
        return 'approver_ID';
    }

    /**
     * Get the lending requests approved by this approver.
     */
    public function lendingRequests()
    {
        return $this->hasMany(LendingRequest::class, 'approver_ID', 'approver_ID');
    }
}
