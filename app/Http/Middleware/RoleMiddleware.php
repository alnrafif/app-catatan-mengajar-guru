<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        
        if (strpos($role, ',') !== false) {
            $requiredRoles = explode(',', $role);
            $requiredRoles = array_map('trim', $requiredRoles);
            
            if (!in_array($user->role, $requiredRoles)) {
                abort(403, 'Unauthorized. Access denied.');
            }
        } else {
            if ($user->role !== $role) {
                abort(403, 'Unauthorized. Access denied.');
            }
        }

        return $next($request);
    }
}
