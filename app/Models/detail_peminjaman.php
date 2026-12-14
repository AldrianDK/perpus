<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Detail_Peminjaman extends Model
{
    protected $table = 'detail_peminjaman';
    protected $primaryKey = 'id_detail';
    protected $fillable = [
        'id_peminjaman',
        'id_buku',
        'tgl_jatuhtempo',
    ];
    public function peminjaman(){
        return $this->belongsTo(Peminjaman::class, 'id_peminjaman', 'id_peminjaman');
    }
    public function buku(){
        return $this->belongsTo(Buku::class, 'id_buku', 'id_buku');
    }
    public function pengembalian(){
        return $this->hasOne(Pengembalian::class, 'id_detail', 'id_detail');
    }
}
