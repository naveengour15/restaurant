<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PlanAccessModule extends Model
{
    use SoftDeletes;

    protected $table = 'plan_access_modules';

    protected $fillable = [
        'plan_id',
        'plan_name',
        'module_name',
        'plan_for',
        'controller',
        'status',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role',
    ];

    /**
     * Plan Relationship
     */
    public function plan()
    {
        return $this->belongsTo(CrPlan::class, 'plan_id');
    }

    /**
     * Updated By User (Staff/Admin)
     */
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }
    
}