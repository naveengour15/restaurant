<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantVerify
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(session()->get('tenant_id')){

            $tenant = Tenant::find(session()->get('tenant_id'));
        }else {
            $tenant = Tenant::where('user_id', $request->user()->id)->first();
        }

         //print_r($tenant);die;
        
        if ($tenant) {
            $request->merge(['tenant' => $tenant]);
            return $next($request);
        } else {
             return $next($request);
            return redirect()->route('tenants.create');
        }
        
    }
}
