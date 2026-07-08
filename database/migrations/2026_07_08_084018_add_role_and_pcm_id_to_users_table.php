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
            $table->enum('role', ['admin_pusat', 'admin_pcm'])->default('admin_pcm')->after('password');
            $table->foreignId('pcm_id')->nullable()->constrained('pcms')->nullOnDelete()->after('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['pcm_id']);
            $table->dropColumn(['role', 'pcm_id']);
        });
    }
};
