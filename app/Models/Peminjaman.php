<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';
    protected $guarded = [];

    public function user()
    {
        // Sesuaikan 'UserID' dengan nama kolom foreign key di tabel peminjaman kamu
        return $this->belongsTo(User::class, 'UserID'); 
    }

    public function buku()
    {
        // Sesuaikan 'BukuID' dengan nama kolom foreign key di tabel peminjaman kamu
        return $this->belongsTo(Buku::class, 'BukuID');
    }
}