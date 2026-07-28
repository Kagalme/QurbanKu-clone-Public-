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
        Schema::create('log_penimbangan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hewan_qurban_id')
                  ->constrained('hewan_qurbans')
                  ->cascadeOnDelete();
            $table->decimal('berat_kg', 8, 2); // Berat bersih per-timbangan (Kg)
            $table->text('keterangan')->nullable(); // Catatan tambahan
            $table->timestamps();

            // Index for faster lookups by hewan_qurban_id
            $table->index('hewan_qurban_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_penimbangan');
    }
};
