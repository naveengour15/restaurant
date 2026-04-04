<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class CrHomeSection extends Model
{
     use HasFactory, SoftDeletes;
    protected $table = 'cr_home_sections';

    protected $fillable = [
        'tenant_id',
        'title',
        'type',
        'display',
        'order_number',
        'status',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
    ];

    public function item()
    {
        return $this->hasMany(CrItem::class, 'home_section_id', 'id');
    }

    public function items()
    {
        return $this->hasMany(CrItem::class, 'home_section_id');
    }
}
