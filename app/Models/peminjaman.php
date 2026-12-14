<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id_peminjaman';
    protected $fillable = [
        'id_anggota',
        'id_petugas',
        'tgl_pinjam',
    ];
    public function anggota(){
        return $this->belongsTo(Anggota::class, 'id_anggota', 'id_anggota');
    }
    public function petugas(){
        return $this->belongsTo(Petugas::class, 'id_petugas', 'id_petugas');
    }
    public function detail(){
        return $this->hasMany(Detail_Peminjaman::class, 'id_peminjaman', 'id_peminjaman');
    }
}
