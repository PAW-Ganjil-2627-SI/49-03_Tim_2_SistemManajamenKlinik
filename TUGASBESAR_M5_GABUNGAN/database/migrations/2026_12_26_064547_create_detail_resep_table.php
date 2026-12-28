<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_resep', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kunjungan_id')
                ->constrained('kunjungan')
                ->restrictOnDelete();

            $table->foreignId('obat_id')
                ->constrained('obat')
                ->restrictOnDelete();

            $table->unsignedSmallInteger('jumlah');

            $table->unique(['kunjungan_id', 'obat_id']);

            $table->timestamps();
        });

        $driver = DB::connection()->getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement(
                'ALTER TABLE detail_resep ADD CONSTRAINT ' .
                'cek_jumlah CHECK (jumlah BETWEEN 1 AND 65535)'
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_resep');
    }
};