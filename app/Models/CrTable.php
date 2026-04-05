<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\CrFloor;

class CrTable extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'cr_tables';

    protected $fillable = [
        'tenant_id',
        'table_name',
        'floor_id',
        'table_capacity',
        'no_of_guests',
        'occupancy_minutes',
        'qrcode',
        'status',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id'
    ];

    /**
     * Tenant Relation
     */
    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    /**
     * Floor Relation
     */
    public function floor()
    {
        return $this->belongsTo(CrFloor::class, 'floor_id');
    }

    /**
     * Updated By User Relation
     */
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }

    /**
     * Updated By Role Relation
     */
    public function updatedByRole()
    {
        return $this->belongsTo(crRole::class, 'updated_by_role_id');
    }
}
