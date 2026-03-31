<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CrInventoryStockOut extends Model
{
    
    use SoftDeletes, HasFactory;

    protected $table = 'cr_inventory_stock_outs';

    protected $fillable = [        
        'tenant_id',
        'date',
        'item_name',
        'quantity_used',
        'used_for',
        'status',        
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
    ];

    
}
