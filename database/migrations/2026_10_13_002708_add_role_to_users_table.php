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
       Schema::table('users', function (Blueprint $table) {
        $table->string('username', 100)->unique()->after('name');
        $table->string('role', 20)->default('GURU')->after('email');
        $table->boolean('must_change_password')->default(true);
        $table->boolean('is_active')->default(true);
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['username', 'role', 'must_change_password', 'is_active']);
    });
    }
};
