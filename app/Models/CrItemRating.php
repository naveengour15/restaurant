<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CrItemRating extends Model
{
    use HasFactory;

    protected $table = 'cr_item_ratings';

    protected $fillable = [
        'tenant_id',
        'order_id',
        'order_rating_id',
        'item_id',
        'rating',
        'review',
        'status',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
    ];

    // 🔗 Relationships

    public function item()
    {
        return $this->belongsTo(CrItem::class, 'item_id');
    }
}
