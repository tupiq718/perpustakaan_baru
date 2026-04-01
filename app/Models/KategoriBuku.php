<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriBuku extends Model
{
    protected $table = 'kategoribuku';
    
    // Pastikan ini sesuai dengan database
    protected $fillable = ['nama_kategori']; 

    public function buku()
    {
        // Gunakan foreign key yang baru: kategoribuku_id
        return $this->hasMany(Buku::class, 'kategoribuku_id', 'id');
    }
}