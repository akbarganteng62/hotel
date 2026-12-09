@extends('layouts.user')
@section('title', 'Layanan — Hotel Nusantara')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center mb-10">
        <span class="text-xs font-bold uppercase tracking-wider text-gold">Kenyamanan Ekstra</span>
        <h1 class="font-serif-display text-3xl font-bold text-slate-900 mt-1">Layanan Tambahan</h1>
        <p class="text-slate-500 mt-2">Tambahkan layanan ini saat memesan kamar.</p>
    </div>

    @if($layanan->isEmpty())
        <p class="text-center text-slate-500">Belum ada layanan yang tersedia.</p>
    @else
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
    @endif

    <div class="text-center mt-10">
        <a href="{{ route('user.cari_kamar') }}" class="inline-block px-6 py-3 bg-nusantara text-white rounded-lg font-medium hover:opacity-95">Cari Kamar</a>
    </div>
</section>
@endsection