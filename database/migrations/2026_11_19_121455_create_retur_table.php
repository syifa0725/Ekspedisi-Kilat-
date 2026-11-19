<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retur', function (Blueprint $table) {
            $table->id();

            $table->foreignId('paket_id')->constrained('paket');
            $table->foreignId('admin_id')->constrained('users');

            $table->text('alasan');
            $table->dateTime('tanggal_retur');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retur');
    }
};