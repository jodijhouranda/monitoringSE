<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Import log tidak lagi terikat ke pcl_id
        // karena import adalah data global (master wilayah)
        Schema::create('import_log', function (Blueprint $table) {
            $table->id();
            $table->string('nama_file');
            $table->enum('status', ['sukses', 'gagal', 'sebagian'])->default('sukses');
            $table->integer('total_baris')->default(0);
            $table->integer('berhasil_diimport')->default(0);
            $table->integer('diperbarui')->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamp('imported_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('import_log');
    }
};
