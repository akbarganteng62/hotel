<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $table = 'reservasi';
    protected $primaryKey = 'id_reservasi';

    protected $fillable = [
        'kode_reservasi',
        'id_pengguna',
        'id_kamar',
        'tgl_checkin',
        'tgl_checkout',
        'jumlah_tamu',
        'harga_kamar_per_malam',
        'total_harga',
        'status',
        'batas_bayar',
        'dibatalkan_oleh',
        'alasan_batal',
        'waktu_checkin',
        'waktu_checkout',
    ];

    protected $casts = [
        'tgl_checkin' => 'date',
        'tgl_checkout' => 'date',
        'batas_bayar' => 'datetime',
        'waktu_checkin' => 'datetime',
        'waktu_checkout' => 'datetime',
    ];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function kamar()
    {
        return $this->belongsTo(Kamar::class, 'id_kamar', 'id_kamar');
    }

    public function detailLayanan()
    {
        return $this->hasMany(DetailLayananReservasi::class, 'id_reservasi', 'id_reservasi');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'id_reservasi', 'id_reservasi')->orderByDesc('created_at');
    }
}
