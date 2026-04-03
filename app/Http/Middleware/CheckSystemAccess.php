<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Billing;
use App\Models\PlanAccessModule;
use Carbon\Carbon;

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


       if (!$billing || $billing->plan_end_date < Carbon::today()) {
           $allowedPlanExpired = ['PlanBillingController', 'AuthController'];
            if (in_array($currentController, $allowedPlanExpired)) {
                return $next($request);
            }
            return redirect()->route('admin.billing.billing-history')->withErrors(['credential_error' => 'Your plan has expired or you do not have any active plan']);
        }

        $allowedControllers = PlanAccessModule::where('plan_for', $billing->plan_for)
                                ->where('status', 'active')
                                ->orderBy('id', 'asc')
                                ->pluck('controller')
                                ->push('AuthController')
                                ->unique()
                                ->values()
                                ->toArray();

        if ($billing->plan_for=='pos') 
        {
            return $next($request);
        }

        elseif ($billing->plan_for=='pos-normal') {
            if (in_array($currentController, $allowedControllers)) {
                return $next($request);
            }else{
                return back()->with('error', 'Access denied for pos normal system');
            }

        }elseif($billing->plan_for=='menu') {
            $currentController = class_basename($request->route()->getController());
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