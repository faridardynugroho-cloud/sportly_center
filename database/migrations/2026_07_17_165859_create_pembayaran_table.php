<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservasi_id')
                ->unique()
                ->constrained('reservasi')
                ->cascadeOnDelete();
            $table->string('order_id', 100)->nullable()->unique();
            $table->enum('jenis_pembayaran', ['DP', 'Lunas']);
            $table->decimal('nominal', 12, 2);
            $table->enum('status', ['Pending', 'Paid', 'Failed', 'Expired'])->default('Pending');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};