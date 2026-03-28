<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CrSubCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'cr_sub_categories';

    protected $fillable = [
        'tenant_id',
        'sub_category_id',
        'category_id',
        'sub_category_name',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
        'status',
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
