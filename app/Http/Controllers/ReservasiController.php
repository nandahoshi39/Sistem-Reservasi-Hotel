<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Models\Tamu;
use App\Models\TipeKamar;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservasiController extends Controller
{
    public function index()
    {
        $tipeKamar = TipeKamar::withCount(['kamar as kamar_tersedia' => function ($q) {
            $q->where('status_kamar', 'Tersedia');
        }])->get();

        return view('user.dashboard', compact('tipeKamar'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipe_id'          => 'required|exists:tipe_kamar,tipe_id',
            'tanggal_checkin'  => 'required|date|after_or_equal:today',
            'tanggal_checkout' => 'required|date|after:tanggal_checkin',
            'jumlah_dewasa'    => 'required|integer|min:1',
            'jumlah_anak'      => 'required|integer|min:0',
            'nik'              => 'required|string|max:16',
            'nama_tamu'        => 'required|string|max:100',
            'jalan'            => 'required|string|max:150',
            'kota'             => 'required|string|max:50',
            'provinsi'         => 'required|string|max:50',
            'no_hp'            => 'required|string|max:15',
            'email'            => 'required|email|max:100',
            'metode_bayar'     => 'required|in:Transfer Bank,Tunai,QRIS,Kartu Kredit',
            'catatan_tambahan' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated) {
            // 1. Cari 1 unit kamar fisik yang tersedia & kunci baris (lockForUpdate) mencegah race condition
            $kamar = Kamar::where('tipe_id', $validated['tipe_id'])
                ->where('status_kamar', 'Tersedia')
                ->lockForUpdate()
                ->firstOrFail();

            // 2. Hitung durasi dan total biaya di sisi server (termasuk PPN 11%)
            $tipeKamar = TipeKamar::findOrFail($validated['tipe_id']);
            $malam = Carbon::parse($validated['tanggal_checkin'])
                ->diffInDays(Carbon::parse($validated['tanggal_checkout']));
            $subtotal = $tipeKamar->harga_per_malam * $malam;
            $totalBiaya = $subtotal + round($subtotal * 0.11);

            // 3. Simpan atau perbarui profil Tamu berdasarkan NIK
            $tamu = Tamu::where('nik', $validated['nik'])
				->orWhere('email', $validated['email'])
				->first();

			if ($tamu) {
				$tamu->update([
					'nik'       => $validated['nik'],
					'nama_tamu' => $validated['nama_tamu'],
					'jalan'     => $validated['jalan'],
					'kota'      => $validated['kota'],
					'provinsi'  => $validated['provinsi'],
					'no_hp'     => $validated['no_hp'],
					'email'     => $validated['email'],
				]);
			} else {
				$tamu = Tamu::create([
					'nik'       => $validated['nik'],
					'nama_tamu' => $validated['nama_tamu'],
					'jalan'     => $validated['jalan'],
					'kota'      => $validated['kota'],
					'provinsi'  => $validated['provinsi'],
					'no_hp'     => $validated['no_hp'],
					'email'     => $validated['email'],
				]);
			}

            // 4. Buat catatan Reservasi
            $reservasi = Reservasi::create([
                'tamu_id'          => $tamu->tamu_id,
                'kamar_id'         => $kamar->kamar_id,
                'jumlah_dewasa'    => $validated['jumlah_dewasa'],
                'jumlah_anak'      => $validated['jumlah_anak'],
                'tanggal_checkin'  => $validated['tanggal_checkin'],
                'tanggal_checkout' => $validated['tanggal_checkout'],
                'total_biaya'      => $totalBiaya,
                'status_reservasi' => 'Confirmed',
                'catatan_tambahan' => $validated['catatan_tambahan'] ?? null,
            ]);

            // 5. Catat Pembayaran awal & ubah status fisik kamar menjadi Terisi
            Pembayaran::create([
                'reservasi_id' => $reservasi->reservasi_id,
                'jumlah_bayar' => $totalBiaya,
                'metode_bayar' => $validated['metode_bayar'],
                'status_bayar' => 'Lunas',
            ]);

            $kamar->update(['status_kamar' => 'Terisi']);

            return redirect()->route('user.dashboard')
                ->with('success', 'Reservasi berhasil disimpan! Nomor Kamar Anda: ' . $kamar->nomor_kamar);
        });
    }
}
