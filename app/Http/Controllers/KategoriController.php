<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KategoriBuku;

class KategoriController extends Controller
{
    public function index()
    {
        // Mengambil semua data kategori
        $kategori = KategoriBuku::all();
        return view('kategori.index', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|min:3'
        ]);

        // Proses simpan ke database
        KategoriBuku::create([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        KategoriBuku::destroy($id);
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus!');
    }
}