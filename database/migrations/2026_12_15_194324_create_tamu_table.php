<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tamu', function (Blueprint $table)
        {
            $table->id('tamu_id'); // Wajib $table->id('tamu_id') agar BIGINT UNSIGNED
            $table->string('nik', 16)->unique();
            $table->string('nama_tamu', 100);
            $table->string('jalan', 150);
            $table->string('kota', 50);
            $table->string('provinsi', 50);
            $table->string('no_hp', 15);
            $table->string('email', 100)->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tamu');
    }
};
