<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CrPlanDetail extends Model
{
    use SoftDeletes;

    protected $table = 'cr_plan_details';

    protected $fillable = [
        'keypoint',
        'plan_detail_type',
        'plan_detail',
    ];

    protected $casts = [
        'plan_detail' => 'array',
    ];


}