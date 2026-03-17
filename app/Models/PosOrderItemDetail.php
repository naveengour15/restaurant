<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PosOrderItemDetail extends Model
{
    protected $table = 'pos_order_items_details';

     protected $fillable = [
        'order_id',
        'item_id',
        'item_name',
        'item_image',
        'item_qty',
        'item_price',
        'item_offer_price',
        'variation_id',
        'variation_name',
        'variation_qty',
        'variation_price',
        'variation_offer_price',
        'addons',
        'total',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id'
    ];

    protected $casts = [
        'addons' => 'array',
    ];

     // Order Relation
    public function order()
    {
        return $this->belongsTo(PosOrder::class, 'order_id');
    }

    // Item Relation
    public function item()
    {
        return $this->belongsTo(CrItem::class, 'item_id');
    }

    // Variation Relation
    public function variation()
    {
        return $this->belongsTo(ItemVariation::class, 'variation_id');
    }
    
}
