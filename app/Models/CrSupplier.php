<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CrSupplier extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'cr_suppliers';

    protected $fillable = [
        'tenant_id',
        'name',
        'contact_number',
        'address',
      
        'status',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
    ];

   
   
        public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }
     public function items()
    {
        return $this->belongsToMany(CrInventoryItem::class,'cr_supplier_items','supplier_id','item_id')->withTimestamps();
    }
}