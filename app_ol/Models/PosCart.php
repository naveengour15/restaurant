<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PosCart extends Model
{
    use HasFactory;

    protected $table = 'pos_carts';

    protected $fillable = [
        'tenant_id',
        'order_type',
        'order_from',
        'customer_id',
        'table_no',
        'order_id',
        'status',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id'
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

    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function subCarts()
    {
        return $this->hasMany(PosSubCart::class, 'cart_id');
    }

    
}
