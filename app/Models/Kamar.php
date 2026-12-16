<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $table = 'kamar';
    protected $primaryKey = 'kamar_id';

    protected $fillable = [
        'tipe_id',
        'nomor_kamar',
        'lantai',
        'status_kamar',
    ];

    public function tipeKamar()
    {
        return $this->belongsTo(TipeKamar::class, 'tipe_id', 'tipe_id');
    }

    public function reservasi()
    {
        return $this->hasMany(Reservasi::class, 'kamar_id', 'kamar_id');
    }
}
