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
    Schema::table('ulasanbuku', function (Blueprint $table) {
        // Tambahkan kolom yang hilang
        $table->integer('UserID')->after('id');
        $table->integer('BukuID')->after('UserID');
        $table->text('Ulasan')->after('BukuID');
        $table->integer('Rating')->after('Ulasan');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ulasanbuku', function (Blueprint $table) {
            //
        });
    }
};
