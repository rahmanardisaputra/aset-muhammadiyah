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
        Schema::create('aums', function (Blueprint $table) {
            $table->id();
            $table->string('nama_aum');
            $table->text('keterangan')->nullable();
            $table->foreignId('pcm_id')->constrained('pcms')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aums');
    }
};
