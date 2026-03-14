<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CrItemVariation extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'cr_item_variations';

    protected $fillable = [
        'item_id',
        'size',
        'price',
        'offer_price',
        'status',
    ];

    public function cartItems()
    {
        return $this->hasMany(PosCartItemsDetail::class, 'variation_id');
    }

    public function orderItems()
    {
        return $this->hasMany(PosOrderItemDetail::class, 'variation_id');
    }
}
