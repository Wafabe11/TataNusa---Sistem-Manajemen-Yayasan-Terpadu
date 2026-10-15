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
    Schema::create('tahun_ajaran', function (Blueprint $table) {
        $table->id();
        $table->foreignId('unit_id')->constrained('unit_pendidikan');
        $table->string('nama', 100);
        $table->date('tanggal_mulai');
        $table->date('tanggal_selesai');
        $table->boolean('is_active')->default(false);
        $table->timestamps();

        $table->unique(['unit_id', 'nama']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::dropIfExists('tahun_ajaran');
}
};
