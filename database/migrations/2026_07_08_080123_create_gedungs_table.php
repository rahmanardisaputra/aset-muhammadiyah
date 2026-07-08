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
        Schema::create('gedungs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pcm_id')->constrained('pcms')->onDelete('cascade');
            $table->string('nama_gedung');
            $table->string('lokasi_gedung');
            $table->integer('luas_m2');
            $table->integer('tahun_dibangun')->nullable();
            $table->string('kondisi')->nullable();
            $table->string('penggunaan')->nullable();
            $table->string('pengelola')->nullable();
            $table->string('file_foto')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gedungs');
    }
};
