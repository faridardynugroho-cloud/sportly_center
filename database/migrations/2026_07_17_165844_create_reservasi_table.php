<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_reservasi', 50)->unique();
            $table->foreignId('pelanggan_id')->constrained('pelanggan')->cascadeOnDelete();
            $table->foreignId('lapangan_id')
                ->constrained('lapangan')
                ->restrictOnDelete();
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->decimal('total_harga', 12, 2);
            $table->enum('status_bermain', [
                'Belum Dimulai',
                'Sedang Berlangsung',
                'Selesai',
            ])->default('Belum Dimulai');
            $table->enum('status_kehadiran', [
                'Belum Hadir',
                'Hadir',
                'Tidak Hadir',
            ])->default('Belum Hadir');
            $table->timestamps();

            // Index gabungan ini yang dipakai buat query cek double booking
            // (WHERE lapangan_id = ? AND tanggal = ?)
            $table->index(['lapangan_id', 'tanggal']);
            $table->index('status_bermain');
            $table->index('status_kehadiran');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};