<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\KategoriBuku;

class BukuController extends Controller{

    public function index(Request $request)
    {
        // 1. Ambil ID kategori dari parameter URL (contoh: ?kategori_id=1)
        $selectedKategori = $request->query('kategori_id');

        // 2. Mulai query buku dengan relasi kategori
        $query = Buku::with('kategori');

        // 3. JIKA ada kategori yang dipilih, filter datanya
        if ($selectedKategori) {
            $query->where('kategoribuku_id', $selectedKategori);
        }

        // 4. Eksekusi query
        $buku = $query->get();

        // 5. Ambil semua kategori untuk ditampilkan sebagai tombol filter
        $listKategori = KategoriBuku::all();

        return view('buku.index', compact('buku', 'listKategori')); 
    }
    
    // ... fungsi store, create, dll tetap sama


    /**
     * Menampilkan form tambah buku baru.
     */
    public function create()
    {
        // Mengambil semua data kategori untuk isi dropdown di form
        $kategori = KategoriBuku::all();
        return view('buku.create', compact('kategori'));
    }

    /**
     * Menyimpan data buku baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'kategoribuku_id' => 'required|exists:kategoribuku,id',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun_terbit' => 'required|numeric',
        ]);

        // Pastikan model Buku sudah memiliki fillable 'kategoribuku_id'
        Buku::create($request->all());

        return redirect()->route('buku.index')->with('success', 'Buku berhasil disimpan!');
    }

    /**
     * Menampilkan form edit buku.
     */
    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        // Kita juga perlu mengambil data kategori agar bisa dipilih ulang saat edit
        $kategori = KategoriBuku::all();
        
        return view('buku.edit', compact('buku', 'kategori'));
    }

    /**
     * Menyimpan perubahan data buku.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',   
            'tahun_terbit' => 'required|numeric',
        ]);

        $buku = Buku::findOrFail($id);
        $buku->update($request->all());

        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui!');
    }

    /**
     * Menghapus data buku.
     */
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus!');
    }

    /**
     * Menampilkan katalog buku untuk sisi Siswa.
     */
   public function daftarBuku(Request $request)
{
    // Ambil ID kategori dari filter (jika ada)
    $selectedKategori = $request->query('kategori');

    // Query buku dengan relasi 'kategori'
    $query = \App\Models\Buku::with('kategori');

    if ($selectedKategori) {
        $query->where('kategoribuku_id', $selectedKategori);
    }

    $buku = $query->get();
    
    // Ambil semua kategori untuk tombol filter
    $listKategori = \App\Models\KategoriBuku::all();

    return view('siswa.daftar_buku', compact('buku', 'listKategori'));
}
}