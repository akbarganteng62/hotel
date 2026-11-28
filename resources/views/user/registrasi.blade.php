@extends('layouts.user')
@section('title', 'Buat Akun Baru — Hotel Nusantara')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden grid grid-cols-1 md:grid-cols-5">
        <div class="md:col-span-2 text-white p-8 flex flex-col justify-between bg-cover bg-center"
             style="background-image: linear-gradient(rgba(0,0,0,0.35), rgba(0,0,0,0.35)), url('{{ asset('images/authlgn.jpg') }}');">
            <div>
                <span class="text-xs uppercase tracking-wider text-amber-300 font-semibold">Portal Keanggotaan</span>
                <h2 class="font-serif-display text-2xl font-bold mt-3">Kenyamanan Nusantara Menanti Anda</h2>
                <p class="text-emerald-100 text-xs mt-3 leading-relaxed">Daftar sekarang untuk menikmati kemudahan reservasi kamar dan layanan eksklusif.</p>
            </div>
            <ul class="space-y-2 text-xs text-emerald-100 mt-8">
                <li>✓ Layanan Concierge Personal 24 Jam</li>
                <li>✓ Jaminan Tarif Terbaik Setiap Reservasi</li>
                <li>✓ Pantau Status Pembayaran Real-time</li>
            </ul>
        </div>

        <div class="md:col-span-3 p-8">
            <h1 class="font-serif-display text-2xl font-bold text-slate-900">Buat Akun Baru</h1>
            <p class="text-slate-500 text-xs mt-1 mb-6">Lengkapi data diri Anda untuk memulai</p>

            <form action="{{ route('register.post') }}" method="POST" class="space-y-4 text-sm">
                @csrf
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Budi Santoso" required class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="budi.santoso@email.com" required class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">No. Telepon / WhatsApp</label>
                    <input type="text" name="no_telepon" value="{{ old('no_telepon') }}" placeholder="0812-3456-7890" required class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Kata Sandi</label>
                    <input type="password" name="password" placeholder="Minimal 8 karakter" required class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" placeholder="Ulangi kata sandi Anda" required class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5">
                </div>

                <button type="submit" class="w-full bg-nusantara text-white font-semibold py-3 rounded-lg hover:opacity-95">
                    Daftar Sekarang →
                </button>
            </form>

            <p class="text-center text-xs text-slate-500 mt-6">
                Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-nusantara hover:underline">Masuk</a>
            </p>
        </div>
    </div>
</div>
@endsection
