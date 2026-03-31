<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CrInventoryCategory extends Model
{
  use SoftDeletes, HasFactory;

    protected $table = 'inventory_categories';

    protected $fillable = [
        'tenant_id',
        'name',
        'status',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
    ];

       public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

}
