<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\KategoriBuku;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function daftarBuku(Request $request)
    {
        $selectedKategori = $request->query('kategori');
        $query = Buku::with('kategori');

        if ($selectedKategori) {
            $query->where('kategoribuku_id', $selectedKategori);
        }

        $buku = $query->get();
        $listKategori = KategoriBuku::all();

        return view('siswa.daftar_buku', compact('buku', 'listKategori'));
    }

    // Halaman Verifikasi untuk ADMIN & PETUGAS
    public function index()
    {
        // Admin & Petugas melihat semua data untuk diverifikasi
        $peminjaman = Peminjaman::with(['user', 'buku.kategori'])
            ->latest()
            ->get()
            ->map(function ($item) {
                $hariIni = Carbon::now()->startOfDay();
                // Menggunakan kolom TanggalPengembalian sebagai batas waktu/deadline
                $tglDeadline = Carbon::parse($item->TanggalPengembalian)->startOfDay();
                $item->sisa_hari = $hariIni->diffInDays($tglDeadline, false);
                return $item;
            });

        return view('peminjaman.index', compact('peminjaman'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'BukuID' => 'required|exists:buku,id',
            'durasi' => 'required|numeric|min:1|max:14'
        ]);

        $durasi = (int) $request->durasi;

        Peminjaman::create([
            'UserID' => Auth::id(),
            'BukuID' => $request->BukuID,
            'TanggalPeminjaman' => now()->format('Y-m-d'),
            // Ini berfungsi sebagai BATAS KEMBALI
            'TanggalPengembalian' => now()->addDays($durasi)->format('Y-m-d'),
            'StatusPeminjaman' => 'Dipinjam',
        ]);

        // Setelah pinjam, arahkan ke riwayat milik siswa sendiri, bukan halaman admin
        return redirect()->route('peminjam.riwayat')->with('success', 'Permintaan peminjaman berhasil dikirim!');
    }

    // Fungsi ini hanya dijalankan oleh ADMIN / PETUGAS
    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $tgl_sekarang = now()->startOfDay();
        $deadline = Carbon::parse($peminjaman->TanggalPengembalian)->startOfDay();
        $denda = 0;

        // Hitung denda jika terlambat dari batas kembali
        if ($tgl_sekarang->gt($deadline)) {
            $selisih_hari = $tgl_sekarang->diffInDays($deadline);
            $denda = $selisih_hari * 1000;
        }

        $peminjaman->update([
            'StatusPeminjaman' => 'Sudah Kembali',
            // Update TanggalPengembalian menjadi tanggal SEKARANG (saat dikembalikan)
            'TanggalPengembalian' => $tgl_sekarang->format('Y-m-d'),
            'Denda' => $denda
        ]);

        return back()->with('success', "Buku Berhasil Dikembalikan. Denda: Rp " . number_format($denda, 0, ',', '.'));
    }

    public function show($id)
    {
        $buku = Buku::with('kategori')->findOrFail($id);
        return view('siswa.detail_buku', compact('buku'));
    }

    // Halaman Riwayat Khusus SISWA
    public function riwayatSaya()
    {
        // Pastikan nama variabelnya '$riwayat' agar cocok dengan Blade kamu (@foreach($riwayat as $r))
        $riwayat = Peminjaman::with('buku')
            ->where('UserID', auth()->id())
            ->latest()
            ->get();

        return view('peminjaman.riwayat_siswa', compact('riwayat'));
    }

    public function ajukanPengembalian($id)
    {
        $data = Peminjaman::findOrFail($id);
        $data->update([
            'StatusPeminjaman' => 'Proses Kembali',
            'TanggalPengembalian' => \Carbon\Carbon::now()->toDateString()
        ]);

        return redirect()->back()->with('success', 'Berhasil mengajukan pengembalian!');
    }
}