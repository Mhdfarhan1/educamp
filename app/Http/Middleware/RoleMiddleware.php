<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = null;

        foreach ($roles as $role) {
            if (Auth::guard($role)->check()) {
                $user = Auth::guard($role)->user();
                break;
            }
        }

        if (!$user) {
            abort(403, 'Unauthorized: Role tidak cocok');
        }

        return $next($request);
    }
}
