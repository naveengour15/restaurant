<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

use App\Helpers\ActivityHelper;

class LogActivity
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        $route = $request->path(); // or $request->route()->getName()

        ActivityHelper::log('completed');

        return $response;
    }
}

