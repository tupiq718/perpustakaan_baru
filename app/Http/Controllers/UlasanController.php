<?php

namespace App\Http\Controllers;
use App\Models\UlasanBuku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UlasanController extends Controller {
    // Ganti bagian ini di UlasanController.php
public function store(Request $request)
{
    $request->validate([
        'BukuID' => 'required',
        'Ulasan' => 'required',
        'Rating' => 'required|numeric|min:1|max:5',
    ]);

    // Gunakan langsung tanpa \App\Models\ karena sudah di-import di atas
    UlasanBuku::create([
        'UserID' => Auth::id(), // Pakai Auth::id() lebih stabil
        'BukuID' => $request->BukuID,
        'Ulasan' => $request->Ulasan,
        'Rating' => $request->Rating,
    ]);

    return back()->with('success', 'Ulasan berhasil dikirim!');
}

// Fungsi untuk Admin Membalas
public function balas(Request $request, $id)
{
    $request->validate([
        'balasan' => 'required|string',
    ]);

    $peminjaman = Peminjaman::findOrFail($id);
    $ulasan = UlasanBuku::where('BukuID', $peminjaman->BukuID)
                        ->where('UserID', $peminjaman->UserID)
                        ->first();

    if ($ulasan) {
        // CEK: Jika sudah ada balasan, jangan izinkan balas lagi
        if ($ulasan->BalasanAdmin) {
            return redirect()->back()->with('error', 'Ulasan ini sudah dibalas sebelumnya.');
        }

        // Ambil role user yang sedang login (administrator atau petugas)
        // Pastikan pengecekan string sesuai dengan isi kolom 'role' di tabel users kamu
        $userRole = auth()->user()->role; 
        
        // Logika penentuan label (Sesuaikan dengan string role di DB kamu)
        if ($userRole == 'administrator' || $userRole == 'admin') {
            $label = 'Admin';
        } else {
            $label = 'Petugas';
        }

        $ulasan->update([
            'BalasanAdmin' => "($label): " . $request->balasan
        ]);

        return redirect()->back()->with('success', 'Balasan berhasil dikirim sebagai ' . $label);
    }

    return redirect()->back()->with('error', 'Data ulasan tidak ditemukan.');
}
}
