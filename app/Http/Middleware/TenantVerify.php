<?php

namespace App\Http\Middleware;

use App\Models\EcomTenant;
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

        $tenant = EcomTenant::where('user_id', $request->user()->id)->first();

        if ($tenant) {
            $request->merge(['tenant' => $tenant]);
            return $next($request);
        } else {
            return redirect()->route('ecom-tenants.create');
        }
        
    }
}
