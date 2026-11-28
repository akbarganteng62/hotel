@extends('layouts.admin')
@section('title', 'Kelola Layanan Tambahan — Admin Portal')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Kelola Layanan Tambahan</h1>
    <p class="text-xs text-slate-500">Atur varian makanan (sarapan), binatu (laundry), dan transportasi penjemputan tamu</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase">
                <tr>
                    <th class="p-4">Nama Layanan</th>
                    <th class="p-4">Jenis</th>
                    <th class="p-4">Satuan</th>
                    <th class="p-4">Harga Satuan</th>
                    <th class="p-4">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($layananList as $l)
                <tr>
                    <td class="p-4 font-bold text-slate-800">{{ $l->nama_layanan }}</td>
                    <td class="p-4 uppercase">{{ $l->jenis }}</td>
                    <td class="p-4">{{ $l->satuan }}</td>
                    <td class="p-4 font-bold text-nusantara">Rp{{ number_format($l->harga, 0, ',', '.') }}</td>
                    <td class="p-4">
                        <form action="{{ route('admin.layanan.toggle', $l->id_layanan) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-2.5 py-1 rounded-full font-semibold {{ $l->aktif ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                {{ $l->aktif ? 'Aktif' : 'Nonaktif' }}
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="bg-white p-6 rounded-2xl border border-slate-200 h-fit">
        <h3 class="font-bold text-sm text-slate-900 mb-4">+ Tambah Layanan Tambahan</h3>
        <form action="{{ route('admin.layanan.store') }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-semibold mb-1">Nama Layanan</label>
                <input type="text" name="nama_layanan" placeholder="Paket Afternoon Tea" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block font-semibold mb-1">Jenis Layanan</label>
                <select name="jenis" class="w-full border border-slate-300 rounded-lg px-3 py-2">
                    <option value="sarapan">Sarapan</option>
                    <option value="laundry">Laundry</option>
                    <option value="antar_jemput">Antar-Jemput</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block font-semibold mb-1">Satuan</label>
                    <input type="text" name="satuan" placeholder="porsi / kg / trip" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Harga (Rp)</label>
                    <input type="number" name="harga" min="0" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
                </div>
            </div>
            <button type="submit" class="w-full py-2.5 bg-nusantara text-white font-semibold rounded-lg">Simpan Layanan</button>
        </form>
    </div>
</div>
@endsection
