@extends('layouts.user')
@section('title', 'Beranda — Hotel Nusantara')

@section('content')
<!-- Hero Section + Search Widget (Layar U1) -->
<section class="relative text-white py-20 bg-cover bg-center"
         style="background-image: url('{{ asset('images/hr.jpeg') }}');">
    <!-- Overlay gelap lembut di atas + gradasi memudar ke putih di bagian bawah -->
    <div class="absolute inset-0 pointer-events-none"
         style="background: linear-gradient(to bottom, rgba(15, 23, 42, 0.35) 0%, rgba(15, 23, 42, 0.15) 55%, rgba(255, 255, 255, 0.55) 82%, rgba(255, 255, 255, 0.95) 100%);"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="text-xs uppercase tracking-widest text-amber-300 font-semibold">★ Keramahan Autentik Indonesia</span>
        <h1 class="font-serif-display text-4xl md:text-5xl font-bold mt-3 mb-4 drop-shadow-sm">Menginap Nyaman di Hotel Nusantara</h1>
        <p class="text-emerald-100 max-w-2xl mx-auto text-sm md:text-base drop-shadow-sm">Pengalaman menginap penuh keramahan Nusantara di jantung kota dengan fasilitas terbaik dan pelayanan istimewa.</p>

        <!-- Search Bar Box -->
        <form action="{{ route('user.cari_kamar') }}" method="GET" class="mt-10 bg-white text-slate-800 p-4 rounded-2xl shadow-xl max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-4 text-left">
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Tanggal Check-in</label>
                <input type="date" name="tgl_checkin" value="{{ now()->addDay()->format('Y-m-d') }}" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Tanggal Check-out</label>
                <input type="date" name="tgl_checkout" value="{{ now()->addDays(3)->format('Y-m-d') }}" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Jumlah Tamu</label>
                <select name="jumlah_tamu" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    <option value="1">1 Tamu</option>
                    <option value="2" selected>2 Tamu</option>
                    <option value="3">3 Tamu</option>
                    <option value="4">4 Tamu</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-nusantara text-white font-semibold py-2.5 px-4 rounded-lg hover:opacity-95 text-sm">
                    Cari Kamar
                </button>
            </div>
        </form>
    </div>
</section>

<!-- Tipe Kamar Kami -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
    <div class="flex justify-between items-end mb-8">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-gold">Pilihan Akomodasi</span>
            <h2 class="font-serif-display text-3xl font-bold text-slate-900 mt-1">Tipe Kamar Kami</h2>
        </div>
        <a href="{{ route('user.cari_kamar') }}" class="text-sm font-semibold text-nusantara hover:underline">Lihat Semua Kamar →</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach($tipeKamar as $tipe)
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition">
            <div class="h-48 bg-slate-200 relative overflow-hidden">
                    @if($tipe->fotoKamar->isNotEmpty())
                        <img src="{{ asset($tipe->fotoKamar->first()->path_foto) }}"
                            alt="{{ $tipe->nama_tipe }}"
                            class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-400">Foto {{ $tipe->nama_tipe }}</div>
                    @endif
                    <span class="absolute top-3 left-3 bg-slate-900/75 text-white text-xs px-2.5 py-1 rounded-md">Maks {{ $tipe->kapasitas }} Tamu</span>
              </div>
            <div class="p-6">
                <h3 class="font-serif-display text-xl font-bold text-slate-900">{{ $tipe->nama_tipe }}</h3>
                <p class="text-slate-500 text-xs mt-2 line-clamp-2">{{ $tipe->deskripsi }}</p>

                <div class="flex flex-wrap gap-1.5 mt-4">
                    @foreach($tipe->fasilitas->take(4) as $fas)
                        <span class="text-[11px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded">{{ $fas->nama_fasilitas }}</span>
                    @endforeach
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <div>
                        <span class="text-[11px] text-slate-400 block">MULAI DARI</span>
                        <span class="text-lg font-bold text-nusantara">Rp{{ number_format($tipe->harga_per_malam, 0, ',', '.') }}</span>
                        <span class="text-xs text-slate-400">/malam</span>
                    </div>
                    <a href="{{ route('user.cari_kamar', ['id_tipe' => $tipe->id_tipe]) }}" class="px-4 py-2 text-xs font-semibold border border-slate-300 rounded-lg hover:bg-slate-50">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- Layanan Tambahan Pilihan -->
