<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role
     * @return mixed
     */
    
  public function handle($request, Closure $next, ...$roles)
{
    // Make sure user is logged in
    if (!Auth::check()) {
        return redirect('/login');
    }

    $userRole = Auth::user()->role;

    // Check if user's role is in allowed roles
    if (!in_array($userRole, $roles)) {
        abort(403, 'Unauthorized.');
    }

    return $next($request);
}

}
