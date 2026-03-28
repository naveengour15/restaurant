<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CrCoupon extends Model
{
    use SoftDeletes;

    protected $table = 'cr_coupons';

    protected $fillable = [
        'tenant_id',
        'coupon_code',
        'category_id',
        'discount_type',
        'discount_amount',
        'start_date',
        'expiry_date',
        'status',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id'
    ];

    protected $dates = [
        'start_date',
        'expiry_date',
        'deleted_at'
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

     // Coupon belongs to Tenant
    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    // Coupon belongs to Category
    public function category()
    {
        return $this->belongsTo(CrCategory::class, 'category_id');
    }

    // Coupon updated by User
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }

}
