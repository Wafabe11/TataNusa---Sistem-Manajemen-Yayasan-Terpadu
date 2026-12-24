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
        Schema::create('permintaan_penautan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('unit_pendidikan');
            $table->foreignId('unit_asal_id')->nullable()->constrained('unit_pendidikan');
            $table->string('nama_guru');
            $table->string('email')->nullable();
            $table->string('nip_nidn', 50)->nullable();
            $table->string('catatan')->nullable();
            $table->string('status', 20)->default('MENUNGGU');
            $table->boolean('langsung')->default(false);
            $table->foreignId('diajukan_oleh')->constrained('users');
            $table->foreignId('guru_id')->nullable()->constrained('guru');
            $table->foreignId('diputuskan_oleh')->nullable()->constrained('users');
            $table->timestamp('diputuskan_pada')->nullable();
            $table->string('alasan_tolak')->nullable();
            $table->timestamp('dibatalkan_pada')->nullable();
            $table->timestamps();

            $table->index(['unit_id', 'status']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permintaan_penautan');
    }
};
