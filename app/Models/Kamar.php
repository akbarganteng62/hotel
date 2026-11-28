<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $table = 'kamar';
    protected $primaryKey = 'id_kamar';
    public $timestamps = false;

    protected $fillable = [
        'id_tipe',
        'nomor_kamar',
        'lantai',
        'status',
    ];

    public function tipeKamar()
    {
        return $this->belongsTo(TipeKamar::class, 'id_tipe', 'id_tipe');
    }

    public function reservasi()
    {
        return $this->hasMany(Reservasi::class, 'id_kamar', 'id_kamar');
    }
}
