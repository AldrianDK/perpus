<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';
    protected $primaryKey = 'id_buku';
    protected $fillable = ['kode_buku','id_kategori', 'judul_buku', 'penulis', 'penerbit', 'thn_terbit', 'stok', 'deskripsi'];
    public function kategori(){
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }
    public function detail(){
        return $this->hasMany(Detail_Peminjaman::class, 'id_buku', 'id_buku');
    }
}
