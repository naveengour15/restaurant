<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CrInventoryStock extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'cr_inventory_stock';

    protected $fillable = [
        'tenant_id',
        'purchase_id',
        'date',
        'supplier',
        'item_name',
        'quantity',
        'price',
        'total_cost',
        'quantity_used',
        'used_for',
        'status',        
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
    ];
    

    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    // Auto calculate total_cost
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            $model->total_cost = $model->quantity * $model->price;
        });
    }

}
