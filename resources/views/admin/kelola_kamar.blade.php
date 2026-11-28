@extends('layouts.admin')
@section('title', 'Kelola Kamar & Kategori — Admin Portal')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Kelola Kamar & Kategori</h1>
    <p class="text-xs text-slate-500">Manajemen unit kamar fisik, pengaturan tipe kamar, dan penetapan tarif</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Daftar Unit Kamar (Layar A5) -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="p-4 border-b border-slate-100 font-bold text-sm">Unit Kamar Fisik ({{ $kamarList->count() }} Unit)</div>
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 text-slate-500 uppercase">
                <tr>
                    <th class="p-3">Nomor</th>
                    <th class="p-3">Tipe Kamar</th>
                    <th class="p-3">Lantai</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($kamarList as $k)
                <tr>
                    <td class="p-3 font-bold">Kamar {{ $k->nomor_kamar }}</td>
                    <td class="p-3">{{ $k->tipeKamar->nama_tipe }}</td>
                    <td class="p-3">Lantai {{ $k->lantai }}</td>
                    <td class="p-3 uppercase font-semibold">{{ $k->status }}</td>
                    <td class="p-3">
                        <form action="{{ route('admin.kamar.toggle', $k->id_kamar) }}" method="POST">
                            @csrf
                            <button type="submit" class="text-nusantara font-semibold hover:underline">
                                {{ $k->status === 'nonaktif' ? 'Aktifkan' : 'Nonaktifkan' }}
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Form Tambah Unit Kamar -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 h-fit">
        <h3 class="font-bold text-sm text-slate-900 mb-4">+ Tambah Unit Kamar</h3>
        <form action="{{ route('admin.kamar.store') }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-semibold mb-1">Tipe Kamar</label>
                <select name="id_tipe" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
                    @foreach($tipeList as $t)
                        <option value="{{ $t->id_tipe }}">{{ $t->nama_tipe }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-semibold mb-1">Nomor Kamar</label>
                <input type="text" name="nomor_kamar" placeholder="Contoh: 203" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block font-semibold mb-1">Lantai</label>
                <input type="number" name="lantai" value="1" min="1" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
            </div>
            <input type="hidden" name="status" value="tersedia">
            <button type="submit" class="w-full py-2.5 bg-nusantara text-white font-semibold rounded-lg">Simpan Unit Kamar</button>
        </form>
    </div>
</div>

<!-- Konfigurasi Tipe Kamar -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @foreach($tipeList as $tipe)
    <div class="bg-white p-6 rounded-2xl border border-slate-200">
        <h3 class="font-bold text-base text-slate-900 mb-3">Konfigurasi {{ $tipe->nama_tipe }}</h3>
        <form action="{{ route('admin.tipe.update', $tipe->id_tipe) }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-semibold mb-1">Nama Tipe</label>
                <input type="text" name="nama_tipe" value="{{ $tipe->nama_tipe }}" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block font-semibold mb-1">Kapasitas</label>
                    <input type="number" name="kapasitas" value="{{ $tipe->kapasitas }}" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Harga / Malam</label>
                    <input type="number" name="harga_per_malam" value="{{ (int) $tipe->harga_per_malam }}" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
                </div>
            </div>
            <div>
                <label class="block font-semibold mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="2" class="w-full border border-slate-300 rounded-lg p-2">{{ $tipe->deskripsi }}</textarea>
            </div>
            <button type="submit" class="w-full py-2 bg-slate-800 text-white font-semibold rounded-lg">Simpan Perubahan</button>
        </form>
    </div>
    @endforeach
</div>
@endsection
