<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KoleksiPribadi extends Model
{
    use HasFactory;

    protected $table = 'koleksipribadi';
    protected $fillable = ['UserID', 'BukuID'];

    public function buku()
    {
        // Pastikan model Buku.php sudah ada
        return $this->belongsTo(Buku::class, 'BukuID', 'id');
    }
}