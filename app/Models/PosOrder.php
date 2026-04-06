<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PosOrder extends Model
{
    protected $table = 'pos_orders';

    protected $fillable = [
        'tenant_id',
        'order_type',
        'order_id',
        'order_datetime',
        'order_from',
        'customer_id',
        'customer_name',
        'waiter_name',
        'table_name',
        'room_name',
        'order_date',
        'token_no',
        'items_count',
        'subtotal',
        'tax',
        'total',
        'status',
        'notes',
        'meta',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id'
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PosOrderItemDetail::class, 'order_id');
    }
    
    public function orderItems()
    {
        return $this->hasMany(PosOrderItemDetail::class, 'order_id');
    }

    public function customer()
    {
        return $this->belongsTo(CrCustomer::class, 'customer_id', 'id');
    }

    public function transactions()
    {
        return $this->hasMany(OrderTransaction::class, 'order_id');
    }

    public function itemsDetails()
    {
        return $this->hasMany(CrItem::class, 'id');
    }

     public function category()
    {
        return $this->hasMany(CrCategory::class, 'id');
    }
    public function main_category()
    {
        return $this->belongsTo(MainCategory::class, 'main_category_id');
    }

}
