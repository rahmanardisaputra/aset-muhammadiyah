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
        Schema::table('tanahs', function (Blueprint $table) {
            $table->string('berkas_pendukung')->nullable();
            $table->enum('status_berkas', ['asli', 'foto copy'])->nullable();
        });
        
        Schema::table('gedungs', function (Blueprint $table) {
            $table->string('berkas_pendukung')->nullable();
            $table->enum('status_berkas', ['asli', 'foto copy'])->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tanahs', function (Blueprint $table) {
            $table->dropColumn(['berkas_pendukung', 'status_berkas']);
        });
        
        Schema::table('gedungs', function (Blueprint $table) {
            $table->dropColumn(['berkas_pendukung', 'status_berkas']);
        });
    }
};
