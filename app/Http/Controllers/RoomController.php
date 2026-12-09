<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\LayananTambahan;
use App\Models\TipeKamar;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * DFD Proses 2.0: Kamar dan Pencarian (F-03, F-04, F-05)
 */
class RoomController extends Controller
{
    // Layar U1: Beranda
    public function beranda()
    {
        $tipeKamar = TipeKamar::with(['fasilitas', 'fotoKamar'])->get();
        $layanan = LayananTambahan::where('aktif', 1)->limit(3)->get();
        return view('user.beranda', compact('tipeKamar', 'layanan'));
    }
      public function layanan()
    {
        $layanan = LayananTambahan::where('aktif', 1)->orderBy('jenis')->get();
        return view('user.layanan', compact('layanan'));
    }

    // Proses 2.3 & Layar U4: Cari Kamar Tersedia
    public function search(Request $request)
    {
        $checkin = $request->input('tgl_checkin', Carbon::tomorrow()->format('Y-m-d'));
        $checkout = $request->input('tgl_checkout', Carbon::tomorrow()->addDays(2)->format('Y-m-d'));
        $jumlahTamu = (int) $request->input('jumlah_tamu', 2);
        $idTipe = $request->input('id_tipe');
        $maxHarga = $request->input('max_harga');

        $query = Kamar::with(['tipeKamar.fasilitas', 'tipeKamar.fotoKamar'])
            ->where('status', '!=', 'nonaktif')
            ->whereHas('tipeKamar', function ($q) use ($jumlahTamu, $idTipe, $maxHarga) {
                $q->where('kapasitas', '>=', $jumlahTamu);
                if ($idTipe) {
                    $q->where('id_tipe', $idTipe);
                }
                if ($maxHarga) {
                    $q->where('harga_per_malam', '<=', $maxHarga);
                }
            })
            // Cek anti-bentrok tanggal dengan reservasi aktif (Aturan Bisnis #3)
            ->whereDoesntHave('reservasi', function ($q) use ($checkin, $checkout) {
                $q->whereIn('status', ['menunggu_pembayaran', 'terkonfirmasi', 'check_in'])
                  ->where('tgl_checkin', '<', $checkout)
                  ->where('tgl_checkout', '>', $checkin);
            });

        $kamarTersedia = $query->get();
        $semuaTipe = TipeKamar::all();

        $malam = max(1, Carbon::parse($checkin)->diffInDays(Carbon::parse($checkout)));

        return view('user.hasil_pencarian', compact(
            'kamarTersedia', 'semuaTipe', 'checkin', 'checkout', 'jumlahTamu', 'idTipe', 'maxHarga', 'malam'
        ));
    }

    // Proses 2.2 & Layar U5: Detail Kamar
    public function show(Request $request, int $id)
    {
        $kamar = Kamar::with(['tipeKamar.fasilitas', 'tipeKamar.fotoKamar'])->findOrFail($id);
        $checkin = $request->input('tgl_checkin', Carbon::tomorrow()->format('Y-m-d'));
        $checkout = $request->input('tgl_checkout', Carbon::tomorrow()->addDays(2)->format('Y-m-d'));
        $jumlahTamu = (int) $request->input('jumlah_tamu', 2);
        $malam = max(1, Carbon::parse($checkin)->diffInDays(Carbon::parse($checkout)));

        return view('user.detail_kamar', compact('kamar', 'checkin', 'checkout', 'jumlahTamu', 'malam'));
    }
}
