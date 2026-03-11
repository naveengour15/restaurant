<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PosOrderItem extends Model
{
    protected $table = 'pos_order_items';

    protected $fillable = [
        'order_id',
        'item_id',
        'item_name',
        'qty',
        'price',
        'total',
        'variation',
        'addons',
    ];

    protected $casts = [
        'variation' => 'array',
        'addons' => 'array',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(PosOrder::class, 'order_id');
    }
}
