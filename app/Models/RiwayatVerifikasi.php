<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatVerifikasi extends Model
{
    protected $table = 'riwayat_verifikasi';
    protected $primaryKey = 'id_riwayat';
    public $timestamps = false;

    protected $fillable = [
        'id_pembayaran',
        'id_admin',
        'keputusan',
        'alasan',
        'waktu_verifikasi',
    ];

    protected $casts = [
        'waktu_verifikasi' => 'datetime',
    ];

    public function admin()
    {
        return $this->belongsTo(Pengguna::class, 'id_admin', 'id_pengguna');
    }
        public function pembayaran()
    {
        return $this->belongsTo(Pembayaran::class, 'id_pembayaran', 'id_pembayaran');
    }
}
