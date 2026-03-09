<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CustomerAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        if (!Auth::guard('customer')->check()) {
            // Redirect or return unauthorized
            return redirect()
            ->route('home', ['domain' => request()->route('domain')])
            ->with('login_open', 'YES');
        }

        return $next($request);
    }
}
