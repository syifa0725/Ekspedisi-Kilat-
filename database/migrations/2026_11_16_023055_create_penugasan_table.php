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
        Schema::create('penugasan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('paket_id')
            ->constrained('paket')
            ->restrictOnDelete();

            $table->foreignId('kurir_id')
            ->constrained('users')
            ->restrictOnDelete();

            $table->dateTime('tanggal_penugasan')->useCurrent();

            $table->enum('status_penugasan', [
                'Aktif',
                'Selesai',
                'Dibatalkan'
            ])->default('Aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penugasan');
    }
};
