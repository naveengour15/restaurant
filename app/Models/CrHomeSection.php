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
    ];

    public function item()
    {
        return $this->hasMany(CrItem::class, 'home_section_id', 'id');
    }
}
