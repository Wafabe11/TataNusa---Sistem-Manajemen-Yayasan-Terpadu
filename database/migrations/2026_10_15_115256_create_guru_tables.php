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
        Schema::create('guru', function (Blueprint $table) {
            $table->id();
            $table->string('nip_nidn', 50)->nullable()->unique();
            $table->string('nama_lengkap');
            $table->string('email')->unique();
            $table->string('no_telepon', 20)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('guru_unit', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guru_id')->constrained('guru');
            $table->foreignId('unit_id')->constrained('unit_pendidikan');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['guru_id', 'unit_id']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('guru_id')->nullable()->unique()->after('unit_id')->constrained('guru');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
        $table->dropConstrainedForeignId('guru_id');
    });

        Schema::dropIfExists('guru_unit');
        Schema::dropIfExists('guru');
    }
};
