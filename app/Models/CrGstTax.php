<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CrGstTax extends Model
{
    use SoftDeletes;

    protected $table = 'cr_gst_taxes';

    protected $fillable = [
        'tenant_id',
        'name',
        'percentage',
        'type',
        'status',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
    ];


    public static function getCrGstTaxData($id = '', $tenantId = null)
    {   
        if ($id == '') 
        {
            $result = CrGstTax::select('cr_gst_taxes.*', 'tenants.name as tenant_name')
                ->join('tenants', 'tenants.id', '=', 'cr_gst_taxes.tenant_id')
                ->where('cr_gst_taxes.tenant_id', $tenantId)
                ->whereNull('cr_gst_taxes.deleted_at')
                ->orderBy('cr_gst_taxes.id', 'desc')
                ->select('cr_gst_taxes.*', 'tenants.name as tenant_name')
                ->get();
        } 
        else 
        {
            $result = CrGstTax::select('cr_gst_taxes.*', 'tenants.name as tenant_name')
                ->join('tenants', 'tenants.id', '=', 'cr_gst_taxes.tenant_id')
                ->where('cr_gst_taxes.id', $id)
                ->where('cr_gst_taxes.tenant_id', $tenantId)
                ->whereNull('cr_gst_taxes.deleted_at')
                ->select('cr_gst_taxes.*', 'tenants.name as tenant_name')
                ->first();
        }        

        return $result; 
    }

}