<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';
    protected $primaryKey = 'id';

    // Sesuaikan dengan nama kolom di screenshot image_e3aedb.jpg
// Di dalam class Buku extends Model

protected $fillable = [
    'judul', 'penulis', 'penerbit', 'tahun_terbit', 'deskripsi', 
    'kategoribuku_id' // Ganti dari 'ku' menjadi ini
];

public function kategori()
{
    // 'kategoribuku_id' adalah nama kolom baru di tabel buku
    // 'id' adalah nama kolom primary key di tabel kategoribuku
    return $this->belongsTo(KategoriBuku::class, 'kategoribuku_id', 'id');
}
}