<section id="layanan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-20">
    <div class="text-center mb-10">
        <span class="text-xs font-bold uppercase tracking-wider text-gold">Kenyamanan Ekstra</span>
        <h2 class="font-serif-display text-3xl font-bold text-slate-900 mt-1">Layanan Tambahan Pilihan</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($layanan as $srv)
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="h-40 bg-slate-200">
                @if($srv->foto)
                    <img src="{{ asset($srv->foto) }}" alt="{{ $srv->nama_layanan }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm">Foto layanan</div>
                @endif
            </div>
            <div class="p-6">
                <span class="text-xs uppercase font-bold text-nusantara bg-emerald-50 px-2.5 py-1 rounded">{{ str_replace('_', '-', $srv->jenis) }}</span>
                <h3 class="font-bold text-slate-900 mt-3">{{ $srv->nama_layanan }}</h3>
                <div class="mt-4 pt-3 border-t border-slate-100 flex justify-between items-center text-sm">
                    <span class="text-slate-400 text-xs">TARIF</span>
                    <span class="font-bold text-nusantara">Rp{{ number_format($srv->harga, 0, ',', '.') }} / {{ $srv->satuan }}</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- Cara Memesan Kamar -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-20">
    <div class="bg-white p-8 rounded-2xl border border-slate-200">
        <div class="text-center mb-8">
            <span class="text-xs font-bold uppercase tracking-wider text-gold">Mudah & Cepat</span>
            <h2 class="font-serif-display text-2xl font-bold text-slate-900 mt-1">Cara Memesan Kamar</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 text-sm">
            <div class="p-4 rounded-xl bg-slate-50">
                <span class="w-7 h-7 rounded-full bg-nusantara text-white inline-flex items-center justify-center font-bold text-xs mb-3">1</span>
                <h4 class="font-bold text-slate-800">Cari Kamar</h4>
                <p class="text-slate-500 text-xs mt-1">Pilih tanggal menginap & tipe kamar sesuai kebutuhan Anda.</p>
            </div>
            <div class="p-4 rounded-xl bg-slate-50">
                <span class="w-7 h-7 rounded-full bg-nusantara text-white inline-flex items-center justify-center font-bold text-xs mb-3">2</span>
                <h4 class="font-bold text-slate-800">Pesan & Layanan</h4>
                <p class="text-slate-500 text-xs mt-1">Isi data reservasi & pilih layanan tambahan seperti sarapan atau laundry.</p>
            </div>
            <div class="p-4 rounded-xl bg-slate-50">
                <span class="w-7 h-7 rounded-full bg-nusantara text-white inline-flex items-center justify-center font-bold text-xs mb-3">3</span>
                <h4 class="font-bold text-slate-800">Transfer & Unggah Bukti</h4>
                <p class="text-slate-500 text-xs mt-1">Transfer manual ke rekening resmi hotel & unggah foto struk pembayaran.</p>
            </div>
            <div class="p-4 rounded-xl bg-slate-50">
                <span class="w-7 h-7 rounded-full bg-nusantara text-white inline-flex items-center justify-center font-bold text-xs mb-3">4</span>
                <h4 class="font-bold text-slate-800">Konfirmasi Resmi</h4>
                <p class="text-slate-500 text-xs mt-1">Admin memverifikasi mutasi dan reservasi Anda terkonfirmasi untuk check-in.</p>
            </div>
        </div>
    </div>
</section>
@endsection
