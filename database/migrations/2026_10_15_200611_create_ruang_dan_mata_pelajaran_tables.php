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
    Schema::create('ruang', function (Blueprint $table) {
        $table->id();
        $table->foreignId('unit_id')->constrained('unit_pendidikan');
        $table->string('nama_kode', 100);
        $table->string('gedung', 100)->nullable();
        $table->unsignedInteger('kapasitas')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();

        $table->unique(['unit_id', 'nama_kode']);
    });

    Schema::create('mata_pelajaran', function (Blueprint $table) {
        $table->id();
        $table->foreignId('unit_id')->constrained('unit_pendidikan');
        $table->string('kode', 20);
        $table->string('nama');
        $table->unsignedSmallInteger('jam_per_minggu')->nullable();
        $table->unsignedSmallInteger('sks')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();

        $table->unique(['unit_id', 'kode']);
    });
}

    public function down(): void
    {
        Schema::dropIfExists('mata_pelajaran');
        Schema::dropIfExists('ruang');
    }
};
