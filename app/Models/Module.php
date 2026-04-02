<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str; 

class Module extends Model
{
    protected $table = 'modules';

    protected $fillable = [
        'pannel',
        'name',
        'slug',
        'updated_by_id',
        'updated_by_name',
        // 'updated_by_role',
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