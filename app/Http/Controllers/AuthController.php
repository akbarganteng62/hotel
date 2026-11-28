<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * DFD Proses 1.0: Autentikasi dan Manajemen Pengguna (F-01, F-02)
 */
class AuthController extends Controller
{
    // Layar U2: Registrasi
    public function showRegister()
    {
        return view('user.registrasi');
    }

    // Proses 1.1: Registrasi Akun
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:pengguna,email',
            'no_telepon' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.unique' => 'Email sudah terdaftar. Silakan gunakan email lain atau masuk.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = Pengguna::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'no_telepon' => $validated['no_telepon'],
            'password_hash' => Hash::make($validated['password']),
            'role' => 'user',
            'status' => 'aktif',
        ]);

        Auth::login($user);
        return redirect()->route('user.beranda')->with('success', 'Registrasi berhasil! Selamat datang di Hotel Nusantara.');
    }

    // Layar U3: Login
    public function showLogin()
    {
        return view('user.login');
    }

    // Proses 1.2: Login & Logout (AlgoLogin DPPL 3.2.1)
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:100',
            'password' => 'required|string|min:8',
        ]);

        $user = Pengguna::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password_hash)) {
            return back()->withInput($request->only('email'))
                ->with('error', 'Email atau kata sandi salah.');
        }

        if ($user->status === 'nonaktif') {
            return back()->withInput($request->only('email'))
                ->with('error', 'Akun dinonaktifkan. Hubungi admin hotel.');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return $user->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.beranda');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('user.beranda');
    }

    // Layar U10: Profil Saya
    public function profile()
    {
        $user = Auth::user();
        $totalMenginap = $user->reservasi()->whereIn('status', ['terkonfirmasi', 'check_in', 'check_out'])->count();
        return view('user.profil', compact('user', 'totalMenginap'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'nama' => 'required|string|max:100',
            'no_telepon' => 'required|string|max:20',
        ]);

        $user->update([
            'nama' => $request->nama,
            'no_telepon' => $request->no_telepon,
        ]);

        return back()->with('success', 'Perubahan profil berhasil disimpan ke sistem Hotel Nusantara.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, $user->password_hash)) {
            return back()->with('error', 'Kata sandi saat ini tidak sesuai.');
        }

        $user->update([
            'password_hash' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Kata sandi berhasil diperbarui.');
    }
}
