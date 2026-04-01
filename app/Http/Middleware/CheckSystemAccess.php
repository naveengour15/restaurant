<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Billing;

class CheckSystemAccess
{
    public function handle(Request $request, Closure $next)
    {
        $tenant = $request->tenant;

        if (!$tenant) {
            abort(403, 'Tenant not found');
        }

         $billing = Billing::where('tenant_id', $tenant->id)
            ->where('payment_status', 'paid')
            ->latest('plan_end_date')
            ->first();

        //plan expiry date check
        $currentController = class_basename($request->route()->getController());
       /* if (!$billing || today()->gt($billing->plan_end_date)) {

            // $allowedControllers = ['PriceController'];

            // if (in_array($currentController, $allowedControllers)) {
            //     return $next($request);
            // }
            return redirect()->route('admin.login')->withErrors(['credential_error' => 'Your plan has expired or you have no any plan']);
        } */

        // Allow dashboard
        if ($request->routeIs('dashboard')) {
            return $next($request);
        }

        $systemType = trim(strtolower($tenant->system_type));

        // POS → allow all
        if ($systemType === 'pos') {
            return $next($request);
        }

        // MENU → allow only specific controllers
        if ($systemType === 'pos-normal') {
            //$currentController = class_basename($request->route()->getController());
            $allowedControllers = [
                'AuthController',
                'DashboardCtrl',
                'CategoryController',
                'SubCategoryController',
                'ItemController',
                'ReportController',
                'OrderController',
                'KitchenController',
                'StoreSettingController',
                'CustomerController'
            ];


            if (in_array($currentController, $allowedControllers)) {
                return $next($request);
            }else{
                return back()->with('error', 'Access denied for pos normal system');
            }

        }elseif($systemType === 'menu') {
            $currentController = class_basename($request->route()->getController());
            $allowedControllers = [
                'AuthController',
                'DashboardCtrl',
                'CategoryController',
                'SubCategoryController',
                'ItemController',
                'ItemAddonController',
                'StoreSettingController'
            ];


            if (in_array($currentController, $allowedControllers)) {
                return $next($request);
            }else{
                return back()->with('error', 'Access denied for Menu system');
            }

        }

        return $next($request);
    }
}