<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->string('id_pembayaran', 10)->primary();
            $table->string('id_pesanan', 10);
            $table->string('id_metode', 5);
            $table->unsignedInteger('jumlah_bayar');
            // menunggu, berhasil, gagal, kedaluwarsa
            $table->string('status_pembayaran', 15)->default('menunggu');
            $table->string('order_id_gateway', 50)->nullable(); // hanya untuk pembayaran lewat payment gateway
            $table->dateTime('waktu_bayar')->nullable();
            $table->timestamp('created_at')->nullable();

            $table->foreign('id_pesanan')->references('id_pesanan')->on('pesanan')->cascadeOnDelete();
            $table->foreign('id_metode')->references('id_metode')->on('metode_pembayaran')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
