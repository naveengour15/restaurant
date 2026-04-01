<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CrStaffRole extends Model
{
    use SoftDeletes;

    protected $table = 'cr_staff_roles';

    protected $fillable = [
        'tenant_id',
        'name',
        'status'
    ];

    /**
     * Role has many staffs
     */
    public function staffs()
    {
        return $this->hasMany(CrStaff::class, 'role_id', 'id');
    }

    public function permissions()
    {
        return $this->hasMany(CrRolePermission::class, 'role_id');
    }
    
}