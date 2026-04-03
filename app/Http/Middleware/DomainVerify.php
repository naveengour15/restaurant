<?php
namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Cookie;

class DomainVerify
{
    public function handle(Request $request, Closure $next): Response
    {
        $tenantId = $request->input('tenant_id');
        $qrmenu  = $generalmenu  = null;
        if(!empty($tenantId)){
            $tenant = Tenant::find($tenantId); 
            
            if (request()->has('qrmenu')) {
           
               $qrmenu  = $tenant->qr_theme;
            }
            if (request()->has('generalmenu')) {
               $generalmenu  = $tenant->menu_theme;
            }
        } else{

            $host = request()->getHost();
            $subdomain_name = explode(".", $host)[0];

            // Find tenant
            $tenant = Tenant::where('sub_domain', $subdomain_name)
                ->orWhere('domain', $subdomain_name)
                ->first();
                
        } 
        // If tenant not found
        if (!$tenant) {
            abort(404, 'Subdomain not found');
        }
        
     // Get from URL
        $tableId = $request->input('table_id');

       
        // Store in session if exists
        if ($tenantId) {
            session(['tenant_id' => $tenantId]);
        }
        if ($tableId) {
            session(['table_id' => $tableId]);
        }

        if ($qrmenu) {
           
            session(['qrmenu' => $qrmenu]);
        } else if($generalmenu) {
            session(['generalmenu' => $generalmenu]);
        } 

        // If not in URL then take from session
        
        $tenantId = $tenantId ?? session('tenant_id');
        $tableId = $tableId ?? session('table_id');
        $qrmenu  = $qrmenu ?? session('qrmenu');
        $generalmenu  = $generalmenu ?? session('generalmenu');

        // Merge in request
        $request->merge([
            'tenant'   => $tenant,
            'tenant_id' => $tenantId,
            'table_id' => $tableId,
            'qrmenu'   => $qrmenu,
            'generalmenu' => $generalmenu,
        ]);

        // Store tenant globally
        $request->attributes->set('tenant', $tenant);
         
        // If store is inactive → Redirect to expire_plan page
        if ($tenant->store_status === 'inactive') {
            return response()->view('expire_plan'); // <-- show Blade view
        }

        if ($tenant->store_status == 'inactive') {
            $tenant->update(['store_status' => 'active']);
        }
       
        return $next($request);
    }
}