<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckSystemAccess
{
    public function handle(Request $request, Closure $next)
    {
        $tenant = $request->tenant;

        if (!$tenant) {
            abort(403, 'Tenant not found');
        }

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
            $currentController = class_basename($request->route()->getController());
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