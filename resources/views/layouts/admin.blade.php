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
        .font-serif-display { font-family: 'Playfair Display', serif; }
        .bg-nusantara { background-color: #0F4C3A; }
        .text-nusantara { color: #0F4C3A; }
        .bg-sidebar { background-color: #155A54; }
    </style>
</head>
<body class="min-h-screen flex">
    @php
        $menu = [
            ['admin.dashboard', 'Dashboard', 'dashboard'],
            ['admin.verifikasi', 'Verifikasi Pembayaran', 'receipt'],
            ['admin.reservasi', 'Kelola Reservasi', 'calendar-check'],
            ['admin.checkin', 'Check-in / Check-out', 'swap'],
            ['admin.kamar', 'Kelola Kamar', 'bed'],
            ['admin.layanan', 'Layanan Tambahan', 'gem'],
            ['admin.rekening', 'Rekening Hotel', 'landmark'],
            ['admin.pengguna', 'Kelola Pengguna', 'users'],
            ['admin.laporan', 'Laporan', 'chart'],
        ];
        $pendingPay = \App\Models\Pembayaran::where('status', 'menunggu_verifikasi')->count();
    @endphp

    <!-- Sidebar Admin -->
    <aside class="w-64 bg-sidebar text-white flex flex-col justify-between shrink-0 sticky top-0 h-screen">
        <div>
            <div class="px-6 py-6 flex items-center gap-3 border-b border-white/10">
                <span class="w-10 h-10 rounded-xl bg-amber-400 text-emerald-950 flex items-center justify-center">
                    <x-icon name="hotel" />
                </span>
                <div>
                    <div class="font-serif-display font-bold text-lg leading-tight">Hotel Nusantara</div>
                    <div class="text-[10px] text-amber-300 uppercase tracking-widest">Admin Portal</div>
                </div>
            </div>

            <nav class="p-4 space-y-1 text-sm">
                @foreach($menu as $m)
                    @php $aktif = request()->routeIs($m[0] . '*'); @endphp
                    <a href="{{ route($m[0]) }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ $aktif ? 'bg-black/25 font-semibold text-white' : 'text-emerald-50/80 hover:bg-white/10' }}">
                        <x-icon :name="$m[2]" size="w-[18px] h-[18px]" />
                        <span class="flex-1">{{ $m[1] }}</span>
                        @if($m[0] === 'admin.verifikasi' && $pendingPay > 0)
                            <span class="bg-amber-400 text-slate-900 text-xs font-bold px-2 py-0.5 rounded-full">{{ $pendingPay }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="p-4">
            <div class="flex items-center gap-3 rounded-xl bg-black/20 px-4 py-3">
                <span class="text-amber-300"><x-icon name="check-circle" /></span>
                <div class="text-xs">
                    <div class="font-semibold text-white">Sistem Reservasi V2.4</div>
                    <div class="text-emerald-200">Terhubung &amp; Aktif</div>
                </div>
            </div>
        </div>
    </aside>

    <!-- Area Utama -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-slate-200 h-16 px-8 flex items-center justify-between">
            <div class="text-xs text-slate-500">{{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, d M Y') }} • {{ now('Asia/Jakarta')->format('H:i') }} WIB</div>
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.verifikasi') }}" class="relative text-slate-500 hover:text-nusantara" title="Antrean verifikasi">
                    <x-icon name="bell" />
                    @if($pendingPay > 0)
                        <span class="absolute -top-0.5 -right-0.5 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white"></span>
                    @endif
                </a>
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-full bg-sidebar text-white flex items-center justify-center"><x-icon name="user" size="w-4 h-4" /></span>
                    <div class="leading-tight">
                        <div class="text-sm font-semibold text-slate-800">{{ Auth::user()->nama }}</div>
                        <div class="text-xs font-medium text-amber-600">Administrator</div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 px-3 py-1.5 text-xs font-medium border border-slate-300 rounded-lg hover:bg-slate-50">
                        <x-icon name="logout" size="w-4 h-4" /> Keluar
                    </button>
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