<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CrTableReservation extends Model
{
    use SoftDeletes;

    protected $table = 'cr_table_reservations';

    protected $fillable = [
        'tenant_id',
        'customer_id',
        'table_id',
        'no_of_guests',
        'status',
        'reserve_datetime',
        'advance_amount',
        'notes',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
    ];

    protected $dates = [
        'reserve_datetime',
        'deleted_at',
    ];

    protected $casts = [
        'reserve_datetime' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Tenant (Many reservations belong to one tenant)
    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function customer()
    {
        return $this->belongsTo(CrCustomer::class, 'customer_id');
    }

    // Table (Restaurant table)
    public function table()
    {
        return $this->belongsTo(CrTable::class, 'table_id');
    }

    // Updated By (User)
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }


}