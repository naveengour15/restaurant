<?php

namespace App\Http\Controllers\QrMenu;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CrCategory;
use App\Models\Tenant;

class OnlyQrMenuCtrl extends Controller
{
    //  public function index(Request $request)
    // {
    //     $tenantId = $request->tenant_id;


    //     $categories = CrCategory::with(['items' => function ($q) {
    //         $q->where('status', 'Active');
    //     }])
    //     ->where('tenant_id', $tenantId)
    //     ->where('status', 'Active')
    //     ->get();

    //     return view('qrtheme.generalmenu.index', compact('categories'));
    // }

    public function index(Request $request)
    {
        $tenantId = $request->tenant_id;

        // Tenant fetch (theme ke liye)
        $tenant = Tenant::find($tenantId);

        if (!$tenant) {
            abort(404, 'Tenant not found');
        }

        //  Theme type
        $theme = $tenant->qr_theme; // or theme_type (as per your DB)

        //  Categories with items
        $categories = CrCategory::with(['items' => function ($q) {
            $q->where('status', 'Active');
        }])
        ->where('tenant_id', $tenantId)
        ->where('status', 'Active')
        ->get();

        //  Dynamic view based on theme
        $viewPath = 'qrtheme.' . $theme . '.generalmenu.index';

        return view($viewPath, compact('categories', 'tenant'));

           return view(request()->tenant->theme.'.allbrand', compact('brands'));  
    }
}
