<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */

    public function handle($request, Closure $next, $module = null, $action = 'view')
    {
        $permissions = session('permissions', []);

        // ❌ If module not passed → block directly
        if (!$module) {
            abort(403, 'Module not specified');
        }

        // normalize
       // $module = strtolower($module);
        $action = strtolower($action);

        if (
            isset($permissions[$module]) &&
            isset($permissions[$module][$action]) &&
            (int)$permissions[$module][$action] === 1
        ) {
            return $next($request);
        }

        abort(403, 'Unauthorized');
    }

    // public function handle($request, Closure $next, $moduleParam = null, $action = 'view')
    // {
    //     $permissions = session('permissions');
    //     // ✅ Get route name OR URI
    //     $routeName = $request->route()->getName(); 
    //     $uri = $request->route()->uri();

    //     // 🔥 Extract module
    //     // Option 1: from route name (BEST)
    //     if ($routeName) {
    //         $parts = explode('.', $routeName);

    //         // admin.pos.index
    //         $module = strtolower($parts[1] ?? $parts[0]);
            
    //         $module = ($module == 'pos') ? strtoupper($module) : ucfirst($module); // Dashboard , Pos
    //     } else {
    //         $segments = explode('/', $request->route()->uri());
    //         $module = strtolower(end($segments));
    //         $module = ($module == 'pos') ? strtoupper($module) : ucfirst($module);
    //     }
   
    //     if (
    //         isset($permissions[$module]) &&
    //         isset($permissions[$module][$action]) &&
    //         $permissions[$module][$action] == 1
    //     ) {
    //         return $next($request);
    //     }

    //     abort(403, 'Unauthorized');
    // }
}
