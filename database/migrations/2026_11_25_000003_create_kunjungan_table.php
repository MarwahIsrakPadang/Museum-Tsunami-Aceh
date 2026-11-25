<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungan', function (Blueprint $table) {
            $table->id('id_kunjungan');
            $table->unsignedBigInteger('id_pengunjung');
            $table->unsignedBigInteger('id_gelang')->unique();
            $table->string('nomor_id', 10);
            $table->date('tanggal_operasional');
            $table->dateTime('waktu_masuk')->nullable();
            $table->dateTime('waktu_keluar')->nullable();
            $table->integer('durasi')->nullable();
            $table->enum('status', ['terdaftar', 'sedang_berkunjung', 'selesai'])->default('terdaftar');
            $table->timestamps();

            $table->foreign('id_pengunjung')
                ->references('id_pengunjung')
                ->on('pengunjung')
                ->onDelete('cascade');

            $table->foreign('id_gelang')
                ->references('id_gelang')
                ->on('gelang_nfc')
                ->onDelete('restrict');

            $table->unique(['nomor_id', 'tanggal_operasional'], 'kunjungan_nomor_id_tanggal_unique');
            $table->index(['tanggal_operasional', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungan');
    }
};
