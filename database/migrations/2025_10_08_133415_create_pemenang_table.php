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
        Schema::create('pemenang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_lomba')->constrained('lomba')->onDelete('cascade');
            $table->foreignId('id_peserta')->constrained('peserta_lomba')->onDelete('cascade');
            $table->enum('peringkat', ['1', '2', '3', 'harapan 1', 'harapan 2']);
            $table->string('sertifikat')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemenang');
    }
};
