<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CrSupplier extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'cr_suppliers';

    protected $fillable = [
        'tenant_id',
        'name',
        'contact_number',
        'address',
        'items_supplied',
        'status',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
    ];

   
    protected $casts = [
        'items_supplied' => 'array',
    ];

        public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }
}