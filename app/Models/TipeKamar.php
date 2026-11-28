<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipeKamar extends Model
{
    protected $table = 'tipe_kamar';
    protected $primaryKey = 'id_tipe';
    public $timestamps = false;

    protected $fillable = [
        'nama_tipe',
        'deskripsi',
        'kapasitas',
        'harga_per_malam',
    ];

    public function kamar()
    {
        return $this->hasMany(Kamar::class, 'id_tipe', 'id_tipe');
    }

    public function fotoKamar()
    {
        return $this->hasMany(FotoKamar::class, 'id_tipe', 'id_tipe')->orderBy('urutan');
    }

    public function fasilitas()
    {
        return $this->belongsToMany(
            Fasilitas::class,
            'tipe_kamar_fasilitas',
            'id_tipe',
            'id_fasilitas'
        );
    }
}
