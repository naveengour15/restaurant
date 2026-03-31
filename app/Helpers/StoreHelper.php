<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\CrGstTax;

if (!function_exists('getCurrentStoreDetails')) {
    function getCurrentStoreDetails()
    {
        $authUser = Auth::user();

        if (!$authUser) {
            return null;
        }

        $tenant   = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $storeDetails = [
            'user_login_details' => $authUser,
            'tenant_details'     => $tenant,
            'tenant_id'          => $tenantId,
        ];

        return $storeDetails;
    }

   
}

if (!function_exists('getGstTax')) {
    function getGstTax()
    {
        $tax = CrGstTax::where('status','Active')->latest()->first();
        return $tax;
    }
   
}

