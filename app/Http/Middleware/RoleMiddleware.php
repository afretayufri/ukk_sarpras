<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next, ...$roles)
    {
        if (!auth()->check()) {
            abort(403, 'Akses tidak diizinkan');
        }

        $userRole = trim(strtolower(auth()->user()->access_type));

        $roles = array_map(
            fn($role) => strtolower($role),
            $roles
        );

        if (! in_array($userRole, $roles)) {
            abort(403, 'Akses tidak diizinkan');
        }
        return $next($request);
    }
}
