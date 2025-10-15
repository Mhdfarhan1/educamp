<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sertifikats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_peserta')->constrained('peserta_lomba')->onDelete('cascade');
            $table->foreignId('id_lomba')->constrained('lomba')->onDelete('cascade');
            $table->string('nama_file'); // nama file sertifikat PDF
            $table->timestamp('tanggal_cetak')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sertifikats');
    }
};
