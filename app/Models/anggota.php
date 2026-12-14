<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    protected $table = 'anggota';
    protected $primaryKey = 'id_anggota';
    protected $fillable = ['nama_anggota', 'alamat_anggota', 'no_hp_anggota', 'email_anggota'];
    public function peminjaman(){
        return $this->hasMany(Peminjaman::class, 'id_anggota', 'id_anggota');
    }
}
