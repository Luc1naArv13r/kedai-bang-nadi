<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->string('id_pesanan', 10)->primary();   // contoh: P0001
            $table->string('nama_pemesan', 50);
            $table->string('nomor_meja', 5)->nullable();
            $table->unsignedSmallInteger('jumlah_item');   // jumlah seluruh item dalam pesanan
            $table->unsignedInteger('total_harga');        // total pembayaran
            // menunggu_pembayaran, dibayar, diproses, selesai, dibatalkan
            $table->string('status_pesanan', 20)->default('menunggu_pembayaran');
            $table->dateTime('waktu_pesan');
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
