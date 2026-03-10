<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CrRolePermission extends Model
{
    use SoftDeletes;

    protected $table = 'cr_role_permissions';

    protected $fillable = [
        'tenant_id',
        'role_id',
        'module_name',
        'view',
        'add',
        'edit',
        'delete',
        'import',
        'export',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id'
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function role()
    {
        return $this->belongsTo(CrRole::class, 'role_id');
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }

    
}