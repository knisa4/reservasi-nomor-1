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
        Schema::create('hasil_tindakans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservasi_id')->constrained('data_reservasis')->onDelete('cascade');
            $table->foreignId('pasien_id')->constrained('users');
            $table->foreignId('dokter_id')->constrained('users');
            $table->string('jenis_treatment');
            $table->text('diagnosa_dokter');
            $table->text('asesment')->nullable();
            $table->string('foto_before')->nullable();
            $table->string('foto_after')->nullable();
            $table->text('resep_homecare')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_tindakans');
    }
};
