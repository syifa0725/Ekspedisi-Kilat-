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
        Schema::create('paket', function (Blueprint $table) {
            $table->id();
             $table->foreignId('pelanggan_id')
              ->constrained('pelanggan')
              ->restrictOnDelete();
             $table->foreignId('tarif_id')
              ->nullable()
              ->constrained('tarif')
              ->nullOnDelete(); 

            $table->string('nomor_resi')->unique();
            $table->string('nama_penerima');
            $table->string('telepon_penerima');
            $table->text('alamat_penerima');
            $table->string('kota_tujuan');

            $table->string('zona');
            $table->boolean('zona_manual')->default(false);

            $table->decimal('berat', 8, 2)->nullable();
            $table->unsignedInteger('berat_tagihan')->nullable();
            $table->boolean('perlu_verifikasi')->default(false);
            
            $table->enum('jenis_layanan', ['Reguler', 'Express']);
            $table->enum('status', [
                'Diterima',
                'Transit',
                'Dikirim',
                'Terkirim',
                'Gagal Kirim',
                'Retur'
            ])->default('Diterima');

            $table->decimal('nilai_cod', 12, 2)->default(0);
            $table->decimal('biaya_cod', 12, 2)->default(0);

            $table->string('metode_pembayaran');

            $table->integer('jumlah_gagal')->default(0);
            $table->dateTime('tanggal_masuk')->usecurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paket');
    }
};
