<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $table = 'reservasi';
    protected $primaryKey = 'reservasi_id';

    protected $fillable = [
        'tamu_id',
        'kamar_id',
        'jumlah_dewasa',
        'jumlah_anak',
        'tanggal_pesan',
        'tanggal_checkin',
        'tanggal_checkout',
        'total_biaya',
        'status_reservasi',
        'catatan_tambahan',
    ];

    public function tamu()
    {
        return $this->belongsTo(Tamu::class, 'tamu_id', 'tamu_id');
    }

    public function kamar()
    {
        return $this->belongsTo(Kamar::class, 'kamar_id', 'kamar_id');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'reservasi_id', 'reservasi_id');
    }
}
