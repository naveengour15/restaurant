<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PosCartItemsDetail extends Model
{
    use HasFactory;

    protected $table = 'pos_cart_items_details';

    protected $fillable = [
        'cart_id',
        'item_id',
        'item_name',
        'item_qty',
        'item_price',
        'item_offer_price',
        'variation_id',
        'variation_name',
        'variation_qty',
        'variation_price',
        'variation_offer_price',
        'total'
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Cart Relation
    public function cart()
    {
        return $this->belongsTo(PosCart::class, 'cart_id');
    }

    // Item Relation
    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    // Variation Relation
    public function variation()
    {
        return $this->belongsTo(Variation::class, 'variation_id');
    }
}