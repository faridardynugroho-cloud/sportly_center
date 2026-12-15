<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->enum('status_pelunasan', ['Lunas', 'Belum Lunas'])
                ->default('Belum Lunas')
                ->after('status');
        });

        // Backfill data lama: yang jenisnya Lunas otomatis ditandai Lunas
        DB::table('pembayaran')
            ->where('jenis_pembayaran', 'Lunas')
            ->update(['status_pelunasan' => 'Lunas']);
    }

    public function down(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->dropColumn('status_pelunasan');
        });
    }
};