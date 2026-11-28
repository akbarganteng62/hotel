<?php

namespace App\Services;

use App\Models\Reservasi;
use Carbon\Carbon;

/**
 * Format Kode Reservasi: RSV-YYYYMMDD-NNN (DPPL 2.2.1)
 */
class ReservationCodeService
{
    public function generateCode(): string
    {
        $today = Carbon::now('Asia/Jakarta')->format('Ymd');
        $prefix = "RSV-{$today}-";

        $lastReservation = Reservasi::where('kode_reservasi', 'like', "{$prefix}%")
            ->orderByDesc('kode_reservasi')
            ->first();

        $nextNumber = 1;
        if ($lastReservation) {
            $lastSeq = (int) substr($lastReservation->kode_reservasi, -3);
            $nextNumber = $lastSeq + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }
}
