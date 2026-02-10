<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    
    public function handle(Request $request, Closure $next, $feature = null): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if ($user->role === 'admin') {
            return $next($request);
        }

        if ($user->role === 'guru') {

            if (!$feature) {
                return $next($request);
            }
            
            $permission = Setting::get('permission_' . $feature, '1');

            if ($permission === '1') {
                return $next($request);
            }
            
            abort(403, 'Akses ' . $feature . ' Dibatasi.');
        }

        abort(403, 'Akses ditolak.');
    }
}
