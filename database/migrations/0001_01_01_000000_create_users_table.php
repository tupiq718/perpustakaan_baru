<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('username')->unique(); // Tambahkan ini
    $table->string('password');
    $table->string('email')->unique();
    $table->string('name'); // Ini untuk NamaLengkap
    $table->text('alamat'); // Tambahkan ini
    $table->enum('role', ['administrator', 'petugas', 'peminjam']);
    $table->timestamps();
});
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
