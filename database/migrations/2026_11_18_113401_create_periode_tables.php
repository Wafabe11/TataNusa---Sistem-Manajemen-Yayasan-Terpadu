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
        Schema::create('periode', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('unit_pendidikan');
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran');
            $table->string('nama');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->boolean('seluruh_unit')->default(true);
            $table->foreignId('dibuat_oleh')->constrained('users');
            $table->timestamp('dibatalkan_pada')->nullable();
            $table->foreignId('dibatalkan_oleh')->nullable()->constrained('users');
            $table->string('alasan_batal')->nullable();
            $table->timestamps();

            $table->index(['unit_id', 'tanggal_mulai', 'tanggal_selesai']);
        });

        Schema::create('periode_kelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periode');
            $table->foreignId('kelas_id')->constrained('kelas');

            $table->unique(['periode_id', 'kelas_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periode_kelas');
        Schema::dropIfExists('periode');
    }
};
