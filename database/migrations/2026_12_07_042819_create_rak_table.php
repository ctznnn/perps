<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rak', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();      // contoh: A-01, B-02
            $table->string('nama');                // contoh: Rak Fiksi Lantai 1
            $table->string('lokasi')->nullable();  // contoh: Lantai 1 - Sayap Kiri
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rak');
    }
};
