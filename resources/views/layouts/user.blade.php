<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Hotel Nusantara — Keramahan Autentik Indonesia')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.9/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8FAFC; color: #1E293B; }
        .font-serif-display { font-family: 'Playfair Display', serif; }
        .bg-nusantara { background-color: #0F4C3A; }
        .text-nusantara { color: #0F4C3A; }
        .border-nusantara { border-color: #0F4C3A; }
        .text-gold { color: #B48A3E; }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    <!-- Navbar Header -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('user.beranda') }}" class="font-serif-display text-2xl font-bold text-nusantara tracking-tight">
                Hotel Nusantara
            </a>

            <nav class="hidden md:flex items-center space-x-8 text-sm font-medium">
                <a href="{{ route('user.beranda') }}" class="{{ request()->routeIs('user.beranda') ? 'text-nusantara font-semibold border-b-2 border-nusantara pb-1' : 'text-slate-600 hover:text-nusantara' }}">Beranda</a>
                <a href="{{ route('user.cari_kamar') }}" class="{{ request()->routeIs('user.cari_kamar') ? 'text-nusantara font-semibold border-b-2 border-nusantara pb-1' : 'text-slate-600 hover:text-nusantara' }}">Kamar</a>
                <a href="{{ route('user.layanan') }}" class="{{ request()->routeIs('user.layanan') ? 'text-nusantara font-semibold border-b-2 border-nusantara pb-1' : 'text-slate-600 hover:text-nusantara' }}">Layanan</a>
                @auth
                    <a href="{{ route('user.riwayat') }}" class="{{ request()->routeIs('user.riwayat') ? 'text-nusantara font-semibold border-b-2 border-nusantara pb-1' : 'text-slate-600 hover:text-nusantara' }}">Riwayat Reservasi</a>
                @endauth
            </nav>

            <div class="flex items-center space-x-3">
                @guest
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-nusantara border border-slate-300 rounded-lg hover:bg-slate-50">Masuk</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-medium text-white bg-nusantara rounded-lg hover:opacity-95">Daftar</a>
                @else
                    <a href="{{ route('user.profil') }}" class="flex items-center space-x-2 text-sm font-medium text-slate-700 hover:text-nusantara">
                        <span class="w-8 h-8 rounded-full bg-nusantara text-white flex items-center justify-center font-bold text-xs">
                            {{ strtoupper(substr(Auth::user()->nama, 0, 2)) }}
                        </span>
                        <span class="hidden sm:inline">{{ Auth::user()->nama }}</span>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 text-xs font-medium text-rose-600 border border-rose-200 rounded-lg hover:bg-rose-50">Keluar</button>
                    </form>
                @endguest
            </div>
        </div>
    </header>

    <!-- Flash Alerts -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm flex justify-between items-center">
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-sm">
                {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-sm">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer (Sesuai Mockup Pert 6) -->
    <footer class="bg-white border-t border-slate-200 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-4 gap-8 text-sm">
            <div>
                <h3 class="font-serif-display text-xl font-bold text-nusantara mb-2">Hotel Nusantara</h3>
                <p class="text-slate-500 leading-relaxed">Keanggunan keramahtamahan Indonesia yang autentik dengan kenyamanan berkelas kontemporer.</p>
            </div>
            <div>
                <h4 class="font-semibold text-slate-800 mb-3">Kontak & Lokasi</h4>
                <p class="text-slate-500">Jl. Merdeka Kenanga No. 18, Jakarta</p>
                <p class="text-slate-500">reservasi@hotelnusantara.id</p>
                <p class="text-slate-500">+62 (21) 555-0199</p>
            </div>
            <div>
                <h4 class="font-semibold text-slate-800 mb-3">Informasi Tamu</h4>
                <ul class="space-y-1.5 text-slate-500">
                    <li>Syarat & Ketentuan</li>
                    <li>Kebijakan Privasi</li>
                    <li>Tanya Jawab (FAQ)</li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold text-slate-800 mb-3">Metode Transaksi</h4>
                <div class="p-3 bg-slate-50 rounded-lg border border-slate-200 text-xs text-slate-600">
                    <span class="font-bold text-gold block mb-1">KETENTUAN PEMBAYARAN</span>
                    Pembayaran melalui transfer bank manual dengan verifikasi admin 24 jam.
                </div>
            </div>
        </div>
        <div class="border-t border-slate-100 py-4 text-center text-xs text-slate-400">
            © 2026 Hotel Nusantara. Seluruh hak cipta dilindungi.
        </div>
    </footer>
</body>
</html>
