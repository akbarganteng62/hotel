<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\Kamar;
use App\Models\LayananTambahan;
use App\Models\Pembayaran;
use App\Models\Pengguna;
use App\Models\RekeningHotel;
use App\Models\Reservasi;
use App\Models\RiwayatVerifikasi;
use App\Models\TipeKamar;
use App\Services\AggregateReportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Controller Sisi Admin: Layar A1 sampai A9
 * DFD Proses 1.3, 2.1, 3.7, 4.3, 4.4, 5.1-5.3, 6.1-6.3
 */
class AdminController extends Controller
{
        // Layar A1: Dashboard Operasional (F-19)
    public function dashboard(AggregateReportService $reportService)
    {
        $sekarang = Carbon::now('Asia/Jakarta');
        $statusPendapatan = ['terkonfirmasi', 'check_in', 'check_out'];

        $ringkasan = $reportService->aggregateData();

        // Kartu 1: reservasi masuk hari ini dibanding kemarin
        $reservasiHariIni = Reservasi::whereDate('created_at', $sekarang->toDateString())->count();
        $reservasiKemarin = Reservasi::whereDate('created_at', $sekarang->copy()->subDay()->toDateString())->count();
        $selisihKemarin = $reservasiKemarin > 0
            ? round((($reservasiHariIni - $reservasiKemarin) / $reservasiKemarin) * 100)
            : null;

        // Kartu 2: kamar yang masih tersedia
        $kamarTersedia = Kamar::where('status', 'tersedia')->count();

        // Kartu 4: target pendapatan bulanan (ubah angkanya sesuai target hotel)
        $targetBulanan = 50000000;
        $persenTarget = round(($ringkasan['pendapatan_tervalidasi'] / $targetBulanan) * 100, 1);

        // Grafik pendapatan 6 bulan terakhir (bulan ini = bulan berjalan)
        $grafik = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = $sekarang->copy()->startOfMonth()->subMonthsNoOverflow($i);
            $total = Reservasi::whereIn('status', $statusPendapatan)
                ->whereBetween('created_at', [$bulan->copy()->startOfMonth(), $bulan->copy()->endOfMonth()])
                ->sum('total_harga');
            $grafik[] = [
                'label' => $bulan->locale('id')->translatedFormat('M'),
                'total' => (float) $total,
                'berjalan' => $i === 0,
            ];
        }
        $grafikMax = max(1, max(array_column($grafik, 'total')));
        $rataRataBulanan = array_sum(array_column($grafik, 'total')) / count($grafik);
        $rentangGrafik = $sekarang->copy()->startOfMonth()->subMonthsNoOverflow(5)->locale('id')->translatedFormat('M')
            . ' - ' . $sekarang->locale('id')->translatedFormat('M Y');

        // Donat status reservasi
        $statusCount = Reservasi::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');
        $totalReservasi = $statusCount->sum();

        $antreanVerifikasi = Pembayaran::with(['reservasi.pengguna', 'rekening'])
            ->where('status', 'menunggu_verifikasi')
            ->orderBy('created_at')
            ->limit(4)
            ->get();
        $reservasiTerbaru = Reservasi::with(['pengguna', 'kamar.tipeKamar'])
            ->orderByDesc('created_at')
            ->limit(4)
            ->get();

