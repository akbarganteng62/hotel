@extends('layouts.admin')
@section('title', 'Verifikasi Pembayaran Manual — Admin Portal')

@section('content')
<div class="mb-6">
    <span class="text-xs font-bold uppercase text-amber-600">Keuangan & Rekonsiliasi</span>
    <h1 class="text-2xl font-bold text-slate-900">Verifikasi Pembayaran Manual</h1>
    <p class="text-xs text-slate-500">Pengecekan bukti transfer bank tamu dan pencocokan dengan mutasi rekening hotel</p>
</div>

<!-- Tabs Status (Layar A2) -->
<div class="flex space-x-2 mb-6 text-xs font-semibold">
    <a href="{{ route('admin.verifikasi', ['status' => 'menunggu_verifikasi']) }}" class="px-4 py-2 rounded-lg {{ $statusTab === 'menunggu_verifikasi' ? 'bg-nusantara text-white' : 'bg-white border border-slate-200' }}">
        Menunggu ({{ $counts['menunggu_verifikasi'] }})
    </a>
    <a href="{{ route('admin.verifikasi', ['status' => 'diterima']) }}" class="px-4 py-2 rounded-lg {{ $statusTab === 'diterima' ? 'bg-nusantara text-white' : 'bg-white border border-slate-200' }}">
        Diterima ({{ $counts['diterima'] }})
    </a>
    <a href="{{ route('admin.verifikasi', ['status' => 'ditolak']) }}" class="px-4 py-2 rounded-lg {{ $statusTab === 'ditolak' ? 'bg-nusantara text-white' : 'bg-white border border-slate-200' }}">
        Ditolak ({{ $counts['ditolak'] }})
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Kiri: Daftar Antrean -->
    <div class="space-y-3">
        @forelse($antrean as $item)
        <a href="{{ route('admin.verifikasi', ['status' => $statusTab, 'selected' => $item->id_pembayaran]) }}"
           class="block p-4 rounded-xl border transition {{ $selectedPayment?->id_pembayaran === $item->id_pembayaran ? 'bg-emerald-50 border-nusantara' : 'bg-white border-slate-200 hover:bg-slate-50' }}">
            <div class="flex justify-between text-xs font-bold">
                <span>{{ $item->reservasi->kode_reservasi }}</span>
                <span class="uppercase text-amber-700">{{ str_replace('_', ' ', $item->status) }}</span>
            </div>
            <div class="text-sm font-semibold text-slate-800 mt-1">{{ $item->nama_pengirim }}</div>
            <div class="text-lg font-bold text-nusantara mt-1">Rp{{ number_format($item->jumlah_transfer, 0, ',', '.') }}</div>
            <div class="text-[11px] text-slate-400 mt-1">Diunggah: {{ $item->created_at->format('d-m-Y H:i') }} WIB</div>
        </a>
        @empty
        <div class="bg-white p-6 rounded-xl border border-slate-200 text-xs text-slate-500">
            Tidak ada data pada tab ini.
        </div>
        @endforelse
    </div>

    <!-- Tengah & Kanan: Komparasi Tagihan vs Bukti + Keputusan -->
    <div class="lg:col-span-2">
        @if($selectedPayment)
        <div class="bg-white p-6 rounded-2xl border border-slate-200 space-y-6">
            <div class="flex justify-between items-start border-b border-slate-100 pb-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">{{ $selectedPayment->reservasi->kode_reservasi }} • {{ $selectedPayment->reservasi->pengguna->nama }}</h2>
                    <p class="text-xs text-slate-500">{{ $selectedPayment->reservasi->kamar->tipeKamar->nama_tipe }} (Kamar {{ $selectedPayment->reservasi->kamar->nomor_kamar }})</p>
                </div>
                @if($selectedPayment->jumlah_tagihan == $selectedPayment->jumlah_transfer)
                    <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-3 py-1 rounded-full">✓ Nominal Sesuai</span>
                @else
                    <span class="bg-rose-100 text-rose-800 text-xs font-bold px-3 py-1 rounded-full">! Selisih Nominal</span>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Pratinjau Bukti Transfer -->
                <div>
                    <span class="text-xs font-bold text-slate-500 block mb-2">Bukti Transfer Tamu</span>
                    <div class="border border-slate-200 rounded-xl p-3 bg-slate-50 text-center">
                        <img src="{{ asset($selectedPayment->path_bukti) }}" alt="Bukti Transfer" class="max-h-72 mx-auto rounded-lg object-contain">
                        <a href="{{ asset($selectedPayment->path_bukti) }}" target="_blank" class="inline-block mt-2 text-xs text-nusantara font-semibold underline">Buka Ukuran Penuh</a>
                    </div>
                </div>

                <!-- Komparasi & Form Keputusan -->
                <div class="space-y-4 text-xs">
                    <div class="grid grid-cols-2 gap-3 p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <div>
                            <span class="text-slate-400 block">TOTAL TAGIHAN SISTEM</span>
                            <strong class="text-base text-slate-900">Rp{{ number_format($selectedPayment->jumlah_tagihan, 0, ',', '.') }}</strong>
                        </div>
                        <div>
                            <span class="text-slate-400 block">NOMINAL TRANSFER TAMU</span>
                            <strong class="text-base text-nusantara">Rp{{ number_format($selectedPayment->jumlah_transfer, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <div class="space-y-1.5 text-slate-600">
                        <div>Nama Pengirim: <strong>{{ $selectedPayment->nama_pengirim }}</strong></div>
                        <div>Tanggal Transfer: <strong>{{ $selectedPayment->tgl_transfer->format('d-m-Y') }}</strong></div>
                        <div>Rekening Tujuan: <strong>{{ $selectedPayment->rekening->nama_bank }} ({{ $selectedPayment->rekening->nomor_rekening }})</strong></div>
                    </div>

                    @if($selectedPayment->status === 'menunggu_verifikasi')
                    <form action="{{ route('admin.verifikasi.store', $selectedPayment->id_pembayaran) }}" method="POST" class="pt-4 border-t border-slate-200 space-y-3">
                        @csrf
                        <div class="font-bold text-sm text-slate-900">Keputusan Verifikasi Pembayaran</div>
                        <label class="flex items-start space-x-2 p-3 border border-slate-200 rounded-xl cursor-pointer hover:bg-emerald-50">
                            <input type="radio" name="keputusan" value="diterima" required class="mt-0.5">
                            <div>
                                <strong class="text-slate-800 block">Diterima & Terkonfirmasi</strong>
                                <span class="text-slate-500">Konfirmasi pembayaran dan ubah status reservasi menjadi Terkonfirmasi.</span>
                            </div>
                        </label>
                        <label class="flex items-start space-x-2 p-3 border border-slate-200 rounded-xl cursor-pointer hover:bg-rose-50">
                            <input type="radio" name="keputusan" value="ditolak" required class="mt-0.5">
                            <div>
                                <strong class="text-rose-700 block">Ditolak</strong>
                                <span class="text-slate-500">Batalkan bukti dan minta tamu mengunggah ulang bukti transfer yang valid.</span>
                            </div>
                        </label>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Alasan Penolakan (Wajib diisi jika ditolak)</label>
                            <textarea name="alasan" rows="2" placeholder="Tuliskan alasan penolakan jika mutasi tidak ditemukan..." class="w-full border border-slate-300 rounded-lg p-2.5"></textarea>
                        </div>

                        <button type="submit" class="w-full bg-nusantara text-white font-semibold py-2.5 rounded-xl hover:opacity-95">
                            Simpan Keputusan Verifikasi
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
