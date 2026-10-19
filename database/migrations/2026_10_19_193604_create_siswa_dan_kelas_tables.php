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
        Schema::create('siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('unit_pendidikan');
            $table->string('nis_nim', 50);
            $table->string('nama_lengkap');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['unit_id', 'nis_nim']);
        });

        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('unit_pendidikan');
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran');
            $table->string('nama', 100);
            $table->string('tingkat', 20);
            $table->foreignId('wali_kelas_id')->nullable()->constrained('guru');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['tahun_ajaran_id', 'nama']);
        });

        Schema::create('kelas_siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_id')->constrained('kelas');
            $table->foreignId('siswa_id')->constrained('siswa');
            $table->timestamps();

            $table->unique(['kelas_id', 'siswa_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kelas_siswa');
        Schema::dropIfExists('kelas');
        Schema::dropIfExists('siswa');

    }
};
