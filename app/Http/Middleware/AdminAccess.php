<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Specify allowed IPs or secret key
        $allowed_ips = ['127.0.0.1', '::1']; // local access
        $secret_key = 'myadminsecret'; // can also use URL param

        // Option 1: check IP
        if (!in_array($request->ip(), $allowed_ips)) {
            abort(403, 'Unauthorized.');
        }

        // Option 2: check URL query key (optional)
        if ($request->query('key') !== $secret_key) {
            abort(403, 'Unauthorized.');
        }

    
        return $next($request);
    }
}
