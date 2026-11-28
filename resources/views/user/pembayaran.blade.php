@extends('layouts.user')
@section('title', 'Pembayaran Transfer Manual — Hotel Nusantara')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header Kode Reservasi & Jatuh Tempo (Layar U7) -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 mb-8 flex flex-wrap justify-between items-center gap-4">
        <div>
            <span class="text-xs font-bold text-slate-400 uppercase block">Kode Reservasi Resmi</span>
            <span class="text-xl font-bold text-slate-900">{{ $reservasi->kode_reservasi }}</span>
            <span class="ml-2 text-xs font-semibold bg-amber-100 text-amber-800 px-2.5 py-0.5 rounded-full uppercase">{{ str_replace('_', ' ', $reservasi->status) }}</span>
        </div>
        <div class="bg-amber-50 border border-amber-200 px-4 py-2 rounded-xl text-xs text-amber-900">
            Jatuh tempo pembayaran: <strong>{{ $reservasi->batas_bayar->format('d-m-Y H:i') }} WIB</strong>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Kiri: Rekening Resmi Hotel & 4 Langkah -->
        <div class="space-y-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200">
                <span class="text-xs font-bold uppercase text-gold">Tujuan Transfer Manual</span>
                <h2 class="font-serif-display text-2xl font-bold text-slate-900 mt-1 mb-4">Rekening Resmi Hotel</h2>

                @foreach($rekeningAktif as $rek)
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 mb-3">
                    <div class="text-xs text-slate-500">{{ $rek->nama_bank }} • a.n. <strong>{{ $rek->atas_nama }}</strong></div>
                    <div class="text-2xl font-bold text-slate-900 tracking-wider mt-1">{{ $rek->nomor_rekening }}</div>
                </div>
                @endforeach

                <div class="mt-4 p-4 bg-emerald-50 border border-emerald-200 rounded-xl">
                    <span class="text-xs text-emerald-700 font-semibold block">JUMLAH YANG HARUS DITRANSFER</span>
                    <span class="text-3xl font-bold text-nusantara">Rp{{ number_format($reservasi->total_harga, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 text-xs text-slate-600 space-y-2">
                <h3 class="font-bold text-sm text-slate-900 mb-2">4 Langkah Pembayaran Manual</h3>
                <p><strong>1. Transfer Sesuai Nominal:</strong> Transfer tepat sesuai tagihan ke rekening resmi hotel.</p>
                <p><strong>2. Simpan Bukti Pembayaran:</strong> Foto struk ATM atau tangkapan layar m-Banking.</p>
                <p><strong>3. Unggah Berkas Struk:</strong> Format JPG atau PNG maksimal 2 MB.</p>
                <p><strong>4. Verifikasi Admin Nusantara:</strong> Admin akan mencocokkan mutasi kas dan mengonfirmasi reservasi Anda.</p>
            </div>
        </div>

        <!-- Kanan: Formulir Konfirmasi Pembayaran (Proses 4.2) -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200">
            <span class="text-xs font-bold uppercase text-gold">Langkah Terakhir</span>
            <h2 class="font-serif-display text-2xl font-bold text-slate-900 mt-1 mb-4">Formulir Konfirmasi Pembayaran</h2>

            <form action="{{ route('user.pembayaran.store', $reservasi->kode_reservasi) }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-sm">
                @csrf
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Rekening Tujuan Hotel *</label>
                    <select name="id_rekening" required class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5">
                        @foreach($rekeningAktif as $rek)
                            <option value="{{ $rek->id_rekening }}">{{ $rek->nama_bank }} - {{ $rek->nomor_rekening }} ({{ $rek->atas_nama }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Nama Pemilik Rekening Pengirim *</label>
                    <input type="text" name="nama_pengirim" value="{{ old('nama_pengirim', Auth::user()->nama) }}" required class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Tanggal Transfer *</label>
                        <input type="date" name="tgl_transfer" value="{{ old('tgl_transfer', now()->format('Y-m-d')) }}" required class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5">
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Jumlah Transfer (Rp) *</label>
                        <input type="number" name="jumlah_transfer" value="{{ old('jumlah_transfer', (int) $reservasi->total_harga) }}" required class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5">
                    </div>
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Lampirkan Bukti Struk / Screenshot (JPG/PNG, Maks 2 MB) *</label>
                    <input type="file" name="bukti_transfer" accept="image/jpeg,image/png" required class="w-full border border-dashed border-slate-300 rounded-xl p-4 text-xs">
                </div>

                <button type="submit" class="w-full bg-nusantara text-white font-semibold py-3 rounded-xl hover:opacity-95">
                    Kirim Bukti Transfer
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
