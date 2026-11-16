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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('username')->nullable()->unique();
            $table->string('password');
            $table->string('kode_kurir')->nullable()->unique();
            $table->string('nomor_telepon')->nullable();

            $table->enum('role', [
                'admin',
                'manajer',
                'kurir'
            ]);

            $table->boolean('status_aktif')->default(true);
            $table->boolean('wajib_ganti_password')->default(false);

            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
