@extends('layouts.admin')
@section('title', 'Dashboard Operasional — Admin Portal')

@section('content')
@php
    $badge = [
        'menunggu_pembayaran' => ['Menunggu Bayar', 'bg-amber-100 text-amber-800'],
        'terkonfirmasi'       => ['Terkonfirmasi', 'bg-emerald-100 text-emerald-800'],
        'check_in'            => ['Check-in', 'bg-blue-100 text-blue-800'],
        'check_out'           => ['Check-out', 'bg-slate-100 text-slate-700'],
        'batal'               => ['Batal', 'bg-red-100 text-red-700'],
    ];
    $warna = [
        'terkonfirmasi'       => '#2E7D32',
        'menunggu_pembayaran' => '#F59E0B',
        'check_in'            => '#2563EB',
        'check_out'           => '#94A3B8',
        'batal'               => '#DC2626',
    ];
    $namaStatus = [
        'terkonfirmasi'       => 'Terkonfirmasi',
        'menunggu_pembayaran' => 'Menunggu',
        'check_in'            => 'Check-in',
        'check_out'           => 'Check-out',
        'batal'               => 'Batal / Void',
    ];

    // Gradien donat dari jumlah per status
    $stops = [];
    $acc = 0;
    foreach ($warna as $st => $hex) {
        $n = $statusCount[$st] ?? 0;
        if ($totalReservasi > 0 && $n > 0) {
            $dari = round($acc, 2);
            $acc += ($n / $totalReservasi) * 100;
            $sampai = round($acc, 2);
            $stops[] = $hex . ' ' . $dari . '% ' . $sampai . '%';
        }
    }
    $donat = $stops ? 'conic-gradient(' . implode(', ', $stops) . ')' : 'conic-gradient(#E2E8F0 0% 100%)';
    $pendapatan = $ringkasan['pendapatan_tervalidasi'];
@endphp

<!-- Judul halaman -->
<div class="flex flex-wrap items-start justify-between gap-4 mb-8">
    <div>
        <div class="text-[11px] font-semibold tracking-wider text-emerald-800 uppercase">
            Portal Manajemen Utama <span class="text-slate-400 normal-case">/ Ikhtisar Resepsionis &amp; Keuangan</span>
        </div>
        <h1 class="font-serif-display text-4xl font-bold text-slate-900 mt-2">Dashboard Operasional</h1>
        <p class="text-sm text-slate-500 mt-2 max-w-md">Ringkasan performa okupansi, reservasi tamu, dan verifikasi transfer manual</p>
    </div>
    <div class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm font-medium text-slate-700">
        <x-icon name="calendar" size="w-4 h-4" />
        Hari ini: {{ now('Asia/Jakarta')->locale('id')->translatedFormat('d M Y') }}
    </div>
</div>

