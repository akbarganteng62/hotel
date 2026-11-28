<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';
    public $timestamps = false;

    protected $fillable = [
        'id_reservasi',
        'id_rekening',
        'jumlah_tagihan',
        'jumlah_transfer',
        'nama_pengirim',
        'tgl_transfer',
        'path_bukti',
        'status',
        'created_at',
    ];

    protected $casts = [
        'tgl_transfer' => 'date',
        'created_at' => 'datetime',
    ];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class, 'id_reservasi', 'id_reservasi');
    }

    public function rekening()
    {
        return $this->belongsTo(RekeningHotel::class, 'id_rekening', 'id_rekening');
    }

    public function riwayatVerifikasi()
    {
        return $this->hasMany(RiwayatVerifikasi::class, 'id_pembayaran', 'id_pembayaran')->orderByDesc('waktu_verifikasi');
    }
}
