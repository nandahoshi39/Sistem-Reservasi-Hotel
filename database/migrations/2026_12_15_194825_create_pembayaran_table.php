<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table)
        {
			$table->id('pembayaran_id');
			$table->foreignId('reservasi_id')->constrained('reservasi', 'reservasi_id')->cascadeOnUpdate()->cascadeOnDelete();
			$table->dateTime('tanggal_bayar')->useCurrent();
			$table->decimal('jumlah_bayar', 12, 2);
			$table->enum('metode_bayar', ['Transfer Bank', 'Tunai', 'QRIS', 'Kartu Kredit']);
			$table->enum('status_bayar', ['DP', 'Lunas', 'Refund'])->default('DP');
			$table->timestamps();
		});
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
