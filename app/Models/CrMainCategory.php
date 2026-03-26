<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CrMainCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'main_category';

    protected $fillable = [
        'tenant_id',
        'name',
        'image',
        'start_time',
        'end_time',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
        'status',
    ];

      protected $dates = ['deleted_at'];
    protected $attributes = [
        'status' => 'inactive',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function items()
    {
        return $this->hasMany(CrItem::class, 'category_id');
    }

    public function categories()
    {
        return $this->hasMany(YourCategoryModel::class, 'main_category_id');
    }
}
