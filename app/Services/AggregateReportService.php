<?php

namespace App\Services;

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use Carbon\Carbon;

/**
 * DFD Level 2 - Proses 6.1 Agregasi Data (F-19, F-20)
 */
class AggregateReportService
{
    public function aggregateData(?string $startDate = null, ?string $endDate = null, ?string $statusReservasi = null, ?string $statusBayar = null, ?int $idTipe = null): array
    {
        $start = $startDate ? Carbon::parse($startDate)->startOfDay() : Carbon::now('Asia/Jakarta')->startOfMonth();
        $end = $endDate ? Carbon::parse($endDate)->endOfDay() : Carbon::now('Asia/Jakarta')->endOfMonth();

        $query = Reservasi::with(['pengguna', 'kamar.tipeKamar', 'pembayaran'])
            ->whereBetween('created_at', [$start, $end]);

        if ($statusReservasi) {
            $query->where('status', $statusReservasi);
        }

        if ($idTipe) {
            $query->whereHas('kamar', fn($q) => $q->where('id_tipe', $idTipe));
        }

        if ($statusBayar) {
            $query->whereHas('pembayaran', fn($q) => $q->where('status', $statusBayar));
        }

        $reservasiList = $query->orderByDesc('created_at')->get();

        $totalKamarAktif = Kamar::where('status', '!=', 'nonaktif')->count();
        $kamarTerisi = Kamar::where('status', 'terisi')->count();
        $okupansiPersen = $totalKamarAktif > 0 ? round(($kamarTerisi / $totalKamarAktif) * 100, 1) : 0;

        $menungguVerifikasi = Pembayaran::where('status', 'menunggu_verifikasi')->count();

        $pendapatanTervalidasi = $reservasiList
            ->whereIn('status', ['terkonfirmasi', 'check_in', 'check_out'])
            ->sum('total_harga');

        return [
            'periode_awal' => $start->format('Y-m-d'),
            'periode_akhir' => $end->format('Y-m-d'),
            'total_reservasi' => $reservasiList->count(),
            'total_kamar_aktif' => $totalKamarAktif,
            'kamar_terisi' => $kamarTerisi,
            'okupansi_persen' => $okupansiPersen,
            'menunggu_verifikasi' => $menungguVerifikasi,
            'pendapatan_tervalidasi' => $pendapatanTervalidasi,
            'rata_rata_pemesanan' => $reservasiList->count() > 0 ? round($pendapatanTervalidasi / $reservasiList->count(), 0) : 0,
            'transaksi' => $reservasiList,
        ];
    }
}
