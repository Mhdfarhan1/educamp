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
        Schema::create('peserta_lomba', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_user')->constrained('users')->onDelete('cascade');
            $table->foreignId('id_lomba')->constrained('lomba')->onDelete('cascade');
            $table->string('asal_sekolah');
            $table->enum('kategori_peserta', ['individu', 'tim'])->default('individu');
            $table->string('nama_tim')->nullable();
            $table->string('bukti_pendaftaran')->nullable();
            $table->enum('status', ['terdaftar', 'disetujui', 'ditolak'])->default('terdaftar');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peserta_lomba');
    }
};
