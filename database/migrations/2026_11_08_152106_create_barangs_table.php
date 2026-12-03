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
        Schema::create('barangs', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang', 50)->unique();
            $table->string('nama_barang', 100);
            $table->text('deskripsi')->nullable();
            $table->string('kondisi', 50);
            $table->string('status', 30); // 'Tersedia', 'Dipinjam'
            $table->string('lokasi', 100)->nullable(); // <-- TAMBAHKAN KOLOM LOKASI DI SINI
            $table->string('qr_code', 255)->nullable();
            $table->string('gambar')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};
