<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Isi data master awal untuk Sistem Reservasi Hotel.
     */
    public function run(): void
    {
        // 1. Data Master Tipe Kamar (Sesuai dengan antarmuka user.html)
        DB::table('tipe_kamar')->insert([
            [
                'tipe_id'         => 1,
                'nama_tipe'       => 'Standard Room',
                'harga_per_malam' => 2949999.00,
                'kapasitas_maks'  => 2,
                'fasilitas'       => 'Queen Bed, AC, Wi-Fi, Smart TV',
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'tipe_id'         => 2,
                'nama_tipe'       => 'Deluxe Double Room',
                'harga_per_malam' => 3849999.00,
                'kapasitas_maks'  => 2,
                'fasilitas'       => 'Balkon pribadi, sarapan 2 orang, area kerja, kamar mandi luas',
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'tipe_id'         => 3,
                'nama_tipe'       => 'Executive Suite',
                'harga_per_malam' => 8649999.00,
                'kapasitas_maks'  => 4,
                'fasilitas'       => 'Ruang tamu terpisah, pemandangan kota, sarapan keluarga, akses lounge, kolam renang pribadi',
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
        ]);

        // 2. Data Unit Fisik Kamar
        DB::table('kamar')->insert([
            ['tipe_id' => 1, 'nomor_kamar' => '101', 'lantai' => 1, 'status_kamar' => 'Tersedia', 'created_at' => now(), 'updated_at' => now()],
            ['tipe_id' => 1, 'nomor_kamar' => '102', 'lantai' => 1, 'status_kamar' => 'Tersedia', 'created_at' => now(), 'updated_at' => now()],
            ['tipe_id' => 2, 'nomor_kamar' => '201', 'lantai' => 2, 'status_kamar' => 'Tersedia', 'created_at' => now(), 'updated_at' => now()],
            ['tipe_id' => 2, 'nomor_kamar' => '202', 'lantai' => 2, 'status_kamar' => 'Tersedia', 'created_at' => now(), 'updated_at' => now()],
            ['tipe_id' => 3, 'nomor_kamar' => '301', 'lantai' => 3, 'status_kamar' => 'Tersedia', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 3. Data Contoh Tamu
        DB::table('tamu')->insert([
            'tamu_id'    => 1,
            'nik'        => '3273010101010001',
            'nama_tamu'  => 'Budi Santoso',
            'jalan'      => 'Jl. Asia Afrika No. 10',
            'kota'       => 'Bandung',
            'provinsi'   => 'Jawa Barat',
            'no_hp'      => '081234567890',
            'email'      => 'budi@email.com',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 4. Akun Default untuk Pengujian (Password: password123)
        DB::table('users')->insert([
            [
                'name'       => 'Admin Hotel',
                'email'      => 'admin@grandsurya.id',
                'password'   => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Budi Santoso',
                'email'      => 'budi@email.com',
                'password'   => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
