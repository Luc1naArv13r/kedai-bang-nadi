<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->string('id_pesanan', 10);
            $table->string('id_menu', 5);
            $table->unsignedSmallInteger('jumlah');
            $table->string('catatan', 100)->nullable();    // mis. sambal dipisah
            $table->unsignedInteger('subtotal');           // jumlah x harga menu

            $table->primary(['id_pesanan', 'id_menu']);    // kunci gabungan
            $table->foreign('id_pesanan')->references('id_pesanan')->on('pesanan')->cascadeOnDelete();
            $table->foreign('id_menu')->references('id_menu')->on('menu')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pesanan');
    }
};
