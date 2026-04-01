<?php

namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
   public function run(): void
{
User::create([
    'username' => 'admin',
    'name' => 'Administrator',
    'email' => 'admin@perpus.com',
    'password' => Hash::make('password'),
    'role' => 'administrator',
    'alamat' => 'wagir'
]);

    User::create([
        'username' => 'petugas',
        'name' => 'Petugas Jaga',
        'email' => 'petugas@perpus.com',
        'password' => Hash::make('password'),
        'role' => 'petugas',
        'alamat' => 'Meja Informasi' 
    ]);

    User::create([
        'username' => 'siswa1',
        'name' => 'Peminjam Siswa',
        'email' => 'siswa@perpus.com',
        'password' => Hash::make('password'),
        'role' => 'peminjam',
        'alamat' => 'Kelas XII RPL' 
    ]);
}
}
