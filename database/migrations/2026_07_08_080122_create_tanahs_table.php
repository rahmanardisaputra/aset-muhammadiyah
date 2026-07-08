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
        Schema::create('tanahs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pcm_id')->constrained('pcms')->onDelete('cascade');
            $table->string('lokasi_tanah');
            $table->integer('luas_m2');
            $table->string('status_tanah');
            $table->string('atas_nama')->nullable();
            $table->string('jenis_tanah')->nullable();
            $table->string('penggunaan')->nullable();
            $table->string('pengelola')->nullable();
            $table->string('tempat_arsip_asli')->nullable();
            $table->string('file_sertifikat')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tanahs');
    }
};
