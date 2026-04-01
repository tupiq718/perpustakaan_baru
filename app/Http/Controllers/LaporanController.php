<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman; 
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Menampilkan halaman laporan dengan filter tanggal.
     * Pastikan view menggunakan variabel $laporan untuk looping.
     */
    public function index(Request $request)
    {
        // 1. Ambil input tanggal dari form filter di view
        $tglMulai = $request->query('tgl_mulai');
        $tglSelesai = $request->query('tgl_selesai');

        // 2. Buat query dasar dengan eager loading relasi user dan buku
        $query = Peminjaman::with(['user', 'buku']); 

        // 3. Logika filter: Hanya jalankan jika kedua tanggal diisi
        if ($tglMulai && $tglSelesai) {
            // Memfilter berdasarkan kolom TanggalPeminjaman di database
            $query->whereBetween('TanggalPeminjaman', [$tglMulai, $tglSelesai]);
        }

        // 4. Ambil data dengan urutan terbaru agar status 'Sudah Kembali' muncul dengan benar
        $laporan = $query->orderBy('TanggalPeminjaman', 'desc')->get();

        return view('laporan.index', compact('laporan'));
    }

    /**
     * Menghasilkan halaman cetak laporan (PDF/Print).
     * Filter harus sama dengan fungsi index agar data yang dicetak akurat.
     */
    public function cetak(Request $request)
    {
        $tglMulai = $request->query('tgl_mulai');
        $tglSelesai = $request->query('tgl_selesai');

        $query = Peminjaman::with(['user', 'buku']);

        // Terapkan filter yang sama untuk cetak agar hasil sinkron
        if ($tglMulai && $tglSelesai) {
            $query->whereBetween('TanggalPeminjaman', [$tglMulai, $tglSelesai]);
        }

        // Mengambil data untuk dikirim ke view cetak
        $laporan = $query->orderBy('TanggalPeminjaman', 'desc')->get();
        
        return view('laporan.cetak', compact('laporan'));
    }
}