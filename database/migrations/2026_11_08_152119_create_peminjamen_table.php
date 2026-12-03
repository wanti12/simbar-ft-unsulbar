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
        Schema::create('peminjamans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('barang_id')->constrained('barangs')->onDelete('cascade');
            $table->dateTime('waktu_mulai');
            $table->dateTime('batas_pengembalian');
            $table->dateTime('waktu_pengembalian')->nullable();
            $table->text('keperluan');
            $table->string('status', 30)->default('Pending'); // 'Pending', 'Disetujui', 'Ditolak', 'Dibatalkan', 'Dikembalikan'
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjamans');
    }
};