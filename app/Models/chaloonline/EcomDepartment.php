<?php

namespace App\Models\chaloonline;

use Illuminate\Database\Eloquent\Model;

class EcomDepartment extends Model
{
    protected $fillable = [
        'tenant_id',
        'title',
    ];
    
    public function permissions()
    {
      //  return $this->hasMany(EcomDepartmentPermission::class, 'department_id');
    }
}
