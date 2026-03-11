<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PosOrder extends Model
{
    protected $table = 'pos_orders';

    protected $fillable = [
        'tenant_id',
        'user_id',
        'order_type',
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
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(PosOrderItem::class, 'order_id');
    }
}
