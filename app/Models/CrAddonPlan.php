<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CrAddonPlan extends Model
{
    protected $table = 'cr_addon_plans';

    protected $fillable = [
        'name',
        'price',
        'description',
        'status',
    ];

}