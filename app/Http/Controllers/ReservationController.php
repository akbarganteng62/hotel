<?php

namespace App\Http\Controllers;

use App\Models\DetailLayananReservasi;
use App\Models\Kamar;
use App\Models\LayananTambahan;
use App\Models\Reservasi;
use App\Services\PriceCalculatorService;
use App\Services\ReservationCodeService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * DFD Proses 3.0: Reservasi dan Perhitungan Harga (F-06, F-07, F-08, F-12, F-13, F-21)
 */
class ReservationController extends Controller
{
    // Layar U6: Form Reservasi & Layanan Tambahan
    public function create(Request $request, int $id_kamar, PriceCalculatorService $calculator)
    {
        $kamar = Kamar::with('tipeKamar')->findOrFail($id_kamar);
        $checkin = $request->input('tgl_checkin', Carbon::tomorrow()->format('Y-m-d'));
        $checkout = $request->input('tgl_checkout', Carbon::tomorrow()->addDays(2)->format('Y-m-d'));
        $jumlahTamu = (int) $request->input('jumlah_tamu', 2);

        $layananSarapan = LayananTambahan::where('aktif', 1)->where('jenis', 'sarapan')->get();
        $layananLaundry = LayananTambahan::where('aktif', 1)->where('jenis', 'laundry')->get();
        $layananTransport = LayananTambahan::where('aktif', 1)->where('jenis', 'antar_jemput')->get();

        $kalkulasi = $calculator->calculateTotal($kamar->tipeKamar->harga_per_malam, $checkin, $checkout, []);

        return view('user.reservasi', compact(
            'kamar', 'checkin', 'checkout', 'jumlahTamu',
            'layananSarapan', 'layananLaundry', 'layananTransport', 'kalkulasi'
        ));
    }

    // Proses 3.4: Simpan Reservasi (AlgoSimpanReservasi DPPL 3.2.2)
    public function store(Request $request, PriceCalculatorService $calculator, ReservationCodeService $codeService)
    {
        $validated = $request->validate([
            'id_kamar' => 'required|exists:kamar,id_kamar',
            'tgl_checkin' => 'required|date|after_or_equal:today',
            'tgl_checkout' => 'required|date|after:tgl_checkin',
            'jumlah_tamu' => 'required|integer|min:1',
            'layanan' => 'nullable|array',
        ], [
            'tgl_checkout.after' => 'Tanggal check-out harus setelah tanggal check-in.',
        ]);

        $kamar = Kamar::with('tipeKamar')->findOrFail($validated['id_kamar']);

        if ($validated['jumlah_tamu'] > $kamar->tipeKamar->kapasitas) {
            return back()->withInput()->with('error', 'Jumlah tamu melebihi kapasitas kamar.');
        }

        try {
            $reservasi = DB::transaction(function () use ($validated, $kamar, $calculator, $codeService) {
                // Lock baris kamar untuk mencegah race condition (Q_Bentrok)
                Kamar::where('id_kamar', $kamar->id_kamar)->lockForUpdate()->first();

                $bentrok = Reservasi::where('id_kamar', $kamar->id_kamar)
                    ->whereIn('status', ['menunggu_pembayaran', 'terkonfirmasi', 'check_in'])
                    ->where('tgl_checkin', '<', $validated['tgl_checkout'])
                    ->where('tgl_checkout', '>', $validated['tgl_checkin'])
                    ->exists();

                if ($bentrok) {
                    throw new \RuntimeException('Kamar sudah dipesan pada tanggal tersebut. Pilih kamar atau tanggal lain.');
                }

                $hargaPerMalam = (float) $kamar->tipeKamar->harga_per_malam;
                $hasilHitung = $calculator->calculateTotal(
                    $hargaPerMalam,
                    $validated['tgl_checkin'],
                    $validated['tgl_checkout'],
                    $validated['layanan'] ?? []
                );

                $kode = $codeService->generateCode();
                $batasBayar = Carbon::now('Asia/Jakarta')->addHours(24);

                $res = Reservasi::create([
                    'kode_reservasi' => $kode,
                    'id_pengguna' => Auth::id(),
                    'id_kamar' => $kamar->id_kamar,
                    'tgl_checkin' => $validated['tgl_checkin'],
                    'tgl_checkout' => $validated['tgl_checkout'],
                    'jumlah_tamu' => $validated['jumlah_tamu'],
                    'harga_kamar_per_malam' => $hargaPerMalam,
                    'total_harga' => $hasilHitung['total_harga'],
                    'status' => 'menunggu_pembayaran',
                    'batas_bayar' => $batasBayar,
                ]);

                foreach ($hasilHitung['detail_layanan'] as $item) {
                    DetailLayananReservasi::create([
                        'id_reservasi' => $res->id_reservasi,
                        'id_layanan' => $item['id_layanan'],
                        'jumlah' => $item['jumlah'],
                        'harga_satuan' => $item['harga_satuan'],
                        'subtotal' => $item['subtotal'],
                    ]);
                }

                return $res;
            });

            return redirect()->route('user.pembayaran', $reservasi->kode_reservasi)
                ->with('success', "Reservasi {$reservasi->kode_reservasi} berhasil dibuat. Silakan selesaikan pembayaran dalam 24 jam.");
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    // Proses 3.6 & Layar U8: Riwayat Reservasi User
    public function index(Request $request)
    {
        $statusFilter = $request->input('status');
        $search = $request->input('q');

        $query = Reservasi::with(['kamar.tipeKamar', 'detailLayanan.layanan', 'pembayaran'])
            ->where('id_pengguna', Auth::id());

        if ($statusFilter) {
            $query->where('status', $statusFilter);
        }

        if ($search) {
            $query->where('kode_reservasi', 'like', "%{$search}%");
        }

        $reservasiList = $query->orderByDesc('created_at')->get();
        return view('user.riwayat', compact('reservasiList', 'statusFilter', 'search'));
    }

    // Layar U9: Detail Reservasi & Pembatalan
    public function show(string $kode)
    {
        $reservasi = Reservasi::with(['kamar.tipeKamar', 'detailLayanan.layanan', 'pembayaran.riwayatVerifikasi'])
            ->where('kode_reservasi', $kode)
            ->where('id_pengguna', Auth::id())
            ->firstOrFail();

        return view('user.detail_reservasi', compact('reservasi'));
    }

    // Proses 3.5: Pembatalan Reservasi oleh User (F-13)
    public function cancel(Request $request, string $kode)
    {
        $reservasi = Reservasi::where('kode_reservasi', $kode)
            ->where('id_pengguna', Auth::id())
            ->firstOrFail();

        if (!in_array($reservasi->status, ['menunggu_pembayaran', 'terkonfirmasi'])) {
            return back()->with('error', 'Reservasi tidak dapat dibatalkan pada status saat ini.');
        }

        $reservasi->update([
            'status' => 'batal',
            'dibatalkan_oleh' => 'user',
            'alasan_batal' => $request->input('alasan_batal', 'Dibatalkan oleh tamu'),
        ]);

        return back()->with('success', 'Reservasi berhasil dibatalkan dan ketersediaan kamar telah dipulihkan.');
    }
}
