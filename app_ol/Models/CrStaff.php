<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CrStaff extends Model
{
    use SoftDeletes;

    protected $table = 'cr_staffs';

    protected $fillable = [
        'role_id',
        'tenant_id',
        'first_name',
        'last_name',
        'email',
        'mobile_number',
        'image',
        'dob',
        'gender',
        'address',
        'status',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
    ];

    protected $casts = [
        'image' => 'array',
        'dob' => 'date',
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

    // Updated By User
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }

    // Updated By Role
    public function updatedByRole()
    {
        return $this->belongsTo(Role::class, 'updated_by_role_id');
    }

    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function role()
    {
        return $this->belongsTo(CrRole::class, 'role_id', 'id');
    }





}