<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gelang_nfc', function (Blueprint $table) {
            $table->id('id_gelang');
            $table->string('kode_gelang', 20)->unique()->nullable();
            $table->string('uid', 32)->unique();
            $table->string('tipe', 30)->default('NTAG215');
            $table->enum('status', ['siap_pakai', 'digunakan', 'nonaktif'])->default('siap_pakai');
            $table->enum('kondisi', ['baik', 'rusak'])->default('baik');
            $table->date('tanggal_aktivasi');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gelang_nfc');
    }
};
