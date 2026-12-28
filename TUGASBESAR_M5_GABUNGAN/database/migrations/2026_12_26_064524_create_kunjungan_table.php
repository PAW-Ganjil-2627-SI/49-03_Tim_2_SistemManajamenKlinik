<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pasien_id')
                ->constrained('pasiens')
                ->restrictOnDelete();

            $table->foreignId('dokter_id')
                ->constrained('dokters')
                ->restrictOnDelete();

            $table->foreignId('poli_id')
                ->constrained('polis')
                ->restrictOnDelete();

            $table->dateTime('waktu_kunjungan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungan');
    }
};