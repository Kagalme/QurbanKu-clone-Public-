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
        Schema::table('wargas', function (Blueprint $table) {
            $table->enum('status_distribusi', ['belum_terima', 'sudah_terima'])->default('belum_terima')->after('alamat');
        });

        Schema::table('shohibuls', function (Blueprint $table) {
            $table->enum('status_distribusi', ['belum_terima', 'sudah_terima'])->default('belum_terima')->after('status_pembayaran');
            $table->string('bukti_penerimaan')->nullable()->after('status_distribusi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wargas', function (Blueprint $table) {
            $table->dropColumn('status_distribusi');
        });

        Schema::table('shohibuls', function (Blueprint $table) {
            $table->dropColumn(['status_distribusi', 'bukti_penerimaan']);
        });
    }
};
