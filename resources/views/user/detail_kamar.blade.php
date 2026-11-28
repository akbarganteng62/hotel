@extends('layouts.user')
@section('title', $kamar->tipeKamar->nama_tipe . ' — Hotel Nusantara')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Informasi & Fasilitas Kamar (Layar U5) -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200">
              @php $fotos = $kamar->tipeKamar->fotoKamar; @endphp
                 @if($fotos->isNotEmpty())
                     <div class="mb-6" x-data="{ aktif: 0 }">
                      <div class="relative">
                        @foreach($fotos as $i => $foto)
                            <img src="{{ asset($foto->path_foto) }}" alt="{{ $foto->keterangan }}"
                              x-show="aktif === {{ $i }}"
                              @if($i > 0) style="display:none" @endif
                              class="w-full h-72 object-cover rounded-xl">
                        @endforeach
                         <span class="absolute bottom-3 left-3 bg-black/60 text-white text-xs px-2.5 py-1 rounded-md">
                          @foreach($fotos as $i => $foto)
                              <span x-show="aktif === {{ $i }}" @if($i > 0) style="display:none" @endif>{{ $foto->keterangan ?? 'Foto '.($i+1) }}</span>
                          @endforeach
                    </span>
                 </div>

                        @if($fotos->count() > 1)
                            <div class="grid grid-cols-4 sm:grid-cols-5 gap-3 mt-3">
                                @foreach($fotos as $i => $foto)
                                    <button type="button" @click="aktif = {{ $i }}"
                                            :class="aktif === {{ $i }} ? 'ring-2 ring-emerald-700' : 'opacity-70 hover:opacity-100'"
                                            class="rounded-lg overflow-hidden">
                                        <img src="{{ asset($foto->path_foto) }}" alt="{{ $foto->keterangan }}" class="w-full h-16 object-cover">
                                        <span class="block text-[10px] text-slate-600 py-1 truncate px-1">{{ $foto->keterangan ?? 'Foto '.($i+1) }}</span>
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    @else
                    <div class="h-64 bg-slate-200 rounded-xl flex items-center justify-center text-slate-500 mb-6">
                        Galeri Foto {{ $kamar->tipeKamar->nama_tipe }} (Unit #{{ $kamar->nomor_kamar }})
                    </div>
                @endif
                <span class="text-xs font-bold uppercase text-gold">★ Favorit Tamu • Lantai {{ $kamar->lantai }}</span>
                <h1 class="font-serif-display text-3xl font-bold text-slate-900 mt-1">{{ $kamar->tipeKamar->nama_tipe }} — Kamar {{ $kamar->nomor_kamar }}</h1>
                <p class="text-slate-600 text-sm mt-3 leading-relaxed">{{ $kamar->tipeKamar->deskripsi }}</p>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-6 pt-6 border-t border-slate-100 text-xs">
                    <div class="p-3 bg-slate-50 rounded-xl">
                        <span class="text-slate-400 block">Kapasitas Tamu</span>
                        <strong class="text-slate-800 text-sm">Maksimal {{ $kamar->tipeKamar->kapasitas }} Tamu</strong>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl">
                        <span class="text-slate-400 block">Lokasi Unit</span>
                        <strong class="text-slate-800 text-sm">Lantai {{ $kamar->lantai }} • No. {{ $kamar->nomor_kamar }}</strong>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl">
                        <span class="text-slate-400 block">Check-in</span>
                        <strong class="text-slate-800 text-sm">Mulai 14.00 WIB</strong>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl">
                        <span class="text-slate-400 block">Check-out</span>
                        <strong class="text-slate-800 text-sm">Maksimal 12.00 WIB</strong>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200">
                <h3 class="font-bold text-slate-900 mb-4">Fasilitas Kamar</h3>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                    @foreach($kamar->tipeKamar->fasilitas as $fas)
                        <div class="p-3 border border-slate-200 rounded-xl font-medium text-slate-700">✓ {{ $fas->nama_fasilitas }}</div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Panel Pemesanan Kanan (Layar U5) -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 h-fit">
            <div class="flex justify-between items-baseline border-b border-slate-100 pb-4">
                <div>
                    <span class="text-xs text-slate-400 block">MULAI DARI</span>
                    <span class="text-2xl font-bold text-nusantara">Rp{{ number_format($kamar->tipeKamar->harga_per_malam, 0, ',', '.') }}</span>
                    <span class="text-xs text-slate-400">/malam</span>
                </div>
                <span class="text-xs font-semibold bg-emerald-50 text-emerald-700 px-2.5 py-1 rounded-full">● Tersedia</span>
            </div>

            <form action="{{ route('user.reservasi.create', $kamar->id_kamar) }}" method="GET" class="mt-4 space-y-4 text-sm">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Check-in</label>
                    <input type="date" name="tgl_checkin" value="{{ $checkin }}" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Check-out</label>
                    <input type="date" name="tgl_checkout" value="{{ $checkout }}" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Jumlah Tamu (Maks {{ $kamar->tipeKamar->kapasitas }})</label>
                    <input type="number" name="jumlah_tamu" value="{{ $jumlahTamu }}" min="1" max="{{ $kamar->tipeKamar->kapasitas }}" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
                </div>

                <div class="pt-4 border-t border-slate-100 flex justify-between items-center font-bold">
                    <span>Estimasi ({{ $malam }} malam)</span>
                    <span class="text-lg text-nusantara">Rp{{ number_format($kamar->tipeKamar->harga_per_malam * $malam, 0, ',', '.') }}</span>
                </div>

                <button type="submit" class="w-full bg-nusantara text-white font-semibold py-3 rounded-xl hover:opacity-95">
                    Pesan Kamar Ini →
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
