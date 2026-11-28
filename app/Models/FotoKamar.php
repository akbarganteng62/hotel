<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FotoKamar extends Model
{
    protected $table = 'foto_kamar';
    protected $primaryKey = 'id_foto';
    public $timestamps = false;

    protected $fillable = ['id_tipe', 'path_foto', 'keterangan', 'urutan'];

    public function tipeKamar()
    {
        return $this->belongsTo(TipeKamar::class, 'id_tipe', 'id_tipe');
    }
}
