<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log; // Untuk debugging jika perlu

class PetugasController extends Controller
{
    public function index()
    {
        // Mengambil hanya user dengan role petugas
        $petugas = User::where('role', 'petugas')->get();
        return view('petugas.index', compact('petugas'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'alamat' => 'required|string'
        ]);

        // 2. Simpan ke Database
        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'petugas', // Set otomatis sebagai petugas
            'alamat' => $request->alamat,
        ]);

        return redirect()->back()->with('success', 'Akun petugas baru berhasil dibuat!');
    }

    public function update(Request $request, $id)
    {
        // 1. Cari user berdasarkan ID
        $user = User::findOrFail($id);
        
        // 2. Validasi (Email unik kecuali untuk ID user ini sendiri)
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$id,
            'alamat' => 'required|string'
        ]);

        // 3. Update Data Utama
        $user->name = $request->name;
        $user->email = $request->email;
        $user->alamat = $request->alamat;

        // 4. Update password HANYA jika diisi di form
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // 5. Eksekusi simpan
        $user->save();

        return redirect()->back()->with('success', 'Data petugas ' . $user->name . ' berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        
        return redirect()->back()->with('success', 'Petugas telah berhasil dihapus.');
    }
}