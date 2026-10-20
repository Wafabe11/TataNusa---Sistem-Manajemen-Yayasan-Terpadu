<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('kelas_siswa', function (Blueprint $table) {
            $table->date('tanggal_mulai')->nullable()->after('siswa_id');
            $table->date('tanggal_berakhir')->nullable()->after('tanggal_mulai');
            // Indeks pengganti: unique lama sedang dipakai foreign key kelas_id
            $table->index(['kelas_id', 'siswa_id']);
        });

        // Data lama dianggap mulai pada tanggal keanggotaan dibuat
        DB::table('kelas_siswa')
            ->whereNull('tanggal_mulai')
            ->update(['tanggal_mulai' => DB::raw('COALESCE(DATE(created_at), CURDATE())')]);

        Schema::table('kelas_siswa', function (Blueprint $table) {
            // Siswa boleh keluar lalu masuk lagi ke kelas yang sama pada periode berbeda
            $table->dropUnique(['kelas_id', 'siswa_id']);
            $table->date('tanggal_mulai')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        // Gagal jika sudah ada siswa dengan lebih dari satu periode di kelas yang sama
        Schema::table('kelas_siswa', function (Blueprint $table) {
            $table->unique(['kelas_id', 'siswa_id']);
            $table->dropIndex(['kelas_id', 'siswa_id']);
            $table->dropColumn(['tanggal_mulai', 'tanggal_berakhir']);
        });
    }
};
