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
     * Usage: ->middleware(['auth','role:admin']) or role:creator,user
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();
        if (!$user) {
            abort(403, 'Unauthorized');
        }
        if (!empty($roles) && !in_array($user->role, $roles, true)) {
            abort(403, 'Forbidden');
        }
        if ($user->is_active === false) {
            abort(403, 'Account disabled');
        }
        return $next($request);
    }
}
