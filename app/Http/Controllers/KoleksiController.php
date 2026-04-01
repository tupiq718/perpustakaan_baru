<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KoleksiPribadi;
use Illuminate\Support\Facades\Auth;

class KoleksiController extends Controller
{
    public function index()
    {
        // Mengambil data koleksi beserta data buku (Eager Loading)
        $koleksi = KoleksiPribadi::with('buku')
                    ->where('UserID', Auth::id())
                    ->get();

        return view('siswa.koleksi', compact('koleksi'));
    }

    public function store(Request $request)
    {
        $request->validate(['buku_id' => 'required']);

        $cek = KoleksiPribadi::where('UserID', Auth::id())
                             ->where('BukuID', $request->buku_id)
                             ->exists();

        if (!$cek) {
            KoleksiPribadi::create([
                'UserID' => Auth::id(),
                'BukuID' => $request->buku_id
            ]);
            return redirect()->back()->with('success', 'Buku ditambahkan ke koleksi!');
        }
        return redirect()->back()->with('info', 'Buku sudah ada di koleksi.');
    }

    public function destroy($id)
    {
        $koleksi = KoleksiPribadi::where('id', $id)
                                 ->where('UserID', Auth::id())
                                 ->firstOrFail();
        $koleksi->delete();

        return redirect()->back()->with('success', 'Buku berhasil dihapus dari koleksi.');
    }
}