<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Portal — Hotel Nusantara')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F4F7F6; color: #1E293B; }
        .bg-nusantara { background-color: #0F4C3A; }
        .text-nusantara { color: #0F4C3A; }
    </style>
</head>
<body class="min-h-screen flex">
    <!-- Sidebar Admin (Sesuai Mockup A1 - A9) -->
    <aside class="w-64 bg-nusantara text-white flex flex-col justify-between shrink-0">
        <div>
            <div class="p-6 border-b border-emerald-800">
                <div class="font-bold text-lg tracking-wide">Hotel Nusantara</div>
                <div class="text-xs text-emerald-300 uppercase tracking-widest">Admin Portal</div>
            </div>

            <nav class="p-4 space-y-1 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-800 font-semibold' : 'text-emerald-100 hover:bg-emerald-800/50' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.verifikasi') }}" class="flex items-center justify-between px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.verifikasi') ? 'bg-emerald-800 font-semibold' : 'text-emerald-100 hover:bg-emerald-800/50' }}">
                    <span>Verifikasi Pembayaran</span>
                    @php $pendingPay = \App\Models\Pembayaran::where('status', 'menunggu_verifikasi')->count(); @endphp
                    @if($pendingPay > 0)
                        <span class="bg-amber-400 text-slate-900 text-xs font-bold px-2 py-0.5 rounded-full">{{ $pendingPay }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.reservasi') }}" class="flex items-center px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.reservasi') ? 'bg-emerald-800 font-semibold' : 'text-emerald-100 hover:bg-emerald-800/50' }}">
                    Kelola Reservasi
                </a>
                <a href="{{ route('admin.checkin') }}" class="flex items-center px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.checkin') ? 'bg-emerald-800 font-semibold' : 'text-emerald-100 hover:bg-emerald-800/50' }}">
                    Check-in / Check-out
                </a>
                <a href="{{ route('admin.kamar') }}" class="flex items-center px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.kamar') ? 'bg-emerald-800 font-semibold' : 'text-emerald-100 hover:bg-emerald-800/50' }}">
                    Kelola Kamar
                </a>
                <a href="{{ route('admin.layanan') }}" class="flex items-center px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.layanan') ? 'bg-emerald-800 font-semibold' : 'text-emerald-100 hover:bg-emerald-800/50' }}">
                    Layanan Tambahan
                </a>
                <a href="{{ route('admin.rekening') }}" class="flex items-center px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.rekening') ? 'bg-emerald-800 font-semibold' : 'text-emerald-100 hover:bg-emerald-800/50' }}">
                    Rekening Hotel
                </a>
                <a href="{{ route('admin.pengguna') }}" class="flex items-center px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.pengguna') ? 'bg-emerald-800 font-semibold' : 'text-emerald-100 hover:bg-emerald-800/50' }}">
                    Kelola Pengguna
                </a>
                <a href="{{ route('admin.laporan') }}" class="flex items-center px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.laporan') ? 'bg-emerald-800 font-semibold' : 'text-emerald-100 hover:bg-emerald-800/50' }}">
                    Laporan
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-emerald-800 text-xs text-emerald-200">
            <div class="flex items-center space-x-2">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                <span>Sistem Reservasi V2.4</span>
            </div>
            <div class="text-emerald-300 mt-0.5">Terhubung & Aktif</div>
        </div>
    </aside>

    <!-- Main Area -->
    <div class="flex-1 flex flex-col">
        <header class="bg-white border-b border-slate-200 h-16 px-8 flex items-center justify-between">
            <div class="text-xs text-slate-500">Portal Manajemen Utama • {{ now('Asia/Jakarta')->format('d M Y H:i') }} WIB</div>
            <div class="flex items-center space-x-4">
                <div class="text-right">
                    <div class="text-sm font-semibold text-slate-800">{{ Auth::user()->nama }}</div>
                    <div class="text-xs text-slate-500">Administrator</div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 text-xs font-medium border border-slate-300 rounded-lg hover:bg-slate-50">Keluar</button>
                </form>
            </div>
        </header>

        <main class="p-8 flex-1">
            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
