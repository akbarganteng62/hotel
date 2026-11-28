@extends('layouts.user')
@section('title', 'Reservasi & Layanan Tambahan — Hotel Nusantara')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Stepper Langkah 1 - 2 - 3 (Layar U6) -->
    <div class="bg-white p-4 rounded-xl border border-slate-200 mb-8 flex justify-center space-x-8 text-xs font-semibold">
        <span class="text-nusantara">● 1. Detail Reservasi</span>
        <span class="text-slate-400">2. Pembayaran</span>
        <span class="text-slate-400">3. Konfirmasi</span>
    </div>

    <form action="{{ route('user.reservasi.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        @csrf
        <input type="hidden" name="id_kamar" value="{{ $kamar->id_kamar }}">
        <input type="hidden" name="tgl_checkin" value="{{ $checkin }}">
        <input type="hidden" name="tgl_checkout" value="{{ $checkout }}">
        <input type="hidden" name="jumlah_tamu" value="{{ $jumlahTamu }}">

        <div class="lg:col-span-2 space-y-6">
            <!-- Detail Menginap -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200">
                <h2 class="font-bold text-lg text-slate-900 mb-4">Detail Menginap</h2>
                <div class="flex justify-between items-start border-b border-slate-100 pb-4">
                    <div>
                        <h3 class="font-serif-display text-xl font-bold text-slate-900">{{ $kamar->tipeKamar->nama_tipe }}</h3>
                        <p class="text-xs text-slate-500 mt-1">Nomor Kamar: <strong>{{ $kamar->nomor_kamar }}</strong> • Lantai {{ $kamar->lantai }}</p>
                        <p class="text-xs text-slate-600 mt-2">
                            Periode: <strong>{{ \Carbon\Carbon::parse($checkin)->format('d M Y') }} – {{ \Carbon\Carbon::parse($checkout)->format('d M Y') }}</strong> ({{ $kalkulasi['jumlah_malam'] }} Malam) • {{ $jumlahTamu }} Tamu
                        </p>
                    </div>
                    <div class="text-right">
                        <span class="font-bold text-nusantara">Rp{{ number_format($kamar->tipeKamar->harga_per_malam, 0, ',', '.') }}</span>
                        <span class="text-xs text-slate-400 block">/malam</span>
                    </div>
                </div>
                <div class="mt-4 text-xs text-slate-600">
                    Pemesan: <strong>{{ Auth::user()->nama }}</strong> ({{ Auth::user()->email }} • {{ Auth::user()->no_telepon }})
                </div>
            </div>

            <!-- Layanan Tambahan Pilihan (Proses 3.2 / F-07, F-21) -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 space-y-6">
                <h2 class="font-bold text-lg text-slate-900">Layanan Tambahan Pilihan</h2>

                <!-- 1. Sarapan -->
                <div>
                    <h4 class="font-semibold text-sm text-slate-800 mb-3">1. Sajian Sarapan Pagi (Jumlah Porsi)</h4>
                    <div class="space-y-3">
                        @foreach($layananSarapan as $srv)
                        <div class="p-4 border border-slate-200 rounded-xl flex justify-between items-center">
                            <div>
                                <div class="font-semibold text-sm text-slate-800">{{ $srv->nama_layanan }}</div>
                                <div class="text-xs text-nusantara font-bold">Rp{{ number_format($srv->harga, 0, ',', '.') }} / {{ $srv->satuan }}</div>
                            </div>
                            <input type="number" name="layanan[{{ $srv->id_layanan }}]" value="0" min="0" max="50" data-price="{{ $srv->harga }}" data-name="{{ $srv->nama_layanan }}" class="service-qty w-20 border border-slate-300 rounded-lg px-3 py-1.5 text-sm text-center">
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- 2. Laundry -->
                <div>
                    <h4 class="font-semibold text-sm text-slate-800 mb-3">2. Perawatan Busana & Laundry (Kg)</h4>
                    <div class="space-y-3">
                        @foreach($layananLaundry as $srv)
                        <div class="p-4 border border-slate-200 rounded-xl flex justify-between items-center">
                            <div>
                                <div class="font-semibold text-sm text-slate-800">{{ $srv->nama_layanan }}</div>
                                <div class="text-xs text-nusantara font-bold">Rp{{ number_format($srv->harga, 0, ',', '.') }} / {{ $srv->satuan }}</div>
                            </div>
                            <input type="number" name="layanan[{{ $srv->id_layanan }}]" value="0" min="0" max="50" data-price="{{ $srv->harga }}" data-name="{{ $srv->nama_layanan }}" class="service-qty w-20 border border-slate-300 rounded-lg px-3 py-1.5 text-sm text-center">
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- 3. Antar-Jemput -->
                <div>
                    <h4 class="font-semibold text-sm text-slate-800 mb-3">3. Layanan Penjemputan / Antar (Trip)</h4>
                    <div class="space-y-3">
                        @foreach($layananTransport as $srv)
                        <div class="p-4 border border-slate-200 rounded-xl flex justify-between items-center">
                            <div>
                                <div class="font-semibold text-sm text-slate-800">{{ $srv->nama_layanan }}</div>
                                <div class="text-xs text-nusantara font-bold">Rp{{ number_format($srv->harga, 0, ',', '.') }} / {{ $srv->satuan }}</div>
                            </div>
                            <input type="number" name="layanan[{{ $srv->id_layanan }}]" value="0" min="0" max="10" data-price="{{ $srv->harga }}" data-name="{{ $srv->nama_layanan }}" class="service-qty w-20 border border-slate-300 rounded-lg px-3 py-1.5 text-sm text-center">
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Ringkasan Biaya Kanan (Proses 3.3 / Layar U6) -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 h-fit">
            <h3 class="font-bold text-lg text-slate-900 border-b border-slate-100 pb-3">Ringkasan Biaya</h3>
            <div class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-slate-600">{{ $kamar->tipeKamar->nama_tipe }} ({{ $kalkulasi['jumlah_malam'] }} Malam)</span>
                    <span class="font-semibold">Rp{{ number_format($kalkulasi['biaya_kamar'], 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-600">Total Layanan Tambahan</span>
                    <span class="font-semibold" id="totalLayananText">Rp0</span>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-200 flex justify-between items-center">
                <span class="font-bold text-slate-800">TOTAL PEMBAYARAN</span>
                <span class="text-2xl font-bold text-nusantara" id="grandTotalText">Rp{{ number_format($kalkulasi['biaya_kamar'], 0, ',', '.') }}</span>
            </div>

            <div class="mt-4 p-3 bg-amber-50 border border-amber-200 rounded-xl text-xs text-amber-800">
                Batas pembayaran <strong>24 jam</strong> setelah reservasi dibuat menggunakan Transfer Bank Manual.
            </div>

            <button type="submit" class="w-full mt-6 bg-nusantara text-white font-semibold py-3 rounded-xl hover:opacity-95 text-sm">
                Buat Reservasi & Lanjut ke Pembayaran →
            </button>
        </div>
    </form>
</div>

<script>
    const baseRoomCost = {{ $kalkulasi['biaya_kamar'] }};
    const inputs = document.querySelectorAll('.service-qty');
    const formatter = new Intl.NumberFormat('id-ID');

    function recalculate() {
        let extra = 0;
        inputs.forEach(inp => {
            const qty = parseInt(inp.value) || 0;
            const price = parseFloat(inp.dataset.price) || 0;
            extra += qty * price;
        });
        document.getElementById('totalLayananText').innerText = 'Rp' + formatter.format(extra);
        document.getElementById('grandTotalText').innerText = 'Rp' + formatter.format(baseRoomCost + extra);
    }

    inputs.forEach(inp => inp.addEventListener('input', recalculate));
</script>
@endsection
