<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservasi', function (Blueprint $table) {
            // FK ke users -> siapa admin yang approve kehadiran pelanggan.
            // nullOnDelete: kalau akun admin dihapus, histori reservasi tetap ada,
            // cuma approved_by-nya jadi null (bukan ikut kehapus).
            $table->foreignId('approved_by')
                ->nullable()
                ->after('status_kehadiran')
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('approved_at')->nullable()->after('approved_by');
        });
    }

    public function down(): void
    {
        Schema::table('reservasi', function (Blueprint $table) {
            $table->dropConstrainedForeignId('approved_by');
            $table->dropColumn('approved_at');
        });
    }
};