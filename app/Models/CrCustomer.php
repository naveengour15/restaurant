<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CrCustomer extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'cr_customers';

    protected $fillable = [
        'tenant_id',
        'fcm_token',
        'name',
        'email',
        'mobile_number',
        'image',
        'otp',
        'dob',
        'gender',
        'address',
        'country_id',
        'state_id',
        'city_id',
        'status',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id'
    ];

    protected $casts = [
        'dob' => 'date',
        'image' => 'array'
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Tenant relation
    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    // Country relation
    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    // State relation
    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    // City relation
    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    // Updated By User relation
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }

    public function carts()
    {
        return $this->hasMany(PosCart::class, 'customer_id');
    }

    public function orders()
    {
        return $this->hasMany(PosOrder::class, 'customer_id', 'id');
    }

    public function reservations()
    {
        return $this->hasMany(TableReservation::class, 'customer_id');
    }

    
}
