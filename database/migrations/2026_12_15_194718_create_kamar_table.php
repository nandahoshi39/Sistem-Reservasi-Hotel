<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kamar', function (Blueprint $table)
        {
            $table->id('kamar_id'); // Wajib diberi parameter 'kamar_id'
            $table->foreignId('tipe_id')->constrained('tipe_kamar', 'tipe_id')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('nomor_kamar', 10)->unique();
            $table->integer('lantai');
            $table->enum('status_kamar', ['Tersedia', 'Terisi', 'Perawatan'])->default('Tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kamar');
    }
};
