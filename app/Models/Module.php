<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str; // ✅ सही import

class Module extends Model
{
    protected $table = 'modules';

    protected $fillable = [
        'pannel',
        'name',
        'slug',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($module) {
            if (empty($module->slug)) {
                $module->slug = Str::slug($module->name); // ✅
            }
        });
    }
}