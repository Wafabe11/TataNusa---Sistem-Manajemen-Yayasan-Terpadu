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
    Schema::create('jadwal', function (Blueprint $table) {
        $table->id();
        $table->foreignId('penugasan_id')->constrained('penugasan_mengajar');
        $table->foreignId('ruang_id')->constrained('ruang');
        $table->enum('hari', ['SENIN', 'SELASA', 'RABU', 'KAMIS', 'JUMAT', 'SABTU']);
        $table->time('jam_mulai');
        $table->time('jam_selesai');
        $table->timestamps();
        $table->softDeletes();

        $table->index(['ruang_id', 'hari']);
        $table->index(['hari', 'jam_mulai']);
    });
}

    public function down(): void
    {
    Schema::dropIfExists('jadwal');
    }
};
