<?php
namespace App\Http\Middleware;

use App\Models\Tenant;
use App\Models\EcomBilling;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DomainVerify
{
    public function handle(Request $request, Closure $next): Response
    {
        // $host = request()->getHost();
        // $subdomain_name = explode(".", $host)[0];

        // // Find tenant
        // $tenant = Tenant::where('sub_domain', $subdomain_name)
        //     ->orWhere('domain', $subdomain_name)
        //     ->first();

        // // If tenant not found
        // if (!$tenant) {
        //     abort(404, 'Subdomain not found');
        // }

        // $request->attributes->set('tenant', $tenant);
        // $request->merge(['tenant' => $tenant]);

        // // If store is inactive → Redirect to expire_plan page
        // if ($tenant->store_status === 'inactive') {
        //     return response()->view('expire_plan'); // <-- show Blade view
        // }

        // $hasActivePlan = EcomBilling::where('tenant_id', $tenant->id)
        //     ->whereDate('plan_start_date', '<=', today())
        //     ->whereDate('plan_end_date', '>=', today())
        //     ->exists();

        // if (! $hasActivePlan) {
        //     if ($tenant->store_status == 'active') {
        //         $tenant->update(['store_status' => 'inactive']);                
        //     }

        //     return response()->view('expire_plan', [], 402);
        // }

        // if ($tenant->store_status == 'inactive') {
        //     $tenant->update(['store_status' => 'active']);
        // }

        
        // Make tenant available in the request
       
        return $next($request);
    }
}