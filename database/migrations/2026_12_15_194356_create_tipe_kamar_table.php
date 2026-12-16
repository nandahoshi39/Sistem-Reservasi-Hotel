<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tipe_kamar', function (Blueprint $table) 
        {
            $table->id('tipe_id'); // Wajib menggunakan nama 'tipe_id' agar sesuai dengan foreignId di tabel kamar
            $table->string('nama_tipe', 50);
            $table->decimal('harga_per_malam', 12, 2);
            $table->integer('kapasitas_maks');
            $table->text('fasilitas')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipe_kamar');
    }
};
