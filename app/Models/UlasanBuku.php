<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UlasanBuku extends Model
{
    protected $table = 'ulasanbuku'; // Pastikan nama tabelnya kecil semua sesuai database

    // Pakai guarded kosong biar semua kolom bisa diisi (untuk sementara buat testing)
    protected $guarded = []; 

    // Atau kalau mau tetap pakai fillable, pastikan lengkap:
    // protected $fillable = ['UserID', 'BukuID', 'Ulasan', 'Rating', 'BalasanAdmin'];

    public $timestamps = false; // Tambahkan ini kalau tabel kamu nggak punya kolom created_at/updated_at
}