<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailLayananReservasi extends Model
{
    protected $table = 'detail_layanan_reservasi';
    protected $primaryKey = 'id_detail';
    public $timestamps = false;

    protected $fillable = [
        'id_reservasi',
        'id_layanan',
        'jumlah',
        'harga_satuan',
        'subtotal',
    ];

    public function layanan()
    {
        return $this->belongsTo(LayananTambahan::class, 'id_layanan', 'id_layanan');
    }
}