<!-- 4 kartu ringkasan -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">
    <!-- Reservasi hari ini -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <div class="flex items-start justify-between">
            <span class="text-[11px] font-semibold tracking-wider text-slate-500 uppercase">Reservasi hari ini</span>
            <span class="w-9 h-9 rounded-lg bg-sky-50 text-sky-700 flex items-center justify-center"><x-icon name="calendar" /></span>
        </div>
        <div class="font-serif-display text-5xl font-bold text-slate-900 mt-3">{{ $reservasiHariIni }}</div>
        <div class="flex items-center gap-2 mt-6 text-xs text-slate-500">
            @if(!is_null($selisihKemarin))
                <span class="px-2 py-1 rounded-md font-semibold {{ $selisihKemarin >= 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                    {{ $selisihKemarin >= 0 ? '+' : '' }}{{ $selisihKemarin }}%
                </span>
                dibanding kemarin ({{ $reservasiKemarin }})
            @else
                Belum ada data kemarin
            @endif
        </div>
    </div>

    <!-- Okupansi -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <div class="flex items-start justify-between">
            <span class="text-[11px] font-semibold tracking-wider text-slate-500 uppercase">Okupansi kamar</span>
            <span class="w-9 h-9 rounded-lg bg-sky-50 text-sky-700 flex items-center justify-center"><x-icon name="bed" /></span>
        </div>
        <div class="flex items-end justify-between mt-3">
            <div class="font-serif-display text-5xl font-bold text-slate-900">{{ $ringkasan['okupansi_persen'] }}%</div>
            <div class="text-xs text-slate-500 pb-1">{{ $ringkasan['kamar_terisi'] }} / {{ $ringkasan['total_kamar_aktif'] }} Terisi</div>
        </div>
        <div class="h-2 rounded-full bg-slate-100 mt-4 overflow-hidden">
            <div class="h-full rounded-full bg-sidebar" style="width: {{ min(100, $ringkasan['okupansi_persen']) }}%"></div>
        </div>
        <div class="text-xs text-slate-500 mt-3">Tersedia {{ $kamarTersedia }} Kamar</div>
    </div>

    <!-- Menunggu verifikasi -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <div class="flex items-start justify-between">
            <span class="text-[11px] font-semibold tracking-wider text-slate-500 uppercase">Menunggu verifikasi</span>
            <span class="w-9 h-9 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center"><x-icon name="clipboard" /></span>
        </div>
        <div class="mt-3 flex items-baseline gap-2">
            <span class="font-serif-display text-5xl font-bold text-amber-500">{{ $ringkasan['menunggu_verifikasi'] }}</span>
            <span class="text-slate-500">Antrean</span>
        </div>
        <p class="text-xs text-slate-500 mt-3">Perlu pengecekan mutasi manual</p>
        <a href="{{ route('admin.verifikasi') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-nusantara mt-2 hover:underline">
            Periksa antrean <x-icon name="arrow-right" size="w-3.5 h-3.5" />
        </a>
    </div>

    <!-- Pendapatan bulan ini -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <div class="flex items-start justify-between">
            <span class="text-[11px] font-semibold tracking-wider text-slate-500 uppercase">Pendapatan bulan ini</span>
            <span class="w-9 h-9 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center"><x-icon name="banknote" /></span>
        </div>
        <div class="font-serif-display text-3xl font-bold text-slate-900 mt-4">Rp{{ number_format($pendapatan, 0, ',', '.') }}</div>
        <div class="flex items-center justify-between gap-2 mt-6 text-xs text-slate-500">
            <span>Target Rp{{ number_format($targetBulanan / 1000000, 0, ',', '.') }} Jt</span>
            <span class="px-2 py-1 rounded-md bg-amber-100 text-amber-800 font-semibold">{{ $persenTarget }}% tercapai</span>
        </div>
    </div>
</div>

