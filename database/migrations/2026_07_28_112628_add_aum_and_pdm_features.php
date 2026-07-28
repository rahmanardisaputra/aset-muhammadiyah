<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin_pusat', 'admin_pcm', 'aum', 'pdm') DEFAULT 'admin_pcm'");
        
        Schema::table('tanahs', function (Blueprint $table) {
            $table->string('sumber_input')->nullable()->after('pcm_id');
            $table->boolean('is_valid')->default(false)->after('file_sertifikat');
        });

        Schema::table('gedungs', function (Blueprint $table) {
            $table->string('sumber_input')->nullable()->after('pcm_id');
            $table->boolean('is_valid')->default(false)->after('file_foto');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin_pusat', 'admin_pcm') DEFAULT 'admin_pcm'");
        
        Schema::table('tanahs', function (Blueprint $table) {
            $table->dropColumn(['sumber_input', 'is_valid']);
        });

        Schema::table('gedungs', function (Blueprint $table) {
            $table->dropColumn(['sumber_input', 'is_valid']);
        });
    }
};
