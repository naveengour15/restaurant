<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CrFloor extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'cr_floors';

    protected $fillable = [
        'tenant_id',
        'floor_name',
        'floor_description',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id'
    ];
}
