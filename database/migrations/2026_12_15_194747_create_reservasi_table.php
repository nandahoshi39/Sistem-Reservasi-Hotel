<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasi', function (Blueprint $table)
        {
			$table->id('reservasi_id');
			$table->foreignId('tamu_id')->constrained('tamu', 'tamu_id')->cascadeOnUpdate()->restrictOnDelete();
			$table->foreignId('kamar_id')->constrained('kamar', 'kamar_id')->cascadeOnUpdate()->restrictOnDelete();
			$table->integer('jumlah_dewasa')->default(1);
			$table->integer('jumlah_anak')->default(0);
			$table->dateTime('tanggal_pesan')->useCurrent();
			$table->date('tanggal_checkin');
			$table->date('tanggal_checkout');
			$table->decimal('total_biaya', 12, 2);
			$table->enum('status_reservasi', ['Pending', 'Confirmed', 'Checked-In', 'Checked-Out', 'Cancelled'])->default('Pending');
			$table->text('catatan_tambahan')->nullable();
			$table->timestamps();
		});
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};
