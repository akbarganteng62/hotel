@extends('layouts.admin')
@section('title', 'Dashboard Operasional — Admin Portal')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Dashboard Operasional</h1>
    <p class="text-xs text-slate-500">Ringkasan performa okupansi, reservasi tamu, dan verifikasi transfer manual</p>
</div>

<!-- 4 KPI Cards (Layar A1) -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white p-6 rounded-2xl border border-slate-200">
        <span class="text-xs font-bold text-slate-400 uppercase">Reservasi Hari Ini</span>
        <div class="text-3xl font-bold text-slate-900 mt-2">{{ $reservasiHariIni }}</div>
        <span class="text-xs text-emerald-600 mt-1 block">Pemesanan baru masuk</span>
    </div>
    <div class="bg-white p-6 rounded-2xl border border-slate-200">
        <span class="text-xs font-bold text-slate-400 uppercase">Okupansi Kamar</span>
        <div class="text-3xl font-bold text-slate-900 mt-2">{{ $ringkasan['okupansi_persen'] }}%</div>
        <span class="text-xs text-slate-500 mt-1 block">{{ $ringkasan['kamar_terisi'] }} / {{ $ringkasan['total_kamar_aktif'] }} Kamar Terisi</span>
    </div>
    <div class="bg-white p-6 rounded-2xl border border-slate-200">
        <span class="text-xs font-bold text-slate-400 uppercase">Menunggu Verifikasi</span>
        <div class="text-3xl font-bold text-amber-600 mt-2">{{ $ringkasan['menunggu_verifikasi'] }} Antrean</div>
        <a href="{{ route('admin.verifikasi') }}" class="text-xs text-nusantara font-semibold mt-1 inline-block hover:underline">Periksa Antrean →</a>
    </div>
    <div class="bg-white p-6 rounded-2xl border border-slate-200">
        <span class="text-xs font-bold text-slate-400 uppercase">Pendapatan Bulan Ini</span>
        <div class="text-2xl font-bold text-nusantara mt-2">Rp{{ number_format($ringkasan['pendapatan_tervalidasi'], 0, ',', '.') }}</div>
        <span class="text-xs text-slate-500 mt-1 block">Transaksi terkonfirmasi</span>
    </div>
</div>

<!-- Antrean Verifikasi & Reservasi Terbaru -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white p-6 rounded-2xl border border-slate-200">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold text-slate-900">Antrean Verifikasi Pembayaran</h3>
            <a href="{{ route('admin.verifikasi') }}" class="text-xs text-nusantara font-semibold hover:underline">Buka Modul →</a>
        </div>
        <div class="space-y-3">
            @forelse($antreanVerifikasi as $pay)
            <div class="p-3 bg-slate-50 rounded-xl flex justify-between items-center text-xs">
                <div>
                    <div class="font-bold text-slate-800">{{ $pay->reservasi->kode_reservasi }} — {{ $pay->nama_pengirim }}</div>
                    <div class="text-slate-500">Ke {{ $pay->rekening->nama_bank }} • {{ $pay->created_at->format('d-m-Y H:i') }}</div>
                </div>
                <div class="font-bold text-nusantara">Rp{{ number_format($pay->jumlah_transfer, 0, ',', '.') }}</div>
            </div>
            @empty
            <p class="text-xs text-slate-500">Tidak ada antrean bukti transfer menunggu verifikasi.</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl border border-slate-200">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold text-slate-900">Reservasi Terbaru</h3>
            <a href="{{ route('admin.reservasi') }}" class="text-xs text-nusantara font-semibold hover:underline">Lihat Semua →</a>
        </div>
        <div class="space-y-3">
            @forelse($reservasiTerbaru as $res)
            <div class="p-3 bg-slate-50 rounded-xl flex justify-between items-center text-xs">
                <div>
                    <div class="font-bold text-slate-800">{{ $res->kode_reservasi }} — {{ $res->pengguna->nama }}</div>
                    <div class="text-slate-500">{{ $res->kamar->tipeKamar->nama_tipe }} #{{ $res->kamar->nomor_kamar }} ({{ $res->tgl_checkin->format('d/m') }} - {{ $res->tgl_checkout->format('d/m') }})</div>
                </div>
                <span class="px-2 py-0.5 rounded-full font-semibold bg-emerald-100 text-emerald-800 uppercase">{{ $res->status }}</span>
            </div>
            @empty
            <p class="text-xs text-slate-500">Belum ada reservasi.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
