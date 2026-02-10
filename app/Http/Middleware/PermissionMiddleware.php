<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if ($user->role === 'admin') {
            return $next($request);
        }

        if ($user && $user->role === 'guru') {
            $path = $request->path();

            if (str_contains($path, 'dashboard')) {
                $permission = Setting::get('permission_dashboard', '1');
                if ($permission !== '1') {
                    abort(403, 'Akses dashboard dinonaktifkan.');
                }
            }

            if (str_contains($path, 'absensi')) {
                $permission = Setting::get('permission_absensi', '1');
                if ($permission !== '1') {
                    abort(403, 'Akses absensi dinonaktifkan.');
                }
            }

            if (str_contains($path, 'kegiatan')) {
                $permission = Setting::get('permission_kegiatan', '1');
                if ($permission !== '1') {
                    abort(403, 'Akses kegiatan dinonaktifkan.');
                }
            }

            if (str_contains($path, 'laporan')) {
                $permission = Setting::get('permission_laporan', '1');
                if ($permission !== '1') {
                    abort(403, 'Akses laporan dinonaktifkan.');
                }
            }

            if (str_contains($path, 'jadwal')) {
                $permission = Setting::get('permission_jadwal', '1');
                if ($permission !== '1') {
                    abort(403, 'Akses jadwal dinonaktifkan.');
                }
            }

            if (str_contains($path, 'profile')) {
                return $next($request);
            }
            
            return $next($request);
        }

        abort(403, 'Akses ditolak.');
    }
}
