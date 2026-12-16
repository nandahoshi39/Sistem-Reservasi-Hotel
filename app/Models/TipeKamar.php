<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipeKamar extends Model
{
    protected $table = 'tipe_kamar';
    protected $primaryKey = 'tipe_id';

    protected $fillable = [
        'nama_tipe',
        'harga_per_malam',
        'kapasitas_maks',
        'fasilitas',
    ];

    public function kamar()
    {
        return $this->hasMany(Kamar::class, 'tipe_id', 'tipe_id');
    }
}
