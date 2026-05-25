<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Karken Pemeriksaan: kuesioner yang diisi PJ Kuda untuk setiap PML
        // Setiap rincian (R13g, R13h, dst) punya: sesuai/tidak sesuai + catatan
        Schema::create('karken_pemeriksaan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pj_kuda_id')->constrained('pj_kuda')->onDelete('cascade');
            $table->foreignId('pml_id')->constrained('pml')->onDelete('cascade');

            // Blok 1 - SE2026
            // R13g - KBLI
            $table->boolean('r13g_sesuai')->nullable();
            $table->boolean('r13g_tidak_sesuai')->nullable();
            $table->text('r13g_catatan')->nullable();

            // R13h - Kategori
            $table->boolean('r13h_sesuai')->nullable();
            $table->boolean('r13h_tidak_sesuai')->nullable();
            $table->text('r13h_catatan')->nullable();

            // R16 - Ekonomi Digital
            $table->boolean('r16_sesuai')->nullable();
            $table->boolean('r16_tidak_sesuai')->nullable();
            $table->text('r16_catatan')->nullable();

            // R17 - Ekonomi Hijau
            $table->boolean('r17_sesuai')->nullable();
            $table->boolean('r17_tidak_sesuai')->nullable();
            $table->text('r17_catatan')->nullable();

            // R24 - Jumlah Pekerja
            $table->boolean('r24_sesuai')->nullable();
            $table->boolean('r24_tidak_sesuai')->nullable();
            $table->text('r24_catatan')->nullable();

            // R26/R30 - Pengeluaran
            $table->boolean('r26_r30_sesuai')->nullable();
            $table->boolean('r26_r30_tidak_sesuai')->nullable();
            $table->text('r26_r30_catatan')->nullable();

            // R27/R31 - Pendapatan
            $table->boolean('r27_r31_sesuai')->nullable();
            $table->boolean('r27_r31_tidak_sesuai')->nullable();
            $table->text('r27_r31_catatan')->nullable();

            // R28/R32 - Aset
            $table->boolean('r28_r32_sesuai')->nullable();
            $table->boolean('r28_r32_tidak_sesuai')->nullable();
            $table->text('r28_r32_catatan')->nullable();

            // Blok 2 - Sosial Ekonomi
            // R1 - NIK dan KK
            $table->boolean('r1_sesuai')->nullable();
            $table->boolean('r1_tidak_sesuai')->nullable();
            $table->text('r1_catatan')->nullable();

            // R5 - Jumlah keluarga
            $table->boolean('r5_sesuai')->nullable();
            $table->boolean('r5_tidak_sesuai')->nullable();
            $table->text('r5_catatan')->nullable();

            // R9 - Luas lantai
            $table->boolean('r9_sesuai')->nullable();
            $table->boolean('r9_tidak_sesuai')->nullable();
            $table->text('r9_catatan')->nullable();

            // R19 - Pengeluaran listrik
            $table->boolean('r19_sesuai')->nullable();
            $table->boolean('r19_tidak_sesuai')->nullable();
            $table->text('r19_catatan')->nullable();

            // R22 - Kepemilikan aset bergerak
            $table->boolean('r22_sesuai')->nullable();
            $table->boolean('r22_tidak_sesuai')->nullable();
            $table->text('r22_catatan')->nullable();

            // R23 - Kepemilikan aset tidak bergerak
            $table->boolean('r23_sesuai')->nullable();
            $table->boolean('r23_tidak_sesuai')->nullable();
            $table->text('r23_catatan')->nullable();

            // R35 - Pendapatan tetap dan tidak tetap
            $table->boolean('r35_sesuai')->nullable();
            $table->boolean('r35_tidak_sesuai')->nullable();
            $table->text('r35_catatan')->nullable();

            // R36 - Profesi pekerjaan utama
            $table->boolean('r36_sesuai')->nullable();
            $table->boolean('r36_tidak_sesuai')->nullable();
            $table->text('r36_catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('karken_pemeriksaan');
    }
};
