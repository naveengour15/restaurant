<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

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