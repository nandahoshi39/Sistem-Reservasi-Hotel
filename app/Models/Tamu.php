<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tamu extends Model
{
    protected $table = 'tamu';
    protected $primaryKey = 'tamu_id';

    protected $fillable = [
        'nik',
        'nama_tamu',
        'jalan',
        'kota',
        'provinsi',
        'no_hp',
        'email',
    ];

    public function reservasi()
    {
        return $this->hasMany(Reservasi::class, 'tamu_id', 'tamu_id');
    }
}
