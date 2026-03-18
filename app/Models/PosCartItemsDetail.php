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
        'sub_cart_id',
        'cart_key',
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
        'status',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id'
    ];

    protected $casts = [
        'addons' => 'array',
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
        return $this->belongsTo(CrItem::class, 'item_id');
    }

    // Variation Relation
    public function variation()
    {
        return $this->belongsTo(CrItemVariation::class, 'variation_id');
    }

    // Belongs to Sub Cart
    public function subCart()
    {
        return $this->belongsTo(PosSubCart::class, 'sub_cart_id');
    }

}
