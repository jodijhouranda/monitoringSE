<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel mapping: PCL → rentang wilayah kerja
        // Admin cukup input region_dari & region_sampai
        // Sistem otomatis filter wilayah milik PCL tersebut
        Schema::create('wilayah_kerja_pcl', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pcl_id')->constrained('pcl')->onDelete('cascade');

            // Rentang region: dari region X sampai region Y
            // Semua wilayah dengan region BETWEEN region_dari AND region_sampai
            // otomatis jadi wilayah kerja PCL ini
            $table->string('region_dari', 20);
            $table->string('region_sampai', 20);

            // Label opsional untuk memudahkan admin mengenali rentang ini
            // Contoh: "RT 01-04 Desa Semelagi Besar"
            $table->string('keterangan')->nullable();

            $table->timestamps();

            // Satu PCL bisa punya lebih dari 1 rentang (wilayah tidak selalu berurutan)
            $table->index(['pcl_id']);
            $table->index(['region_dari', 'region_sampai']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wilayah_kerja_pcl');
    }
};
