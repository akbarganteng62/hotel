@extends('layouts.admin')
@section('title', 'Rekening Bank Penerima — Admin Portal')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Rekening Bank Penerima</h1>
    <p class="text-xs text-slate-500">Kelola informasi rekening resmi hotel yang ditampilkan pada halaman pembayaran tamu</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-4">
        @foreach($rekeningList as $rek)
        <div class="bg-white p-6 rounded-2xl border border-slate-200 flex justify-between items-center">
            <div>
                <span class="text-xs font-bold uppercase px-2.5 py-0.5 rounded {{ $rek->aktif ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                    {{ $rek->aktif ? 'Aktif (Tampil di Tamu)' : 'Cadangan (Tidak Tampil)' }}
                </span>
                <h3 class="text-lg font-bold text-slate-900 mt-2">{{ $rek->nama_bank }}</h3>
                <div class="text-2xl font-bold text-nusantara tracking-wider">{{ $rek->nomor_rekening }}</div>
                <div class="text-xs text-slate-500 mt-1">a.n. {{ $rek->atas_nama }}</div>
            </div>
            <form action="{{ route('admin.rekening.toggle', $rek->id_rekening) }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 border border-slate-300 rounded-lg text-xs font-semibold hover:bg-slate-50">
                    {{ $rek->aktif ? 'Nonaktifkan' : 'Aktifkan Rekening' }}
                </button>
            </form>
        </div>
        @endforeach
    </div>

    <div class="bg-white p-6 rounded-2xl border border-slate-200 h-fit">
        <h3 class="font-bold text-sm text-slate-900 mb-4">+ Tambah Rekening Bank</h3>
        <form action="{{ route('admin.rekening.store') }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-semibold mb-1">Nama Bank</label>
                <input type="text" name="nama_bank" placeholder="Bank Central Asia (BCA)" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block font-semibold mb-1">Nomor Rekening</label>
                <input type="text" name="nomor_rekening" placeholder="1234567890" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block font-semibold mb-1">Nama Pemilik (a.n.)</label>
                <input type="text" name="atas_nama" value="PT Hotel Nusantara Hospitality" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
            </div>
            <button type="submit" class="w-full py-2.5 bg-nusantara text-white font-semibold rounded-lg">Simpan Rekening</button>
        </form>
    </div>
</div>
@endsection
