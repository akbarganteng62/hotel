@extends('layouts.user')
@section('title', 'Detail Reservasi #' . $reservasi->kode_reservasi)

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white p-6 rounded-2xl border border-slate-200 mb-6 flex justify-between items-center">
        <div>
            <h1 class="font-serif-display text-2xl font-bold text-slate-900">Reservasi #{{ $reservasi->kode_reservasi }}</h1>
            <p class="text-xs text-slate-500 mt-1">Atas nama {{ $reservasi->pengguna->nama }} • Dibuat {{ $reservasi->created_at->format('d-m-Y H:i') }} WIB</p>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase bg-emerald-100 text-emerald-800">
            {{ str_replace('_', ' ', $reservasi->status) }}
        </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Detail Kamar & Layanan (Layar U9) -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 space-y-4 text-sm">
            <h3 class="font-bold text-slate-900 border-b border-slate-100 pb-2">Detail Menginap & Layanan</h3>
            <div>
                <div class="font-bold text-base">{{ $reservasi->kamar->tipeKamar->nama_tipe }} — Kamar {{ $reservasi->kamar->nomor_kamar }}</div>
                <div class="text-xs text-slate-500">Check-in: {{ $reservasi->tgl_checkin->format('d-m-Y') }} | Check-out: {{ $reservasi->tgl_checkout->format('d-m-Y') }}</div>
            </div>

            @if($reservasi->detailLayanan->count() > 0)
            <div class="pt-3 border-t border-slate-100">
                <span class="text-xs font-bold text-slate-500 block mb-2">Rincian Layanan Tambahan:</span>
                @foreach($reservasi->detailLayanan as $dl)
                    <div class="flex justify-between text-xs py-1">
                        <span>{{ $dl->layanan->nama_layanan }} ({{ $dl->jumlah }} {{ $dl->layanan->satuan }})</span>
                        <span class="font-semibold">Rp{{ number_format($dl->subtotal, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
            @endif

            <div class="pt-3 border-t border-slate-200 flex justify-between font-bold text-base">
                <span>Total Tagihan</span>
                <span class="text-nusantara">Rp{{ number_format($reservasi->total_harga, 0, ',', '.') }}</span>
            </div>

            @if(in_array($reservasi->status, ['menunggu_pembayaran', 'terkonfirmasi']))
            <form action="{{ route('user.reservasi.cancel', $reservasi->kode_reservasi) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan reservasi ini?');" class="pt-4 border-t border-slate-100">
                @csrf
                <input type="text" name="alasan_batal" placeholder="Alasan pembatalan (opsional)" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-xs mb-2">
                <button type="submit" class="w-full py-2 border border-rose-300 text-rose-600 rounded-lg text-xs font-semibold hover:bg-rose-50">
                    Batalkan Reservasi Ini
                </button>
            </form>
            @endif
        </div>

        <!-- Riwayat Unggah Bukti Pembayaran -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 space-y-4 text-sm">
            <h3 class="font-bold text-slate-900 border-b border-slate-100 pb-2">Status & Riwayat Pembayaran</h3>

            @forelse($reservasi->pembayaran as $pay)
            <div class="p-4 rounded-xl border border-slate-200 space-y-2 text-xs">
                <div class="flex justify-between">
                    <span class="font-bold">Pengirim: {{ $pay->nama_pengirim }}</span>
                    <span class="font-bold uppercase {{ $pay->status === 'diterima' ? 'text-emerald-600' : ($pay->status === 'ditolak' ? 'text-rose-600' : 'text-amber-600') }}">
                        {{ str_replace('_', ' ', $pay->status) }}
                    </span>
                </div>
                <div>Nominal Transfer: <strong>Rp{{ number_format($pay->jumlah_transfer, 0, ',', '.') }}</strong> ({{ $pay->tgl_transfer->format('d-m-Y') }})</div>
                <a href="{{ asset($pay->path_bukti) }}" target="_blank" class="inline-block text-nusantara underline font-semibold">Lihat Berkas Bukti Transfer</a>

                @if($pay->riwayatVerifikasi->first()?->alasan)
                    <div class="p-2 bg-rose-50 text-rose-700 rounded mt-1">
                        Catatan Admin: {{ $pay->riwayatVerifikasi->first()->alasan }}
                    </div>
                @endif
            </div>
            @empty
            <p class="text-xs text-slate-500">Belum ada bukti pembayaran yang diunggah.</p>
            @endforelse

            @if($reservasi->status === 'menunggu_pembayaran')
                <a href="{{ route('user.pembayaran', $reservasi->kode_reservasi) }}" class="block text-center w-full py-2.5 bg-nusantara text-white rounded-xl text-xs font-semibold">
                    Unggah Bukti Transfer
                </a>
            @endif
        </div>
    </div>
</div>
@endsection
