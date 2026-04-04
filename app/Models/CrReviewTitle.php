<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CrReviewTitle extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'cr_review_titles';

    protected $fillable = [
        'tenant_id',
        'title',
        'type',
        'status',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
    ];

    protected $dates = [
        'created_date',
        'updated_date',
        'deleted_at',
    ];
}
