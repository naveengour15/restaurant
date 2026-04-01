<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CrSupplierItem extends Model
{
    protected $table = 'cr_supplier_items';

    protected $fillable = [
        'supplier_id',
        'item_id',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
    ];

    // Supplier Relation
    public function supplier()
    {
        return $this->belongsTo(CrSupplier::class, 'supplier_id');
    }

    // Item Relation
    public function item()
    {
        return $this->belongsTo(CrInventoryItem::class, 'item_id');
    }
}