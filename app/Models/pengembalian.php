<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $table = 'pengembalian'; 
    protected $primaryKey = 'id_pengembalian';
    protected $fillable = [
        'id_detail',
        'id_petugas',
        'tgl_pengembalian',
        'denda',
    ];
    public function detail(){
        return $this->belongsTo(Detail_Peminjaman::class, 'id_detail', 'id_detail');
    }
    public function petugas(){
        return $this->belongsTo(Petugas::class, 'id_petugas', 'id_petugas');
    }
}
