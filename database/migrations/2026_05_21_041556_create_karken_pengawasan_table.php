<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('karken_pengawasan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pj_kuda_id')->constrained('pj_kuda')->onDelete('cascade');
            $table->foreignId('wilayah_id')->constrained('wilayah')->onDelete('cascade');

            $table->date('tanggal_pengawasan');
            $table->integer('jumlah_ruta_diawasi')->default(0);
            $table->text('temuan_lapangan')->nullable();
            $table->string('foto_dokumentasi')->nullable(); // path file foto

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('karken_pengawasan');
    }
};
