<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Billing;
use Carbon\Carbon;
use Illuminate\Support\Str;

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
         $module = Str::replaceLast('Controller', '', $currentController);

     $module = Str::replaceLast('Controller', '', $currentController);
        $module = Str::replaceLast('Ctrl', '', $module);

        print_r($module);die;


       if (!$billing || $billing->plan_end_date < Carbon::today()) {

            // $allowedControllers = ['PriceController'];
            // if (in_array($currentController, $allowedControllers)) {
            //     return $next($request);
            // }
            return redirect()->route('admin.login')->withErrors(['credential_error' => 'Your plan has expired or you have no any plan']);
        }

        if ($billing->plan_for=='pos') 
        {
            return $next($request);
        }

        elseif ($billing->plan_for=='pos-normal') {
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

        }elseif($billing->plan_for=='menu') {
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

        return redirect()->route('admin.login')->withErrors(['credential_error' => 'Your plan has expired or you have no any plan']);

        

        //return $next($request);
    }
}