@extends('layouts.admin')
@section('title', 'Kelola Data Reservasi — Admin Portal')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Kelola Data Reservasi</h1>
        <p class="text-xs text-slate-500">Manajemen daftar reservasi tamu, status pembayaran manual, dan pembatalan</p>
    </div>
    <a href="{{ route('admin.laporan.export') }}" class="px-4 py-2 bg-nusantara text-white text-xs font-semibold rounded-lg">Ekspor Data (CSV)</a>
</div>

<!-- Filter Bar (Layar A3) -->
<form method="GET" class="bg-white p-4 rounded-xl border border-slate-200 mb-6 flex flex-wrap gap-3 text-xs">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode reservasi atau nama tamu..." class="border border-slate-300 rounded-lg px-3 py-2 flex-1">
    <select name="status" class="border border-slate-300 rounded-lg px-3 py-2">
        <option value="">Semua Status</option>
        <option value="menunggu_pembayaran" {{ request('status') == 'menunggu_pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
        <option value="terkonfirmasi" {{ request('status') == 'terkonfirmasi' ? 'selected' : '' }}>Terkonfirmasi</option>
        <option value="check_in" {{ request('status') == 'check_in' ? 'selected' : '' }}>Check-in</option>
        <option value="check_out" {{ request('status') == 'check_out' ? 'selected' : '' }}>Check-out</option>
        <option value="batal" {{ request('status') == 'batal' ? 'selected' : '' }}>Batal</option>
    </select>
    <button type="submit" class="px-4 py-2 bg-slate-800 text-white font-semibold rounded-lg">Filter</button>
</form>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <table class="w-full text-left text-xs">
        <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase">
            <tr>
                <th class="p-4">Kode Reservasi</th>
                <th class="p-4">Tamu</th>
                <th class="p-4">Kamar</th>
                <th class="p-4">Check-in / Out</th>
                <th class="p-4">Total Tagihan</th>
                <th class="p-4">Status</th>
                <th class="p-4">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($reservasiList as $r)
            <tr>
                <td class="p-4 font-bold text-slate-800">{{ $r->kode_reservasi }}</td>
                <td class="p-4">
                    <div class="font-semibold">{{ $r->pengguna->nama }}</div>
                    <div class="text-slate-400">{{ $r->pengguna->no_telepon }}</div>
                </td>
                <td class="p-4">{{ $r->kamar->tipeKamar->nama_tipe }} #{{ $r->kamar->nomor_kamar }}</td>
                <td class="p-4">{{ $r->tgl_checkin->format('d-m-Y') }} s/d {{ $r->tgl_checkout->format('d-m-Y') }}</td>
                <td class="p-4 font-bold text-nusantara">Rp{{ number_format($r->total_harga, 0, ',', '.') }}</td>
                <td class="p-4">
                    <span class="px-2.5 py-1 rounded-full font-semibold uppercase bg-slate-100">{{ str_replace('_', ' ', $r->status) }}</span>
                </td>
                <td class="p-4">
                    @if(in_array($r->status, ['menunggu_pembayaran', 'terkonfirmasi']))
                    <form action="{{ route('admin.reservasi.cancel', $r->id_reservasi) }}" method="POST" onsubmit="return confirm('Batalkan reservasi ini?');">
                        @csrf
                        <button type="submit" class="text-rose-600 font-semibold hover:underline">Batalkan</button>
                    </form>
                    @else
                        <span class="text-slate-400">-</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-4">{{ $reservasiList->links() }}</div>
</div>
@endsection
