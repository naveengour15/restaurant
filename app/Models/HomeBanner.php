<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HomeBanner extends Model
{
    use HasFactory, SoftDeletes;

    // Table name (optional if it matches the plural of model)
    protected $table = 'home_banners';

    // Fillable fields for mass assignment
    protected $fillable = [
        'tenant_id',
        'category_id',
        'sub_category_id',
        'product_id',
        'name',
        'image',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
        'status',
    ];

    // Optional: cast fields
    protected $casts = [
        'tenant_id' => 'integer',
        'updated_by_id' => 'integer',
        'updated_by_role_id' => 'integer',
        'status' => 'string',
    ];

    // Optional: define default attributes
    protected $attributes = [
        'status' => 'Active',
    ];

    // Accessor example for full image URL
    public function getImageUrlAttribute()
    {
        return $this->image 
            ? asset('storage/banners/' . $this->image) 
            : asset('storage/default-banner.png');
    }

    public function category()
    {
        return $this->belongsTo(CrCategory::class, 'category_id');
    }

    public function subCategories()
    {
        return $this->hasMany(CrSubCategory::class, 'category_id');
    }

    public function items()
    {
        return $this->hasMany(CrItem::class, 'sub_category_id');
    }
}