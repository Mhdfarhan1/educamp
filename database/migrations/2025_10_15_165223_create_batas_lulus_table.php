<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('batas_lulus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_lomba')
                  ->constrained('lomba') // foreign key ke tabel lomba
                  ->onDelete('cascade');
            $table->decimal('skor_minimum', 5, 2)->default(70); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('batas_lulus');
    }
};
