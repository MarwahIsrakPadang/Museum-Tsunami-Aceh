<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengunjung', function (Blueprint $table) {
            $table->id('id_pengunjung');
            $table->string('nama', 100);
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('jenis_identitas', 30)->nullable();
            $table->string('nomor_identitas', 50)->nullable();
            $table->string('asal_daerah', 100)->nullable();
            $table->string('instansi', 100)->nullable();
            $table->enum('kategori', ['Domestik', 'Mancanegara', 'Pelajar/Mahasiswa', 'Rombongan'])->default('Domestik');
            $table->string('no_telepon', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->text('alamat')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengunjung');
    }
};
