<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class ActionLog extends Model
{
    protected $table = 'action_logs';

    protected $fillable = [
        'tenant_id',
        'table_name',
        'table_id',
        'detail',
        'action',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
    ];

    protected $casts = [
        'detail' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }

    public function role()
    {
        return $this->belongsTo(CrRole::class, 'updated_by_role_id'); 
    }
}