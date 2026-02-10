<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MultipleRoleMiddleware
{
    
    public function handle(Request $request, Closure $next, $roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        $requiredRoles = explode(',', $roles);
        $requiredRoles = array_map('trim', $requiredRoles);
        $requiredRoles = array_filter($requiredRoles);

        if (!in_array($user->role, $requiredRoles)) {
            abort(403, 'Unauthorized. Access denied.');
        }

        return $next($request);
    }
}
