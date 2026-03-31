<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Theme extends Model
{
    protected $table = 'themes';

    protected $fillable = [
        'name',
        'theme_type',
        'status',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
    ];
}