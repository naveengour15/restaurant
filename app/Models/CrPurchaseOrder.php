<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CrPurchaseOrder extends Model
{
   
    protected $table = 'cr_purchase_orders';

    protected $fillable = [
        'tenant_id',
        'supplier_id',
        'sub_total_amount',
        'tax',
        'delivery_charges',
        'other_charges',
        'total_amount',
        'paid_amount',
        'status',
        'order_date',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id'
    ];

    // Relationships
  public function items()
{
    return $this->hasMany(CrPurchaseOrderItem::class, 'purchase_order_id');
}

  
    public function supplier()
    {
         return $this->belongsTo(CrSupplier::class, 'supplier_id');
    }



    // Auto calculate total_cost
    // protected static function boot()
    // {
    //     parent::boot();

    //     static::saving(function ($model) {
    //         $model->total_cost =
    //             $model->sub_total_cost +
    //             $model->tax +
    //             $model->delivery_charges +
    //             $model->other_charges;
    //     });
    // }
}