<!-- Grafik pendapatan & status reservasi -->
<div class="grid grid-cols-1 lg:grid-cols-5 gap-5 mb-6">
    <div class="lg:col-span-3 bg-white rounded-2xl border border-slate-200 p-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h3 class="font-serif-display text-xl font-bold text-slate-900">Pendapatan 6 Bulan Terakhir</h3>
                <p class="text-xs text-slate-500 mt-1">Tren omzet transaksi kamar dan layanan per bulan ({{ $rentangGrafik }})</p>
            </div>
            <div class="flex items-center gap-4 text-xs text-slate-500">
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-teal-800"></span>Realisasi (Jt)</span>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-300"></span>Berjalan</span>
            </div>
        </div>

        <div class="flex items-end justify-between gap-3 h-60 mt-6">
            @foreach($grafik as $g)
                @php $tinggi = $g['total'] > 0 ? max(4, round(($g['total'] / $grafikMax) * 75)) : 1; @endphp
                <div class="flex-1 h-full flex flex-col items-center justify-end">
                    @if($g['berjalan'])
                        <span class="mb-1 px-2 py-0.5 rounded bg-amber-900 text-white text-[10px] font-semibold">Berjalan</span>
                    @endif
                    <span class="text-[11px] text-slate-500 mb-1">{{ number_format($g['total'] / 1000000, 1, ',', '.') }}Jt</span>
                    <div class="w-full max-w-[56px] rounded-t-lg {{ $g['berjalan'] ? 'bg-amber-300' : 'bg-teal-800' }}" style="height: {{ $tinggi }}%"></div>
                    <span class="mt-2 text-xs {{ $g['berjalan'] ? 'font-bold text-amber-700' : 'text-slate-500' }}">{{ $g['label'] }}</span>
                </div>
            @endforeach
        </div>

        <div class="mt-5 flex items-center justify-between rounded-xl bg-sky-50 px-4 py-3 text-sm">
            <span class="text-slate-600">Rata-rata pendapatan bulanan:</span>
            <span class="font-bold text-slate-900">Rp{{ number_format($rataRataBulanan, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6">
        <h3 class="font-serif-display text-xl font-bold text-slate-900">Status Reservasi Saat Ini</h3>
        <p class="text-xs text-slate-500 mt-1">Proporsi dari {{ $totalReservasi }} total reservasi</p>

        <div class="flex flex-wrap items-center gap-6 mt-6">
            <div class="relative w-44 h-44 shrink-0">
                <div class="w-full h-full rounded-full" style="background: {{ $donat }}"></div>
                <div class="absolute inset-5 rounded-full bg-white flex flex-col items-center justify-center">
                    <span class="font-serif-display text-3xl font-bold text-slate-900">{{ $totalReservasi }}</span>
                    <span class="text-[10px] tracking-widest text-slate-500">RESERVASI</span>
                </div>
            </div>
            <ul class="flex-1 min-w-[170px] space-y-2">
                @foreach($warna as $st => $hex)
                    @php
                        $n = $statusCount[$st] ?? 0;
                        $p = $totalReservasi > 0 ? round($n / $totalReservasi * 100) : 0;
                    @endphp
                    <li class="flex items-center justify-between rounded-lg px-3 py-2 text-xs" style="background: {{ $hex }}14">
                        <span class="flex items-center gap-2 font-medium text-slate-700">
                            <span class="w-2.5 h-2.5 rounded-full" style="background: {{ $hex }}"></span>{{ $namaStatus[$st] }}
                        </span>
                        <span class="font-bold" style="color: {{ $hex }}">{{ $p }}% ({{ $n }})</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>

<!-- Antrean verifikasi & reservasi terbaru -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <!-- Antrean verifikasi -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h3 class="font-serif-display text-xl font-bold text-slate-900">Antrean Verifikasi Pembayaran</h3>
                <p class="text-xs text-slate-500 mt-1">Bukti transfer masuk yang butuh validasi admin</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold whitespace-nowrap">{{ $ringkasan['menunggu_verifikasi'] }} perlu ditinjau</span>
        </div>

        <div class="overflow-x-auto mt-4 flex-1">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-sky-50 text-[11px] uppercase text-slate-500 text-left">
                        <th class="px-3 py-2.5 font-semibold">Kode</th>
                        <th class="px-3 py-2.5 font-semibold">Pemesan</th>
                        <th class="px-3 py-2.5 font-semibold">Nominal</th>
                        <th class="px-3 py-2.5 font-semibold">Diunggah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($antreanVerifikasi as $pay)
                        <tr>
                            <td class="px-3 py-3 font-semibold text-teal-800 whitespace-nowrap">{{ $pay->reservasi->kode_reservasi }}</td>
                            <td class="px-3 py-3">
                                <div class="font-semibold text-slate-800">{{ $pay->reservasi->pengguna->nama }}</div>
                                <div class="text-[11px] text-slate-500">{{ $pay->rekening->nama_bank }}</div>
                            </td>
                            <td class="px-3 py-3 font-semibold whitespace-nowrap">Rp{{ number_format($pay->jumlah_transfer, 0, ',', '.') }}</td>
                            <td class="px-3 py-3 text-xs text-slate-600 whitespace-nowrap">
                                <span class="inline-block w-1.5 h-1.5 rounded-full bg-amber-400 mr-1"></span>{{ $pay->created_at->format('H:i') }} WIB
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-3 py-6 text-center text-xs text-slate-500">Tidak ada bukti transfer yang menunggu verifikasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex items-center justify-between rounded-xl bg-sky-50 px-4 py-3 text-xs">
            <span class="text-slate-600">Prioritaskan verifikasi di bawah 30 menit</span>
            <a href="{{ route('admin.verifikasi') }}" class="inline-flex items-center gap-1 font-bold text-slate-800 hover:underline">
                Buka modul pembayaran <x-icon name="chevron-right" size="w-4 h-4" />
            </a>
        </div>
    </div>

    <!-- Reservasi terbaru -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h3 class="font-serif-display text-xl font-bold text-slate-900">Reservasi Terbaru</h3>
                <p class="text-xs text-slate-500 mt-1">Pembaruan data reservasi kamar terkini</p>
            </div>
            <a href="{{ route('admin.reservasi') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-slate-800 hover:underline whitespace-nowrap">
                Lihat semua <x-icon name="chevron-right" size="w-4 h-4" />
            </a>
        </div>

        <div class="overflow-x-auto mt-4 flex-1">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-sky-50 text-[11px] uppercase text-slate-500 text-left">
                        <th class="px-3 py-2.5 font-semibold">Kode</th>
                        <th class="px-3 py-2.5 font-semibold">Tamu</th>
                        <th class="px-3 py-2.5 font-semibold">Kamar</th>
                        <th class="px-3 py-2.5 font-semibold">Tanggal</th>
                        <th class="px-3 py-2.5 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($reservasiTerbaru as $res)
                        @php
                            $ci = $res->tgl_checkin->copy()->locale('id');
                            $co = $res->tgl_checkout->copy()->locale('id');
                            $rentang = $ci->format('Y-m') === $co->format('Y-m')
                                ? $ci->format('j') . '–' . $co->translatedFormat('j M Y')
                                : $ci->translatedFormat('j M') . '–' . $co->translatedFormat('j M Y');
                            $b = $badge[$res->status] ?? [$res->status, 'bg-slate-100 text-slate-700'];
                        @endphp
                        <tr>
                            <td class="px-3 py-3 font-semibold text-teal-800 whitespace-nowrap">{{ $res->kode_reservasi }}</td>
                            <td class="px-3 py-3 font-semibold text-slate-800">{{ $res->pengguna->nama }}</td>
                            <td class="px-3 py-3 whitespace-nowrap">
                                <span class="px-2 py-1 rounded bg-sky-50 text-xs text-slate-700">{{ str_replace(' Room', '', $res->kamar->tipeKamar->nama_tipe) }} {{ $res->kamar->nomor_kamar }}</span>
                            </td>
                            <td class="px-3 py-3 text-xs text-slate-600 whitespace-nowrap">{{ $rentang }}</td>
                            <td class="px-3 py-3 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $b[1] }}">{{ $b[0] }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-3 py-6 text-center text-xs text-slate-500">Belum ada reservasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex items-center justify-between rounded-xl bg-sky-50 px-4 py-3 text-xs">
            <span class="text-slate-600">Menampilkan {{ $reservasiTerbaru->count() }} dari {{ $totalReservasi }} reservasi</span>
            <a href="{{ route('admin.reservasi') }}" class="inline-flex items-center gap-1 font-bold text-slate-800 hover:underline">
                Buka kelola reservasi <x-icon name="chevron-right" size="w-4 h-4" />
            </a>
        </div>
    </div>
</div>
@endsection