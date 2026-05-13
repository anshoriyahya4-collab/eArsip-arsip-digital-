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
        Schema::create('surats', function (Blueprint $table) {
            $table->id();
            $table->string('judul_surat');
            $table->string('nomor_surat')->unique();
            $table->date('tanggal_surat');
            $table->enum('kategori_surat', ['Surat Masuk', 'Surat Keluar', 'Surat Tugas', 'Lainnya']);
            $table->string('pengirim');
            $table->string('penerima');
            $table->text('keterangan')->nullable();
            $table->string('file_surat');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surats');
    }
};
