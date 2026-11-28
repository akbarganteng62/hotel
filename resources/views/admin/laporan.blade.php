@extends('layouts.admin')
@section('title', 'Laporan Rekonsiliasi & Okupansi — Admin Portal')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <span class="text-xs font-bold uppercase text-amber-600">Audit & Keuangan Hotel</span>
        <h1 class="text-2xl font-bold text-slate-900">Laporan Reservasi & Pendapatan</h1>
    </div>
    <a href="{{ route('admin.laporan.export', request()->all()) }}" class="px-4 py-2 bg-nusantara text-white text-xs font-semibold rounded-lg">
        Ekspor Excel / CSV
    </a>
</div>

<!-- Filter Parameter Laporan (Layar A9) -->
<form method="GET" class="bg-white p-4 rounded-2xl border border-slate-200 mb-6 grid grid-cols-1 md:grid-cols-5 gap-3 text-xs">
    <div>
        <label class="block text-slate-400 font-semibold mb-1">Dari Tanggal</label>
        <input type="date" name="start_date" value="{{ $laporan['periode_awal'] }}" class="w-full border border-slate-300 rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="block text-slate-400 font-semibold mb-1">Sampai Tanggal</label>
        <input type="date" name="end_date" value="{{ $laporan['periode_akhir'] }}" class="w-full border border-slate-300 rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="block text-slate-400 font-semibold mb-1">Tipe Kamar</label>
        <select name="id_tipe" class="w-full border border-slate-300 rounded-lg px-3 py-2">
            <option value="">Semua Tipe</option>
            @foreach($tipeKamar as $t)
                <option value="{{ $t->id_tipe }}" {{ request('id_tipe') == $t->id_tipe ? 'selected' : '' }}>{{ $t->nama_tipe }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-slate-400 font-semibold mb-1">Status Reservasi</label>
        <select name="status_reservasi" class="w-full border border-slate-300 rounded-lg px-3 py-2">
            <option value="">Semua Status</option>
            <option value="terkonfirmasi" {{ request('status_reservasi') == 'terkonfirmasi' ? 'selected' : '' }}>Terkonfirmasi</option>
            <option value="check_in" {{ request('status_reservasi') == 'check_in' ? 'selected' : '' }}>Check-in</option>
            <option value="check_out" {{ request('status_reservasi') == 'check_out' ? 'selected' : '' }}>Check-out</option>
        </select>
    </div>
    <div class="flex items-end">
        <button type="submit" class="w-full py-2 bg-nusantara text-white font-semibold rounded-lg">Terapkan Filter</button>
    </div>
</form>

<!-- Ringkasan Statistik -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <span class="text-xs text-slate-400 font-bold uppercase">Total Reservasi</span>
        <div class="text-2xl font-bold text-slate-900 mt-1">{{ $laporan['total_reservasi'] }} Booking</div>
    </div>
    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <span class="text-xs text-slate-400 font-bold uppercase">Pendapatan Tervalidasi</span>
        <div class="text-2xl font-bold text-nusantara mt-1">Rp{{ number_format($laporan['pendapatan_tervalidasi'], 0, ',', '.') }}</div>
    </div>
    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <span class="text-xs text-slate-400 font-bold uppercase">Rata-rata Pemesanan</span>
        <div class="text-2xl font-bold text-slate-900 mt-1">Rp{{ number_format($laporan['rata_rata_pemesanan'], 0, ',', '.') }}</div>
    </div>
    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <span class="text-xs text-slate-400 font-bold uppercase">Okupansi Saat Ini</span>
        <div class="text-2xl font-bold text-slate-900 mt-1">{{ $laporan['okupansi_persen'] }}%</div>
    </div>
</div>

<!-- Tabel Rincian Transaksi -->
<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <table class="w-full text-left text-xs">
        <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase">
            <tr>
                <th class="p-4">Kode Reservasi</th>
                <th class="p-4">Tanggal</th>
                <th class="p-4">Tamu</th>
                <th class="p-4">Kamar</th>
                <th class="p-4">Status Reservasi</th>
                <th class="p-4">Total</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($laporan['transaksi'] as $t)
            <tr>
                <td class="p-4 font-bold">{{ $t->kode_reservasi }}</td>
                <td class="p-4">{{ $t->created_at->format('d-m-Y') }}</td>
                <td class="p-4">{{ $t->pengguna->nama }}</td>
                <td class="p-4">{{ $t->kamar->tipeKamar->nama_tipe }} #{{ $t->kamar->nomor_kamar }}</td>
                <td class="p-4 uppercase font-semibold">{{ str_replace('_', ' ', $t->status) }}</td>
                <td class="p-4 font-bold text-nusantara">Rp{{ number_format($t->total_harga, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="p-8 text-center text-slate-400">Tidak ada data pada periode ini. Silakan ubah rentang tanggal atau kriteria filter.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
