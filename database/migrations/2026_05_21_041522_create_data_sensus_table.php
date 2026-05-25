<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // data_sensus tetap pakai pcl_id + wilayah_id
        // pcl_id didapat dari wilayah_kerja_pcl saat filter
        Schema::create('data_sensus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pcl_id')->constrained('pcl')->onDelete('cascade');
            $table->foreignId('wilayah_id')->constrained('wilayah')->onDelete('cascade');

            $table->integer('jumlah_selesai')->default(0);
            $table->enum('sls_selesai_didata', ['Sudah', 'Belum'])->default('Belum');
            $table->integer('jumlah_usaha_luar_bku')->default(0);

            // Diisi PJ Kuda saat monitoring
            $table->enum('sudah_diperiksa_pj_kuda', ['Sudah', 'Belum'])->default('Belum');

            // Satu SLS hanya boleh dipegang satu PCL
            $table->unique(['pcl_id', 'wilayah_id']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_sensus');
    }
};
