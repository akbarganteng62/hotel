<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\RekeningHotel;
use App\Models\Reservasi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * DFD Proses 4.1 & 4.2: Pembayaran Transfer Manual (F-09, NF-13)
 */
class PaymentController extends Controller
{
    // Layar U7: Info Transfer & Form Unggah Bukti
    public function show(string $kode)
    {
        $reservasi = Reservasi::with(['kamar.tipeKamar', 'detailLayanan.layanan', 'pembayaran'])
            ->where('kode_reservasi', $kode)
            ->where('id_pengguna', Auth::id())
            ->firstOrFail();

        $rekeningAktif = RekeningHotel::where('aktif', 1)->get();

        return view('user.pembayaran', compact('reservasi', 'rekeningAktif'));
    }

    // Proses 4.2: Terima Bukti Transfer (AlgoTerimaBukti DPPL 3.2.3)
    public function store(Request $request, string $kode)
    {
        $reservasi = Reservasi::where('kode_reservasi', $kode)
            ->where('id_pengguna', Auth::id())
            ->firstOrFail();

        if ($reservasi->status !== 'menunggu_pembayaran') {
            return back()->with('error', 'Status reservasi tidak valid untuk pembayaran.');
        }

        if (Carbon::now('Asia/Jakarta')->greaterThan($reservasi->batas_bayar)) {
            $reservasi->update([
                'status' => 'batal',
                'dibatalkan_oleh' => 'sistem',
                'alasan_batal' => 'Batas waktu pembayaran habis',
            ]);
            return redirect()->route('user.detail_reservasi', $kode)
                ->with('error', 'Batas waktu pembayaran sudah habis. Reservasi dibatalkan.');
        }

        $validated = $request->validate([
            'id_rekening' => 'required|exists:rekening_hotel,id_rekening',
            'nama_pengirim' => 'required|string|max:100',
            'tgl_transfer' => 'required|date|before_or_equal:today',
            'jumlah_transfer' => 'required|numeric|min:1',
            'bukti_transfer' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'bukti_transfer.mimes' => 'Format berkas harus JPG atau PNG.',
            'bukti_transfer.max' => 'Ukuran berkas melebihi 2 MB.',
        ]);

        // Simpan ke folder public/storage/bukti_transfer (NF-13: simpan path berkas di DB)
        $file = $request->file('bukti_transfer');
        $fileName = $reservasi->kode_reservasi . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('storage/bukti_transfer'), $fileName);
        $pathBukti = 'storage/bukti_transfer/' . $fileName;

        // Aturan Bisnis #7: Unggah ulang dicatat sebagai baris pembayaran baru
        Pembayaran::create([
            'id_reservasi' => $reservasi->id_reservasi,
            'id_rekening' => $validated['id_rekening'],
            'jumlah_tagihan' => $reservasi->total_harga,
            'jumlah_transfer' => $validated['jumlah_transfer'],
            'nama_pengirim' => $validated['nama_pengirim'],
            'tgl_transfer' => $validated['tgl_transfer'],
            'path_bukti' => $pathBukti,
            'status' => 'menunggu_verifikasi',
            'created_at' => Carbon::now('Asia/Jakarta'),
        ]);

        return redirect()->route('user.detail_reservasi', $kode)
            ->with('success', 'Bukti transfer terkirim. Menunggu verifikasi admin.');
    }
}
