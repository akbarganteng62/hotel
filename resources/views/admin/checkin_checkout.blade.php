@extends('layouts.admin')
@section('title', 'Operasional Check-in & Check-out — Admin Portal')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Operasional Check-in & Check-out</h1>
    <p class="text-xs text-slate-500">Validasi kode reservasi terkonfirmasi saat kedatangan dan kepulangan tamu</p>
</div>

<!-- Pencarian Kode Reservasi (Proses 5.1) -->
<div class="bg-white p-6 rounded-2xl border border-slate-200 mb-8">
    <form method="GET" class="flex gap-3 max-w-xl">
        <input type="text" name="kode" value="{{ $kode }}" placeholder="Masukkan Kode Reservasi (misal: RSV-20261125-001)" class="flex-1 border border-slate-300 rounded-xl px-4 py-2.5 text-sm">
        <button type="submit" class="px-6 py-2.5 bg-nusantara text-white font-semibold rounded-xl text-sm">Validasi Kode</button>
    </form>

    @if($kode && !$hasilCari)
        <div class="mt-4 p-3 bg-rose-50 text-rose-700 rounded-xl text-xs">Kode reservasi <strong>{{ $kode }}</strong> tidak ditemukan.</div>
    @elseif($hasilCari)
        <div class="mt-4 p-4 bg-emerald-50 border border-emerald-200 rounded-xl flex justify-between items-center text-sm">
            <div>
                <div class="font-bold">{{ $hasilCari->kode_reservasi }} — {{ $hasilCari->pengguna->nama }}</div>
                <div class="text-xs text-slate-600">{{ $hasilCari->kamar->tipeKamar->nama_tipe }} #{{ $hasilCari->kamar->nomor_kamar }} | Status: <strong class="uppercase">{{ $hasilCari->status }}</strong></div>
            </div>
            <div>
                @if($hasilCari->status === 'terkonfirmasi')
                    <form action="{{ route('admin.checkin.process', $hasilCari->id_reservasi) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-nusantara text-white text-xs font-semibold rounded-lg">Proses Check-in</button>
                    </form>
                @elseif($hasilCari->status === 'check_in')
                    <form action="{{ route('admin.checkout.process', $hasilCari->id_reservasi) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-amber-500 text-slate-900 text-xs font-semibold rounded-lg">Proses Check-out</button>
                    </form>
                @endif
            </div>
        </div>
    @endif
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Daftar Siap Check-in -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200">
        <h3 class="font-bold text-slate-900 mb-4">Siap Check-in (Terkonfirmasi)</h3>
        <div class="space-y-3 text-xs">
            @forelse($siapCheckin as $r)
            <div class="p-4 bg-slate-50 rounded-xl flex justify-between items-center">
                <div>
                    <div class="font-bold text-slate-800">{{ $r->kode_reservasi }} — {{ $r->pengguna->nama }}</div>
                    <div class="text-slate-500">Kamar {{ $r->kamar->nomor_kamar }} • Jadwal: {{ $r->tgl_checkin->format('d-m-Y') }}</div>
                </div>
                <form action="{{ route('admin.checkin.process', $r->id_reservasi) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 bg-nusantara text-white font-semibold rounded-lg">Check-in</button>
                </form>
            </div>
            @empty
            <p class="text-slate-400">Tidak ada tamu menunggu check-in.</p>
            @endforelse
        </div>
    </div>

    <!-- Daftar Sedang Menginap (Siap Check-out) -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200">
        <h3 class="font-bold text-slate-900 mb-4">Sedang Menginap (Check-in)</h3>
        <div class="space-y-3 text-xs">
            @forelse($sedangMenginap as $r)
            <div class="p-4 bg-slate-50 rounded-xl flex justify-between items-center">
                <div>
                    <div class="font-bold text-slate-800">{{ $r->kode_reservasi }} — {{ $r->pengguna->nama }}</div>
                    <div class="text-slate-500">Kamar {{ $r->kamar->nomor_kamar }} • Check-out: {{ $r->tgl_checkout->format('d-m-Y') }}</div>
                </div>
                <form action="{{ route('admin.checkout.process', $r->id_reservasi) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 bg-amber-500 text-slate-900 font-semibold rounded-lg">Check-out</button>
                </form>
            </div>
            @empty
            <p class="text-slate-400">Tidak ada tamu sedang menginap.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
