<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PosCart extends Model
{
    use HasFactory;

    protected $table = 'pos_carts';

    protected $fillable = [
        'customer_id',
        'order_type',
        'table_no',
        'order_id',
        'status'
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Cart belongs to customer
    public function customer()
    {
        return $this->belongsTo(CrCustomer::class, 'customer_id');
    }

    // Cart has many items
    public function items()
    {
        return $this->hasMany(PosCartItemsDetail::class, 'cart_id');
    }


    public function cartItems()
    {
        return $this->hasMany(PosCartItemsDetail::class, 'cart_id');
    }

    
}
