<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arsips', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_arsip')->unique();
            $table->string('jenis');
            $table->enum('kategori', ['Arsip Vital', 'Arsip Aktif', 'Arsip Inaktif']);
            $table->enum('status', ['Aktif', 'Kadaluarsa'])->default('Aktif');

            $table->string('pemohon_nama');
            $table->string('pemohon_nik')->nullable();
            $table->string('pemohon_telp')->nullable();
            $table->text('pemohon_alamat')->nullable();
            $table->string('pemohon_rt')->nullable();
            $table->string('pemohon_rw')->nullable();
            $table->string('keperluan')->nullable();
            $table->string('petugas');
            $table->text('catatan')->nullable();

            $table->date('tanggal_pembuatan');
            $table->date('masa_berlaku')->nullable();

            $table->date('aktif_until')->nullable();
            $table->date('inaktif_until')->nullable();

            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->string('file_mime')->nullable();

            $table->timestamps();

            $table->index(['kategori', 'status']);
            $table->index('tanggal_pembuatan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsips');
    }
};
