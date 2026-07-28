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
        Schema::create('hewan_qurbans', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis', ['sapi', 'kambing', 'domba', 'kerbau'])->default('sapi');
            $table->string('nama'); // Nama/kode hewan
            $table->decimal('berat', 8, 2); // Berat dalam kg
            $table->decimal('harga', 15, 2); // Harga dalam rupiah
            $table->string('gambar')->nullable(); // Nama file gambar
            $table->string('warna')->nullable(); // Warna hewan
            $table->string('usia')->nullable(); // Usia hewan
            $table->enum('kesehatan', ['sehat', 'sakit', 'dalam_perawatan'])->default('sehat');
            $table->text('keterangan')->nullable(); // Keterangan tambahan
            $table->enum('status', ['tersedia', 'terjual', 'disembelih'])->default('tersedia');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hewan_qurbans');
    }
};
