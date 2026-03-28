<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PosSubCart extends Model
{
    use HasFactory;

    protected $table = 'pos_sub_carts';

    protected $fillable = [
        'cart_id',
        'status',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
    ];

    /**
     * Relation: SubCart belongs to Cart
     */
    public function cart()
    {
        return $this->belongsTo(PosCart::class, 'cart_id');
    }

    /**
     * Relation: Updated By User
     */
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }

    /**
     * Relation: Updated By Role
     */
    public function updatedByRole()
    {
        return $this->belongsTo(Role::class, 'updated_by_role_id');
    }
}