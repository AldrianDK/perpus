<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Petugas extends Model
{
    protected $table = 'petugas';
    protected $primaryKey = 'id_petugas';
    protected $fillable = [
        'nama_petugas',
        'no_hp_petugas',
        'email_petugas'
    ];
    public function peminjaman(){
        return $this->hasMany(Peminjaman::class, 'id_petugas', 'id_petugas');
    }
    public function pengembalian(){
        return $this->hasMany(Pengembalian::class, 'id_petugas', 'id_petugas');
    }
}
