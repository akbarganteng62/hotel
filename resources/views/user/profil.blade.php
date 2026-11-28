@extends('layouts.user')
@section('title', 'Profil Pengguna — Hotel Nusantara')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white p-6 rounded-2xl border border-slate-200 mb-6 flex justify-between items-center">
        <div>
            <span class="text-xs font-bold uppercase text-gold">Pusat Manajemen Keanggotaan</span>
            <h1 class="font-serif-display text-2xl font-bold text-slate-900 mt-1">Pengaturan Akun & Profil Tamu</h1>
        </div>
        <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 px-3 py-1 rounded-full text-xs font-semibold">
            ✓ Tervalidasi Resmi ({{ $totalMenginap }}x Menginap)
        </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Informasi Data Diri (Layar U10) -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200">
            <h3 class="font-bold text-slate-900 mb-4">Informasi Data Diri</h3>
            <form action="{{ route('user.profil.update') }}" method="POST" class="space-y-4 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ $user->nama }}" required class="w-full border border-slate-300 rounded-lg px-3.5 py-2">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Alamat Email (Read-only)</label>
                    <input type="email" value="{{ $user->email }}" disabled class="w-full bg-slate-100 border border-slate-200 rounded-lg px-3.5 py-2 text-slate-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Nomor WhatsApp / Telepon</label>
                    <input type="text" name="no_telepon" value="{{ $user->no_telepon }}" required class="w-full border border-slate-300 rounded-lg px-3.5 py-2">
                </div>
                <button type="submit" class="px-5 py-2.5 bg-nusantara text-white text-xs font-semibold rounded-lg">Simpan Perubahan Data</button>
            </form>
        </div>

        <!-- Keamanan & Ubah Kata Sandi -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200">
            <h3 class="font-bold text-slate-900 mb-4">Keamanan & Ubah Kata Sandi</h3>
            <form action="{{ route('user.profil.password') }}" method="POST" class="space-y-4 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Kata Sandi Saat Ini</label>
                    <input type="password" name="current_password" required class="w-full border border-slate-300 rounded-lg px-3.5 py-2">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Kata Sandi Baru (Min. 8 Karakter)</label>
                    <input type="password" name="password" required class="w-full border border-slate-300 rounded-lg px-3.5 py-2">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation" required class="w-full border border-slate-300 rounded-lg px-3.5 py-2">
                </div>
                <button type="submit" class="px-5 py-2.5 bg-amber-500 text-slate-900 text-xs font-semibold rounded-lg">Perbarui Kata Sandi</button>
            </form>
        </div>
    </div>
</div>
@endsection
