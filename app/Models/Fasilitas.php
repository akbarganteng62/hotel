<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    protected $table = 'fasilitas';
    protected $primaryKey = 'id_fasilitas';
    public $timestamps = false;

    protected $fillable = ['nama_fasilitas'];

    public function tipeKamar()
    {
        return $this->belongsToMany(
            TipeKamar::class,
            'tipe_kamar_fasilitas',
            'id_fasilitas',
            'id_tipe'
        );
    }
}
