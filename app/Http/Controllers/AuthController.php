<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Services\AktivitasLogService;

class AuthController extends Controller
{
    
    public function showLoginForm()
    {

        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {

            $user = Auth::user();

            Log::info('Login attempt - User ID: ' . $user->id . ', Name: ' . $user->name . ', Status: ' . var_export($user->status, true));

            if ($user->status !== true) {
                Log::warning('Login blocked - User ' . $user->email . ' is not active. Status: ' . var_export($user->status, true));
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Akun Anda tidak aktif. Silakan hubungi administrator.',
                ])->withInput($request->only('email', 'remember'));
            }

            AktivitasLogService::logUserLogin($user, $request->ip(), $request->userAgent());
            
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect()->route('dashboard');
            }
            
            return redirect()->intended('/dashboard');
        }

        AktivitasLogService::logFailedLogin($request->email, $request->ip(), $request->userAgent());

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput($request->only('email', 'remember'));
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        
        Auth::logout();

        if ($user) {
            AktivitasLogService::logUserLogout($user, $request->ip(), $request->userAgent());
        }
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login')->with('success', 'Anda telah berhasil logout.');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user', // default role
        ]);

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Registrasi berhasil!');
    }
}