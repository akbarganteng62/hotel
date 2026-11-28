<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekeningHotel extends Model
{
    protected $table = 'rekening_hotel';
    protected $primaryKey = 'id_rekening';
    public $timestamps = false;

    protected $fillable = [
        'nama_bank',
        'nomor_rekening',
        'atas_nama',
        'aktif',
    ];
}
