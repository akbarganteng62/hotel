@extends('layouts.user')
@section('title', 'Hasil Pencarian Kamar — Hotel Nusantara')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Parameter Menginap -->
    <div class="bg-white p-4 rounded-xl border border-slate-200 mb-8 flex flex-wrap items-center justify-between gap-4">
        <div class="text-sm">
            <span class="text-xs font-bold text-slate-400 uppercase block">Parameter Menginap</span>
            <span class="font-bold text-slate-800">{{ \Carbon\Carbon::parse($checkin)->format('d-m-Y') }} s/d {{ \Carbon\Carbon::parse($checkout)->format('d-m-Y') }}</span>
            <span class="text-slate-500">({{ $malam }} Malam • {{ $jumlahTamu }} Tamu)</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Sidebar Filter (Layar U4) -->
        <aside class="bg-white p-6 rounded-2xl border border-slate-200 h-fit">
            <h3 class="font-bold text-slate-900 mb-4">Filter Pencarian</h3>
            <form action="{{ route('user.cari_kamar') }}" method="GET" class="space-y-4 text-sm">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Check-in</label>
                    <input type="date" name="tgl_checkin" value="{{ $checkin }}" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Check-out</label>
                    <input type="date" name="tgl_checkout" value="{{ $checkout }}" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Jumlah Tamu</label>
                    <input type="number" name="jumlah_tamu" value="{{ $jumlahTamu }}" min="1" max="6" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Tipe Kamar</label>
                    <select name="id_tipe" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-xs">
                        <option value="">Semua Tipe</option>
                        @foreach($semuaTipe as $t)
                            <option value="{{ $t->id_tipe }}" {{ $idTipe == $t->id_tipe ? 'selected' : '' }}>{{ $t->nama_tipe }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Maksimal Harga / Malam</label>
                    <input type="number" name="max_harga" value="{{ $maxHarga }}" placeholder="Contoh: 1000000" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-xs">
                </div>
                <button type="submit" class="w-full bg-nusantara text-white font-semibold py-2.5 rounded-lg text-xs">Terapkan Filter</button>
            </form>
        </aside>

        <!-- Daftar Kamar Tersedia -->
        <div class="lg:col-span-3 space-y-6">
            <div class="text-sm font-semibold text-slate-700">
                ● {{ $kamarTersedia->count() }} kamar tersedia untuk tanggal yang Anda pilih
            </div>

            @forelse($kamarTersedia as $kmr)
                      <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col md:flex-row">
                        <div class="md:w-64 h-48 md:h-auto shrink-0 bg-slate-200 relative">
                            @if($kmr->tipeKamar->fotoKamar->isNotEmpty())
                                <img src="{{ asset($kmr->tipeKamar->fotoKamar->first()->path_foto) }}"
                                    alt="{{ $kmr->tipeKamar->nama_tipe }}"
                                    class="w-full h-full object-cover absolute inset-0">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm">Foto {{ $kmr->tipeKamar->nama_tipe }}</div>
                            @endif
                        </div>
                        <div class="flex-1 p-6 flex flex-col md:flex-row justify-between gap-6">
                        <div class="flex-1">
                    <div class="flex items-center space-x-2 text-xs">
                        <span class="bg-amber-100 text-amber-800 font-semibold px-2.5 py-0.5 rounded">Kamar {{ $kmr->nomor_kamar }} • Lantai {{ $kmr->lantai }}</span>
                        <span class="text-slate-500">Maks {{ $kmr->tipeKamar->kapasitas }} tamu</span>
                    </div>
                    <h3 class="font-serif-display text-2xl font-bold text-slate-900 mt-2">{{ $kmr->tipeKamar->nama_tipe }}</h3>
                    <p class="text-slate-500 text-xs mt-1">{{ $kmr->tipeKamar->deskripsi }}</p>

                    <div class="flex flex-wrap gap-1.5 mt-4">
                        @foreach($kmr->tipeKamar->fasilitas as $fas)
                            <span class="text-xs bg-slate-100 text-slate-700 px-2.5 py-1 rounded-md">{{ $fas->nama_fasilitas }}</span>
                        @endforeach
                    </div>
                </div>

                <div class="md:w-56 flex flex-col justify-between items-end border-t md:border-t-0 md:border-l border-slate-100 pt-4 md:pt-0 md:pl-6">
                    <div class="text-right">
                        <span class="text-xs text-slate-400">Mulai dari</span>
                        <div class="text-xl font-bold text-nusantara">Rp{{ number_format($kmr->tipeKamar->harga_per_malam, 0, ',', '.') }}<span class="text-xs font-normal text-slate-400">/malam</span></div>
                        <div class="text-xs text-slate-500 mt-1">Total {{ $malam }} malam: <strong>Rp{{ number_format($kmr->tipeKamar->harga_per_malam * $malam, 0, ',', '.') }}</strong></div>
                    </div>

                    <div class="flex space-x-2 w-full mt-4">
                        <a href="{{ route('user.detail_kamar', ['id' => $kmr->id_kamar, 'tgl_checkin' => $checkin, 'tgl_checkout' => $checkout, 'jumlah_tamu' => $jumlahTamu]) }}" class="flex-1 text-center py-2 px-3 border border-slate-300 rounded-lg text-xs font-semibold hover:bg-slate-50">
                            Lihat Detail
                        </a>
                        <a href="{{ route('user.reservasi.create', ['id_kamar' => $kmr->id_kamar, 'tgl_checkin' => $checkin, 'tgl_checkout' => $checkout, 'jumlah_tamu' => $jumlahTamu]) }}" class="flex-1 text-center py-2 px-3 bg-nusantara text-white rounded-lg text-xs font-semibold hover:opacity-95">
                            Pesan Sekarang
                        </a>
                    </div>
                 </div>
                </div>
            </div>
            @empty
            <div class="bg-white p-12 rounded-2xl border border-slate-200 text-center">
                <h3 class="font-bold text-slate-800 text-lg">Tidak ada kamar yang cocok</h3>
                <p class="text-slate-500 text-sm mt-1">Coba ubah tanggal atau kriteria pencarian untuk menemukan ketersediaan kamar lainnya.</p>
                <a href="{{ route('user.cari_kamar') }}" class="inline-block mt-4 px-5 py-2.5 bg-nusantara text-white text-xs font-semibold rounded-lg">Reset Pencarian</a>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
