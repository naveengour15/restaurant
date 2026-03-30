<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CrBanner extends Model
{
    use HasFactory;

    protected $table = 'banners';

    protected $fillable = [
        'tenant_id',
        'category_id', 
        'name',
        'image',
        'start_time',
        'end_time',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
        'status',
    ];

    protected $attributes = [
        'status' => 'inactive',
    ];

     public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function category()
{
    return $this->belongsTo(CrCategory::class, 'category_id');
}
}
