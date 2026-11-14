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
        Schema::create('jadwal_khusus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penugasan_id')->constrained('penugasan_mengajar');
            $table->foreignId('ruang_id')->constrained('ruang');
            $table->foreignId('jadwal_reguler_id')->nullable()->constrained('jadwal');
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('keterangan');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tanggal', 'jam_mulai']);
            $table->index(['ruang_id', 'tanggal']);
            $table->index(['jadwal_reguler_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_khusus');
    }
};
