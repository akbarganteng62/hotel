<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use Notifiable;

    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';

    protected $fillable = [
        'nama',
        'email',
        'no_telepon',
        'password_hash',
        'role',
        'status',
    ];

    protected $hidden = [
        'password_hash',
    ];

    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function reservasi()
    {
        return $this->hasMany(Reservasi::class, 'id_pengguna', 'id_pengguna');
    }

    public function riwayatVerifikasi()
    {
        return $this->hasMany(RiwayatVerifikasi::class, 'id_admin', 'id_pengguna');
    }
}
