<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peralatan_labs', function (Blueprint $table) {
            $table->id(); // ID internal database
            $table->string('kode_alat')->unique(); // ID Alat (contoh: LAB-001)
            $table->string('gambar')->nullable();
            $table->string('nama_alat');
            $table->string('jenis');
            $table->string('kondisi'); // Contoh: Baik, Rusak Ringan, Perlu Kalibrasi
            $table->string('lokasi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peralatan_labs');
    }
};