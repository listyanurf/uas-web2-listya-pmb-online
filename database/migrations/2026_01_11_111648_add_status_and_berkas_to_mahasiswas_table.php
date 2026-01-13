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
    Schema::table('mahasiswas', function (Blueprint $table) {
        // Menambahkan kolom baru
        $table->string('berkas_ijazah')->nullable()->after('foto');
        $table->enum('status', ['pending', 'diverifikasi', 'ditolak'])->default('pending')->after('berkas_ijazah');
        $table->string('nomor_ujian')->nullable()->after('status');
    });
}

public function down(): void
{
    Schema::table('mahasiswas', function (Blueprint $table) {
        // Menghapus kolom jika rollback
        $table->dropColumn(['berkas_ijazah', 'status', 'nomor_ujian']);
    });
}
};
