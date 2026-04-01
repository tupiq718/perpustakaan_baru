<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// TAMBAHKAN BARIS DI BAWAH INI:
use App\Models\Buku;
use App\Models\User;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
   public function index()
{
    // Kita samakan namanya dengan yang ada di file Blade kamu
    $total_buku = \App\Models\Buku::count();
    $total_user = \App\Models\User::count();
    $total_peminjaman = \App\Models\Peminjaman::count();
    $total_ulasan = \App\Models\UlasanBuku::count();

    return view('dashboard', compact(
        'total_buku', 
        'total_user', 
        'total_peminjaman', 
        'total_ulasan'
    ));
}
}