@extends('layouts.user')
@section('title', 'Riwayat Reservasi Anda — Hotel Nusantara')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <span class="text-xs font-bold uppercase text-gold">● Tamu Terverifikasi Nusantara</span>
        <h1 class="font-serif-display text-3xl font-bold text-slate-900 mt-1">Riwayat Reservasi Anda</h1>
        <p class="text-slate-500 text-sm">Selamat datang kembali, {{ Auth::user()->nama }}. Kelola dan pantau status pemesanan kamar Anda.</p>
    </div>

    <!-- Filter Tabs & Search (Layar U8) -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 mb-6 flex flex-wrap justify-between items-center gap-4">
        <div class="flex flex-wrap gap-2 text-xs font-semibold">
            <a href="{{ route('user.riwayat') }}" class="px-3.5 py-2 rounded-lg {{ !$statusFilter ? 'bg-nusantara text-white' : 'bg-slate-100 text-slate-600' }}">Semua</a>
            <a href="{{ route('user.riwayat', ['status' => 'menunggu_pembayaran']) }}" class="px-3.5 py-2 rounded-lg {{ $statusFilter === 'menunggu_pembayaran' ? 'bg-nusantara text-white' : 'bg-slate-100 text-slate-600' }}">Menunggu Pembayaran</a>
            <a href="{{ route('user.riwayat', ['status' => 'terkonfirmasi']) }}" class="px-3.5 py-2 rounded-lg {{ $statusFilter === 'terkonfirmasi' ? 'bg-nusantara text-white' : 'bg-slate-100 text-slate-600' }}">Terkonfirmasi</a>
            <a href="{{ route('user.riwayat', ['status' => 'check_out']) }}" class="px-3.5 py-2 rounded-lg {{ $statusFilter === 'check_out' ? 'bg-nusantara text-white' : 'bg-slate-100 text-slate-600' }}">Selesai</a>
            <a href="{{ route('user.riwayat', ['status' => 'batal']) }}" class="px-3.5 py-2 rounded-lg {{ $statusFilter === 'batal' ? 'bg-nusantara text-white' : 'bg-slate-100 text-slate-600' }}">Batal</a>
        </div>

        <form action="{{ route('user.riwayat') }}" method="GET" class="flex space-x-2">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari kode RSV-..." class="border border-slate-300 rounded-lg px-3 py-1.5 text-xs">
            <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white rounded-lg text-xs">Cari</button>
        </form>
    </div>

    <!-- List Kartu Reservasi -->
    <div class="space-y-4">
        @forelse($reservasiList as $res)
        @php $latestPay = $res->pembayaran->first(); @endphp
        <div class="bg-white p-6 rounded-2xl border border-slate-200 flex flex-col md:flex-row justify-between gap-4">
            <div>
                <div class="text-xs text-slate-400">
                    <strong>{{ $res->kode_reservasi }}</strong> • Dipesan pada {{ $res->created_at->format('d M Y') }}
                </div>
                <h3 class="font-serif-display text-xl font-bold text-slate-900 mt-1">{{ $res->kamar->tipeKamar->nama_tipe }} (Kamar {{ $res->kamar->nomor_kamar }})</h3>
                <p class="text-xs text-slate-600 mt-1">
                    {{ $res->tgl_checkin->format('d-m-Y') }} s/d {{ $res->tgl_checkout->format('d-m-Y') }} • {{ $res->jumlah_tamu }} Tamu
                </p>

                @if($latestPay && $latestPay->status === 'ditolak')
                    <div class="mt-3 p-2.5 bg-rose-50 border border-rose-200 rounded-lg text-xs text-rose-800">
                        <strong>Verifikasi Pembayaran Gagal:</strong> {{ $latestPay->riwayatVerifikasi->first()?->alasan ?? 'Bukti tidak valid' }}. Silakan unggah ulang bukti transfer.
                    </div>
                @endif
            </div>

            <div class="flex flex-col justify-between items-end">
                <div class="text-right">
                    <span class="text-xs font-bold uppercase px-2.5 py-1 rounded-full
                        {{ $res->status === 'terkonfirmasi' ? 'bg-emerald-100 text-emerald-800' : ($res->status === 'batal' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                        {{ str_replace('_', ' ', $res->status) }}
                    </span>
                    <div class="text-xs text-slate-400 mt-2">TOTAL PEMBAYARAN</div>
                    <div class="text-xl font-bold text-nusantara">Rp{{ number_format($res->total_harga, 0, ',', '.') }}</div>
                </div>

                <div class="flex space-x-2 mt-4">
                    <a href="{{ route('user.detail_reservasi', $res->kode_reservasi) }}" class="px-4 py-2 border border-slate-300 rounded-lg text-xs font-semibold hover:bg-slate-50">Lihat Detail</a>
                    @if($res->status === 'menunggu_pembayaran')
                        <a href="{{ route('user.pembayaran', $res->kode_reservasi) }}" class="px-4 py-2 bg-nusantara text-white rounded-lg text-xs font-semibold hover:opacity-95">
                            {{ $latestPay && $latestPay->status === 'ditolak' ? 'Unggah Ulang Bukti' : 'Bayar Sekarang' }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white p-12 rounded-2xl border border-slate-200 text-center text-sm text-slate-500">
            Belum ada data reservasi.
        </div>
        @endforelse
    </div>
</div>
@endsection
