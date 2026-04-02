<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CrOrderRating extends Model
{
    use HasFactory;

    protected $table = 'cr_item_ratings';

    protected $fillable = [
        'tenant_id',
        'order_id',
        'customer_id',
        'rating',
        'review',
        'status',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
    ];

    // 🔗 Relationships

    public function order()
    {
        return $this->belongsTo(PosOrder::class, 'item_id');
    }

    public function customer()
    {
        return $this->belongsTo(CrCustomer::class, 'customer_id');
    }
}
