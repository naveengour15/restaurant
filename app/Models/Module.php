<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str; 
use Illuminate\Database\Eloquent\SoftDeletes;

class Module extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'modules';

    protected $fillable = [
        'pannel',
        'name',
        'slug',
        'updated_by_id',
        'updated_by_name',
        // 'updated_by_role',
        'deleted_at',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($module) {
            if (empty($module->slug)) {
                $module->slug = Str::slug($module->name); 
            }
        });
    }
}