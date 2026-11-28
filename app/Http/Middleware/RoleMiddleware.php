<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $user = Auth::user();
        if ($user->status !== 'aktif') {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Akun dinonaktifkan. Hubungi admin hotel.');
        }

        if ($user->role !== $role) {
            return $user->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('user.beranda');
        }

        return $next($request);
    }
}
