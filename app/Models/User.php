<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable; // HasApiTokens dihapus karena bikin error

    /**
     * Properti yang boleh diisi secara massal.
     * Sudah termasuk username dan role agar tidak error SQL lagi.
     */
protected $fillable = [
    'name',
    'username',
    'email',
    'password',
    'role',
    'alamat', // <--- Tambahkan ini agar alamat bisa disimpan
];

    /**
     * Menyembunyikan data sensitif saat data user dipanggil.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Melakukan enkripsi otomatis (hashing) pada password.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}