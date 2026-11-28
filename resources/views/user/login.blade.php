@extends('layouts.user')
@section('title', 'Masuk — Hotel Nusantara')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden grid grid-cols-1 md:grid-cols-5">
        <div class="md:col-span-2 text-white p-8 flex flex-col justify-between bg-cover bg-center"
              style="background-image: linear-gradient(rgba(0,0,0,0.35), rgba(0,0,0,0.35)), url('{{ asset('images/auth.jpg') }}');">
            <span class="text-xs uppercase tracking-widest text-amber-300">★ EST. 1928</span>
            <blockquote class="font-serif-display text-xl italic leading-relaxed my-8">
                “Keramahan hangat khas Nusantara di setiap sudut.”
            </blockquote>
            <div class="text-xs text-emerald-200">• Hotel Nusantara Signature Experience</div>
        </div>

        <div class="md:col-span-3 p-8">
            <span class="text-xs font-bold uppercase tracking-wider text-gold">Selamat Datang Kembali</span>
            <h1 class="font-serif-display text-2xl font-bold text-slate-900 mt-1">Masuk ke Hotel Nusantara</h1>
            <p class="text-slate-500 text-xs mt-1 mb-6">Silakan masukkan email dan kata sandi Anda</p>

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4 text-sm">
                @csrf
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="budi.santoso@email.com" required class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Kata Sandi</label>
                    <input type="password" name="password" placeholder="••••••••••••" required class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5">
                </div>
                <div class="flex items-center justify-between text-xs">
                    <label class="inline-flex items-center space-x-2 text-slate-600">
                        <input type="checkbox" name="remember" class="rounded border-slate-300">
                        <span>Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <button type="submit" class="w-full bg-nusantara text-white font-semibold py-3 rounded-lg hover:opacity-95">
                    Masuk →
                </button>
            </form>

            <p class="text-center text-xs text-slate-500 mt-6">
                Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-nusantara hover:underline">Daftar</a>
            </p>

            <div class="mt-6 p-3 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-600">
                <strong>Informasi Staf:</strong> Admin hotel masuk dengan akun yang sama dan akan diarahkan ke dashboard admin.
            </div>
        </div>
    </div>
</div>
@endsection