        return view('admin.dashboard', compact(
            'ringkasan', 'reservasiHariIni', 'reservasiKemarin', 'selisihKemarin', 'kamarTersedia',
            'targetBulanan', 'persenTarget', 'grafik', 'grafikMax', 'rataRataBulanan', 'rentangGrafik',
            'statusCount', 'totalReservasi', 'antreanVerifikasi', 'reservasiTerbaru'
        ));
    }
    // Layar A2: Verifikasi Pembayaran Manual (F-10, F-11, NF-14)
    public function verifikasiIndex(Request $request)
    {
        $statusTab = $request->input('status', 'menunggu_verifikasi');
        $antrean = Pembayaran::with(['reservasi.pengguna', 'reservasi.kamar.tipeKamar', 'rekening', 'riwayatVerifikasi.admin'])
            ->where('status', $statusTab)
            ->orderByDesc('created_at')
            ->get();

        $selectedId = $request->input('selected', $antrean->first()?->id_pembayaran);
        $selectedPayment = $antrean->firstWhere('id_pembayaran', $selectedId) ?? $antrean->first();

        $counts = [
            'menunggu_verifikasi' => Pembayaran::where('status', 'menunggu_verifikasi')->count(),
            'diterima' => Pembayaran::where('status', 'diterima')->count(),
            'ditolak' => Pembayaran::where('status', 'ditolak')->count(),
        ];

        $riwayatTerakhir = RiwayatVerifikasi::with(['admin', 'pembayaran.reservasi'])
            ->orderByDesc('waktu_verifikasi')
            ->limit(5)
            ->get();

        return view('admin.verifikasi_pembayaran', compact('antrean', 'selectedPayment', 'statusTab', 'counts', 'riwayatTerakhir'));
    }

    // Proses 4.3 & 4.4: Simpan Keputusan Verifikasi (AlgoVerifikasi DPPL 3.2.4)
    public function verifikasiStore(Request $request, int $id_pembayaran)
    {
        $pembayaran = Pembayaran::with('reservasi')->findOrFail($id_pembayaran);

        if ($pembayaran->status !== 'menunggu_verifikasi') {
            return back()->with('error', 'Pembayaran ini sudah diverifikasi.');
        }

        $validated = $request->validate([
            'keputusan' => 'required|in:diterima,ditolak',
            'alasan' => 'nullable|string|max:255',
        ]);

        if ($validated['keputusan'] === 'ditolak' && empty(trim($validated['alasan'] ?? ''))) {
            return back()->with('error', 'Alasan penolakan wajib diisi.');
        }

        DB::transaction(function () use ($pembayaran, $validated) {
            $pembayaran->update(['status' => $validated['keputusan']]);

            RiwayatVerifikasi::create([
                'id_pembayaran' => $pembayaran->id_pembayaran,
                'id_admin' => Auth::id(),
                'keputusan' => $validated['keputusan'],
                'alasan' => $validated['alasan'],
                'waktu_verifikasi' => Carbon::now('Asia/Jakarta'),
            ]);

            if ($validated['keputusan'] === 'diterima') {
                $pembayaran->reservasi->update(['status' => 'terkonfirmasi']);
            }
        });

        $msg = $validated['keputusan'] === 'diterima'
            ? 'Keputusan tersimpan. Reservasi terkonfirmasi.'
            : 'Keputusan tersimpan. Pembayaran ditolak.';

        return redirect()->route('admin.verifikasi')->with('success', $msg);
    }

    // Layar A3: Kelola Data Reservasi (F-16)
    public function reservasiIndex(Request $request)
    {
        $query = Reservasi::with(['pengguna', 'kamar.tipeKamar', 'detailLayanan.layanan', 'pembayaran']);

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('kode_reservasi', 'like', "%{$q}%")
                    ->orWhereHas('pengguna', fn($u) => $u->where('nama', 'like', "%{$q}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reservasiList = $query->orderByDesc('created_at')->paginate(10);
        return view('admin.kelola_reservasi', compact('reservasiList'));
    }

    public function reservasiCancel(Request $request, int $id)
    {
        $reservasi = Reservasi::findOrFail($id);
        $reservasi->update([
            'status' => 'batal',
            'dibatalkan_oleh' => 'admin',
            'alasan_batal' => $request->input('alasan_batal', 'Dibatalkan oleh Admin Hotel'),
        ]);

        return back()->with('success', "Reservasi {$reservasi->kode_reservasi} berhasil dibatalkan.");
    }

    // Layar A4: Operasional Check-in & Check-out (Proses 5.0 / F-18)
    public function checkinIndex(Request $request)
    {
        $kode = $request->input('kode');
        $hasilCari = null;

        if ($kode) {
            $hasilCari = Reservasi::with(['pengguna', 'kamar.tipeKamar', 'detailLayanan.layanan'])
                ->where('kode_reservasi', $kode)
                ->first();
        }

        $siapCheckin = Reservasi::with(['pengguna', 'kamar.tipeKamar'])
            ->where('status', 'terkonfirmasi')
            ->orderBy('tgl_checkin')
            ->get();

        $sedangMenginap = Reservasi::with(['pengguna', 'kamar.tipeKamar'])
            ->where('status', 'check_in')
            ->orderBy('tgl_checkout')
            ->get();

        return view('admin.checkin_checkout', compact('kode', 'hasilCari', 'siapCheckin', 'sedangMenginap'));
    }

    // Proses 5.1 & 5.2: Check-in
    public function processCheckin(int $id)
    {
        $reservasi = Reservasi::with('kamar')->findOrFail($id);

        if ($reservasi->status !== 'terkonfirmasi') {
            return back()->with('error', 'Reservasi belum terkonfirmasi / tidak valid untuk check-in.');
        }

        DB::transaction(function () use ($reservasi) {
            $reservasi->update([
                'status' => 'check_in',
                'waktu_checkin' => Carbon::now('Asia/Jakarta'),
            ]);
            $reservasi->kamar->update(['status' => 'terisi']);
        });

        return back()->with('success', "Check-in berhasil untuk reservasi {$reservasi->kode_reservasi}. Status kamar {$reservasi->kamar->nomor_kamar} menjadi Terisi.");
    }

    // Proses 5.3: Check-out
    public function processCheckout(int $id)
    {
        $reservasi = Reservasi::with('kamar')->findOrFail($id);

        if ($reservasi->status !== 'check_in') {
            return back()->with('error', 'Reservasi belum berstatus check-in.');
        }

        DB::transaction(function () use ($reservasi) {
            $reservasi->update([
                'status' => 'check_out',
                'waktu_checkout' => Carbon::now('Asia/Jakarta'),
            ]);
            $reservasi->kamar->update(['status' => 'tersedia']);
        });

        return back()->with('success', "Check-out berhasil untuk reservasi {$reservasi->kode_reservasi}. Kamar {$reservasi->kamar->nomor_kamar} kembali Tersedia.");
    }

    // Layar A5: Kelola Kamar & Kategori (Proses 2.1 / F-14)
    public function kamarIndex()
    {
        $kamarList = Kamar::with('tipeKamar')->orderBy('nomor_kamar')->get();
        $tipeList = TipeKamar::with('fasilitas')->get();
        $fasilitasList = Fasilitas::all();
        return view('admin.kelola_kamar', compact('kamarList', 'tipeList', 'fasilitasList'));
    }

    public function kamarStore(Request $request)
    {
        $validated = $request->validate([
            'id_tipe' => 'required|exists:tipe_kamar,id_tipe',
            'nomor_kamar' => 'required|string|max:10|unique:kamar,nomor_kamar',
            'lantai' => 'required|integer|min:1',
            'status' => 'required|in:tersedia,terisi,nonaktif',
        ]);

        Kamar::create($validated);
        return back()->with('success', 'Unit kamar baru berhasil ditambahkan.');
    }

    public function kamarToggleStatus(int $id)
    {
        $kamar = Kamar::findOrFail($id);
        $kamar->update([
            'status' => $kamar->status === 'nonaktif' ? 'tersedia' : 'nonaktif',
        ]);
        return back()->with('success', "Status kamar {$kamar->nomor_kamar} diperbarui.");
    }

    public function tipeUpdate(Request $request, int $id)
    {
        $tipe = TipeKamar::findOrFail($id);
        $validated = $request->validate([
            'nama_tipe' => 'required|string|max:50',
            'deskripsi' => 'nullable|string',
            'kapasitas' => 'required|integer|min:1',
            'harga_per_malam' => 'required|numeric|min:0',
            'fasilitas' => 'nullable|array',
        ]);

        $tipe->update([
            'nama_tipe' => $validated['nama_tipe'],
            'deskripsi' => $validated['deskripsi'],
            'kapasitas' => $validated['kapasitas'],
            'harga_per_malam' => $validated['harga_per_malam'],
        ]);

        $tipe->fasilitas()->sync($validated['fasilitas'] ?? []);

        return back()->with('success', "Konfigurasi tipe kamar {$tipe->nama_tipe} berhasil disimpan.");
    }

    // Layar A6: Kelola Layanan Tambahan (Proses 3.7 / F-15)
    public function layananIndex()
    {
        $layananList = LayananTambahan::all();
        return view('admin.kelola_layanan', compact('layananList'));
    }

    public function layananStore(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:100',
            'jenis' => 'required|in:sarapan,laundry,antar_jemput',
            'satuan' => 'required|string|max:30',
            'harga' => 'required|numeric|min:0',
        ]);

        $validated['aktif'] = $request->boolean('aktif', true);
        LayananTambahan::create($validated);

        return back()->with('success', 'Layanan tambahan baru berhasil ditambahkan.');
    }

    public function layananToggle(int $id)
    {
        $layanan = LayananTambahan::findOrFail($id);
        $layanan->update(['aktif' => !$layanan->aktif]);
        return back()->with('success', 'Status layanan diperbarui.');
    }

    // Layar A7: Rekening Hotel (Proses 4.1 Admin)
    public function rekeningIndex()
    {
        $rekeningList = RekeningHotel::all();
        return view('admin.rekening_hotel', compact('rekeningList'));
    }

    public function rekeningStore(Request $request)
    {
        $validated = $request->validate([
            'nama_bank' => 'required|string|max:50',
            'nomor_rekening' => 'required|string|max:30',
            'atas_nama' => 'required|string|max:100',
        ]);

        $validated['aktif'] = $request->boolean('aktif', true);
        RekeningHotel::create($validated);

        return back()->with('success', 'Rekening bank hotel berhasil ditambahkan.');
    }

    public function rekeningToggle(int $id)
    {
        $rekening = RekeningHotel::findOrFail($id);
        $rekening->update(['aktif' => !$rekening->aktif]);
        return back()->with('success', 'Status tampilan rekening diperbarui.');
    }

    // Layar A8: Kelola Pengguna Sistem (Proses 1.3 / F-17)
    public function penggunaIndex(Request $request)
    {
        $query = Pengguna::withCount('reservasi');
        if ($request->filled('q')) {
            $query->where('nama', 'like', "%{$request->q}%")
                  ->orWhere('email', 'like', "%{$request->q}%");
        }
        $penggunaList = $query->orderBy('id_pengguna')->get();
        return view('admin.kelola_pengguna', compact('penggunaList'));
    }

    public function penggunaToggleStatus(int $id)
    {
        $pengguna = Pengguna::findOrFail($id);
        if ($pengguna->id_pengguna === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        $pengguna->update([
            'status' => $pengguna->status === 'aktif' ? 'nonaktif' : 'aktif',
        ]);
        return back()->with('success', "Status akun {$pengguna->nama} diperbarui.");
    }

    // Layar A9: Laporan Rekonsiliasi & Okupansi (Proses 6.2 & 6.3 / F-20)
    public function laporanIndex(Request $request, AggregateReportService $reportService)
    {
        $laporan = $reportService->aggregateData(
            $request->input('start_date'),
            $request->input('end_date'),
            $request->input('status_reservasi'),
            $request->input('status_bayar'),
            $request->input('id_tipe') ? (int) $request->input('id_tipe') : null
        );
        $tipeKamar = TipeKamar::all();

        return view('admin.laporan', compact('laporan', 'tipeKamar'));
    }

    // Ekspor CSV/Excel Laporan (Proses 6.3)
    public function laporanExportCsv(Request $request, AggregateReportService $reportService)
    {
        $laporan = $reportService->aggregateData(
            $request->input('start_date'),
            $request->input('end_date'),
            $request->input('status_reservasi'),
            $request->input('status_bayar'),
            $request->input('id_tipe') ? (int) $request->input('id_tipe') : null
        );

        $filename = "laporan_reservasi_{$laporan['periode_awal']}_sd_{$laporan['periode_akhir']}.csv";

        $headers = [
         'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($laporan) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Kode Reservasi', 'Tanggal Pesan', 'Tamu', 'Kamar', 'Check-In', 'Check-Out', 'Total Tagihan', 'Status Reservasi', 'Status Pembayaran']);

            foreach ($laporan['transaksi'] as $r) {
                $statusBayar = $r->pembayaran->first()?->status ?? 'belum_unggah';
                fputcsv($handle, [
                    $r->kode_reservasi,
                    $r->created_at->format('d-m-Y H:i'),
                    $r->pengguna->nama,
                    $r->kamar->tipeKamar->nama_tipe . ' #' . $r->kamar->nomor_kamar,
                    $r->tgl_checkin->format('d-m-Y'),
                    $r->tgl_checkout->format('d-m-Y'),
                    $r->total_harga,
                    $r->status,
                    $statusBayar,
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
