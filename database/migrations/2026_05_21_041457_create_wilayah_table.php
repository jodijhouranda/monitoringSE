<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel wilayah = MASTER DATA GLOBAL dari file Excel/GSheets
        // Tidak ada pcl_id di sini — wilayah adalah data independen
        // Relasi ke PCL diatur lewat tabel wilayah_kerja_pcl
        Schema::create('wilayah', function (Blueprint $table) {
            $table->id();

            // Kode unik 16 digit — PRIMARY KEY natural dari data BPS
            // Format: kdprov(2) + kdkab(2) + kdkec(3) + kddesa(3) + kdsls(4) + kdsubsls(2)
            // Contoh: 6101010001000100
            $table->string('region', 20)->unique();

            $table->string('kdprov', 5)->nullable();
            $table->string('nmprov')->nullable();
            $table->string('kdkab', 5)->nullable();
            $table->string('nmkab')->nullable();
            $table->string('kdkec', 5)->nullable();
            $table->string('nmkec')->nullable();
            $table->string('kddesa', 10)->nullable();
            $table->string('nmdesa')->nullable();
            $table->string('kdsls', 10)->nullable();
            $table->string('nmsls')->nullable();
            $table->string('kdsubsls', 5)->nullable();
            $table->string('nmsubsls')->nullable();

            $table->integer('jumlah_target')->default(0);

            // Index untuk pencarian rentang region (BETWEEN query)
            $table->index('region');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wilayah');
    }
};
