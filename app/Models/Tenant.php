<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    // Table name (optional if it matches the plural form of the model name)
    protected $table = 'tenants';

    // Primary key (optional if the default is 'id')
    protected $primaryKey = 'id';

    // Fillable fields to allow mass assignment
    protected $fillable = [
        'parent_id',
        'user_id',
        'name',
        'slug',
        'domain',
        'sub_domain',
        'prefix',
        'email',
        'phone',
        'logo',
        'pan_number',
        'gstin', 
        'is_gst',
        'address',
        'address1',
        'landmark', 
        'pincode', 
        'city', 
        'state',
        'website',
        'qr_code',
        'status',
        'system_type',
        'online_status',
        'css_theme',
        'theme',
        'qr_theme',
        'menu_theme',
        'website_color_theme',
        'favicon',
        'dark_logo',
        'seo_title',
        'seo_description',
        'seo_keywords',
        'store_status',
        'open_time',
        'close_time',
        'off_day', 
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
    ];

    protected $casts = [
        'is_gst' => 'boolean',
        'css_theme' => 'array',
    ];

    // Optional: Define any relationships (assuming a tenant belongs to a user)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function categories()
    {
        return $this->hasMany(CrCategory::class, 'tenant_id');
    }

    public function customers()
    {
        return $this->hasMany(CrCustomer::class, 'tenant_id');
    }

    public function orderTransactions()
    {
        return $this->hasMany(OrderTransaction::class, 'tenant_id');
    }

    public function reservations()
    {
        return $this->hasMany(TableReservation::class, 'tenant_id');
    }

    public function latestBilling()
    {
        return $this->hasOne(Billing::class, 'tenant_id', 'id')->latestOfMany(); // latest record automatically
    }

}
