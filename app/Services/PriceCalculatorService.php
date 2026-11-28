<?php

namespace App\Services;

use App\Models\LayananTambahan;
use Carbon\Carbon;

/**
 * DFD Level 3 - Proses 3.3 Hitung Total Harga (F-08)
 */
class PriceCalculatorService
{
    public function calculateTotal(float $hargaPerMalam, string $tglCheckin, string $tglCheckout, array $selectedServices = []): array
    {
        // 3.3.1 Hitung Malam
        $checkin = Carbon::parse($tglCheckin)->startOfDay();
        $checkout = Carbon::parse($tglCheckout)->startOfDay();
        $jumlahMalam = max(1, $checkin->diffInDays($checkout));

        // 3.3.2 Biaya Kamar
        $biayaKamar = $hargaPerMalam * $jumlahMalam;

        // 3.3.3 Biaya Layanan Tambahan
        $biayaLayanan = 0;
        $detailLayanan = [];

        foreach ($selectedServices as $idLayanan => $jumlah) {
            $qty = (int) $jumlah;
            if ($qty > 0) {
                $layanan = LayananTambahan::find($idLayanan);
                if ($layanan && $layanan->aktif) {
                    $subtotal = $layanan->harga * $qty;
                    $biayaLayanan += $subtotal;
                    $detailLayanan[] = [
                        'id_layanan' => $layanan->id_layanan,
                        'nama_layanan' => $layanan->nama_layanan,
                        'satuan' => $layanan->satuan,
                        'jumlah' => $qty,
                        'harga_satuan' => $layanan->harga,
                        'subtotal' => $subtotal,
                    ];
                }
            }
        }

        // 3.3.4 Total Harga
        $totalHarga = $biayaKamar + $biayaLayanan;

        return [
            'jumlah_malam' => $jumlahMalam,
            'biaya_kamar' => $biayaKamar,
            'biaya_layanan' => $biayaLayanan,
            'detail_layanan' => $detailLayanan,
            'total_harga' => $totalHarga,
        ];
    }
}
