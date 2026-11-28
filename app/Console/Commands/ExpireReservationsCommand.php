<?php

namespace App\Console\Commands;

use App\Models\Reservasi;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ExpireReservationsCommand extends Command
{
    protected $signature = 'reservasi:expire';
    protected $description = 'Membatalkan otomatis reservasi menunggu_pembayaran yang melewati batas_bayar tanpa bukti menunggu verifikasi';

    public function handle(): int
    {
        $now = Carbon::now('Asia/Jakarta');

        $expired = Reservasi::where('status', 'menunggu_pembayaran')
            ->where('batas_bayar', '<', $now)
            ->whereDoesntHave('pembayaran', function ($q) {
                $q->where('status', 'menunggu_verifikasi');
            })
            ->get();

        foreach ($expired as $res) {
            $res->update([
                'status' => 'batal',
                'dibatalkan_oleh' => 'sistem',
                'alasan_batal' => 'Melewati batas waktu pembayaran 24 jam',
            ]);
        }

        $this->info("Total reservasi dibatalkan otomatis: {$expired->count()}");
        return self::SUCCESS;
    }
}
