<?php

namespace App\Http\Controllers\GeneralMenu;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CrCategory;
use App\Models\Tenant;

class GMHomeCtrl extends Controller
{
    // public function index(Request $request)
    // {

    //     $tenantId = $request->tenant_id;

    //     // Tenant fetch (theme ke liye)
    //     $tenant = Tenant::find($tenantId);

    //     if (!$tenant) {
    //         abort(404, 'Tenant not found');
    //     }

    //     //  Theme type
    //     $theme = $tenant->menu_theme; // or theme_type (as per your DB)
  
    //     //  Categories with items
    //     $categories = CrCategory::with(['items' => function ($q) {
    //         $q->where('status', 'Active');
    //     }])
    //     ->where('tenant_id', $tenantId)
    //     ->where('status', 'Active')
    //     ->get();

    //     //  Dynamic view based on theme
    //     $viewPath = 'qrtheme.' . $theme . '.generalmenu.index';

    //     return view($viewPath, compact('categories', 'tenant'));

    //     return view('qrtheme.generalmenu.index', compact('categories', 'tenant'));
    // }

    public function index(Request $request)
{
    $tenant = $request->tenant;


    if (!$tenant) {
        abort(404, 'Tenant not found');
    }

    // $categories = CrCategory::with(['items' => function ($q) use ($tenant) {
    //     $q->where('status', 'Active')
    //       ->where('tenant_id', $tenant->id);
    // }])
    // ->where('tenant_id', $tenant->id)
    // ->where('status', 'Active')
    // ->get();

        $categories = CrCategory::with([
        'items' => function ($q) use ($tenant) {
            $q->where('status', 'Active')
            ->where('tenant_id', $tenant->id)
            ->with(['variations' => function ($v) {
                $v->where('status', 'Active');
            }]);
        }
    ])
    ->where('tenant_id', $tenant->id)
    ->where('status', 'Active')
    ->get();


   
    // FIX: remove duplicate "generalmenu"
    $theme = strtolower($tenant->menu_theme); // safety

    if ($theme === 'generalmenu') {
        $viewPath = 'qrtheme.generalmenu.index';
    } else {
        $viewPath = 'qrtheme.' . $theme . '.generalmenu.index';
    }

    return view($viewPath, compact('categories', 'tenant'));
}
}
