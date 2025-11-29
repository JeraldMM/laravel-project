<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class Borrower
 *
 * @property int $borrower_ID
 */
class Borrower extends Model
{
    use HasFactory;

    protected $primaryKey = 'borrower_ID';
    public $timestamps = true;
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'name',
        'contact_no',
        'email',
        'address',
        'role',
    ];

    /**
     * Get the route key for implicit binding.
     */
    public function getRouteKeyName()
    {
        return 'borrower_ID';
    }

    /**
     * Get the lending requests for this borrower.
     */
    public function lendingRequests()
    {
        return $this->hasMany(LendingRequest::class, 'borrower_ID', 'borrower_ID');
    }
}
