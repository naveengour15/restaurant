<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class CrInventoryItem extends Model
{
      use SoftDeletes, HasFactory;

    protected $table = 'cr_inventory_items';

    protected $fillable = [
        'tenant_id',
        'category_id',
        'item_name',
        'unit',
        'cost_price',
        'selling_price',
        'minimum_stock_level',
        'current_stock',
          'supplier_id',
        'status',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
    ];

    //  Category relation
    public function category()
    {
        return $this->belongsTo(CrInventoryCategory::class, 'category_id');
    }

    //  Tenant relation
    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    //     public function suppliers()
    // {
    //     return $this->belongsToMany(CrSupplier::class,'cr_supplier_items','item_id','supplier_id')->withTimestamps();
    // }

    public function supplier()
{
    return $this->belongsTo(CrSupplier::class, 'supplier_id');
}

}
