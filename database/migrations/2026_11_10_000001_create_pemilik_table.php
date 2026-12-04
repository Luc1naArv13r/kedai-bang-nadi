<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemilik', function (Blueprint $table) {
            $table->increments('id_pemilik');
            $table->string('nama', 50);
            $table->string('username', 30)->unique();
            $table->string('password', 255); // disimpan dalam bentuk hash
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemilik');
    }
};
