<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CrPurchaseOrderItem extends Model
{

    use HasFactory, SoftDeletes;
    protected $table = 'cr_purchase_order_items';
    protected $fillable = [
         'tenant_id',
        'purchase_order_id',
        'item_id',
        'price',
        'quantity',
        'total_price',        
        'status',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id'
    ];

    public function purchaseOrder()
    {
        return $this->belongsTo(CrPurchaseOrder::class);
    }

    public function items()
    {
        return $this->hasMany(CrInventoryItem::class);
    }

    // Auto calculate total_price
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            $model->total_price = $model->price * $model->quantity;
        });
    }
}
