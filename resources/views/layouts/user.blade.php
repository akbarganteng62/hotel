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

            <!-- Menu desktop -->
            <nav class="hidden md:flex items-center space-x-8 text-sm font-medium">
                <a href="{{ route('user.beranda') }}" class="{{ request()->routeIs('user.beranda') ? 'text-nusantara font-semibold border-b-2 border-nusantara pb-1' : 'text-slate-600 hover:text-nusantara' }}">Beranda</a>
                <a href="{{ route('user.cari_kamar') }}" class="{{ request()->routeIs('user.cari_kamar') ? 'text-nusantara font-semibold border-b-2 border-nusantara pb-1' : 'text-slate-600 hover:text-nusantara' }}">Kamar</a>
                <a href="{{ Route::has('user.layanan') ? route('user.layanan') : route('user.beranda') . '#layanan' }}" class="{{ request()->routeIs('user.layanan') ? 'text-nusantara font-semibold border-b-2 border-nusantara pb-1' : 'text-slate-600 hover:text-nusantara' }}">Layanan</a>
                @auth
                    <a href="{{ route('user.riwayat') }}" class="{{ request()->routeIs('user.riwayat') ? 'text-nusantara font-semibold border-b-2 border-nusantara pb-1' : 'text-slate-600 hover:text-nusantara' }}">Riwayat Reservasi</a>
                @endauth
            </nav>

            <div class="flex items-center space-x-3">
                <!-- Tombol akun (desktop) -->
                <div class="hidden md:flex items-center space-x-3">
                    @guest
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-nusantara border border-slate-300 rounded-lg hover:bg-slate-50">Masuk</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-medium text-white bg-nusantara rounded-lg hover:opacity-95">Daftar</a>
                    @else
                        <a href="{{ route('user.profil') }}" class="flex items-center space-x-2 text-sm font-medium text-slate-700 hover:text-nusantara">
                            <span class="w-8 h-8 rounded-full bg-nusantara text-white flex items-center justify-center font-bold text-xs">
                                {{ strtoupper(substr(Auth::user()->nama, 0, 2)) }}
                            </span>
                            <span>{{ Auth::user()->nama }}</span>
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 text-xs font-medium text-rose-600 border border-rose-200 rounded-lg hover:bg-rose-50">Keluar</button>
                        </form>
                    @endguest
                </div>

                <!-- Tombol hamburger (HP) -->
                <button type="button" id="btn-menu" aria-label="Buka menu" aria-expanded="false" aria-controls="menu-mobile"
                        class="md:hidden p-2 rounded-lg text-slate-700 hover:bg-slate-100">
                    <svg id="ikon-buka" class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg id="ikon-tutup" class="w-6 h-6 hidden" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>
        </div>

        <!-- Menu mobile -->
        <div id="menu-mobile" class="hidden md:hidden border-t border-slate-200 bg-white">
            <nav class="px-4 py-3 space-y-1 text-sm font-medium">
                <a href="{{ route('user.beranda') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('user.beranda') ? 'bg-emerald-50 text-nusantara font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">Beranda</a>
                <a href="{{ route('user.cari_kamar') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('user.cari_kamar') ? 'bg-emerald-50 text-nusantara font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">Kamar</a>
                <a href="{{ Route::has('user.layanan') ? route('user.layanan') : route('user.beranda') . '#layanan' }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('user.layanan') ? 'bg-emerald-50 text-nusantara font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">Layanan</a>
                @auth
                    <a href="{{ route('user.riwayat') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('user.riwayat') ? 'bg-emerald-50 text-nusantara font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">Riwayat Reservasi</a>
                    <a href="{{ route('user.profil') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('user.profil') ? 'bg-emerald-50 text-nusantara font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">Profil ({{ Auth::user()->nama }})</a>
                @endauth
            </nav>
            <div class="px-4 pb-4 pt-2 border-t border-slate-100">
                @guest
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('login') }}" class="text-center px-4 py-2.5 text-sm font-medium text-nusantara border border-slate-300 rounded-lg">Masuk</a>
                        <a href="{{ route('register') }}" class="text-center px-4 py-2.5 text-sm font-medium text-white bg-nusantara rounded-lg">Daftar</a>
                    </div>
                @else
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2.5 text-sm font-medium text-rose-600 border border-rose-200 rounded-lg hover:bg-rose-50">Keluar</button>
                    </form>
                @endguest
            </div>
        </div>
    </header>

    <script>
        (function () {
            var tombol = document.getElementById('btn-menu');
            var panel = document.getElementById('menu-mobile');
            if (!tombol || !panel) return;
            tombol.addEventListener('click', function () {
                var buka = panel.classList.toggle('hidden') === false;
                tombol.setAttribute('aria-expanded', buka ? 'true' : 'false');
                document.getElementById('ikon-buka').classList.toggle('hidden', buka);
                document.getElementById('ikon-tutup').classList.toggle('hidden', !buka);
            });
        })();
    </script>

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
