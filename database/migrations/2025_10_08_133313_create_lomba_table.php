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
        Schema::create('lomba', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lomba');
            $table->string('kategori')->nullable();
            $table->text('deskripsi')->nullable();
            $table->date('tanggal_pendaftaran_mulai');
            $table->date('tanggal_pendaftaran_selesai');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->string('tempat')->nullable();
            $table->enum('status', ['dibuka', 'ditutup', 'selesai'])->default('dibuka');
            $table->foreignId('id_panitia')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lomba');
    }
};
