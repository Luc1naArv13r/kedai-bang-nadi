<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu', function (Blueprint $table) {
            $table->string('id_menu', 5)->primary();      // contoh: M101
            $table->string('nama_menu', 50);
            $table->string('kategori', 20);                // Paket Lengkap, Menu Pelengkap, Minuman
            $table->string('deskripsi', 255)->nullable();
            $table->unsignedInteger('harga');              // dalam rupiah
            $table->string('foto', 100)->nullable();       // lokasi file foto
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu');
    }
};
