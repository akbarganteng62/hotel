@extends('layouts.admin')
@section('title', 'Kelola Pengguna Sistem — Admin Portal')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Kelola Pengguna Sistem</h1>
    <p class="text-xs text-slate-500">Daftar akun staf admin dan tamu hotel terdaftar</p>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <table class="w-full text-left text-xs">
        <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase">
            <tr>
                <th class="p-4">Nama Pengguna</th>
                <th class="p-4">Email</th>
                <th class="p-4">No. Telepon</th>
                <th class="p-4">Peran</th>
                <th class="p-4">Total Reservasi</th>
                <th class="p-4">Status</th>
                <th class="p-4">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($penggunaList as $u)
            <tr>
                <td class="p-4 font-bold text-slate-800">{{ $u->nama }}</td>
                <td class="p-4">{{ $u->email }}</td>
                <td class="p-4">{{ $u->no_telepon }}</td>
                <td class="p-4 uppercase font-semibold">{{ $u->role }}</td>
                <td class="p-4">{{ $u->reservasi_count }}x</td>
                <td class="p-4">
                    <span class="px-2.5 py-0.5 rounded-full font-semibold {{ $u->status === 'aktif' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                        {{ $u->status }}
                    </span>
                </td>
                <td class="p-4">
                    <form action="{{ route('admin.pengguna.toggle', $u->id_pengguna) }}" method="POST">
                        @csrf
                        <button type="submit" class="text-nusantara font-semibold hover:underline">
                            {{ $u->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
