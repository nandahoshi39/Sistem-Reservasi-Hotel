<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Models\TipeKamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        // Eager loading untuk mencegah N+1 Query Problem
        $reservasiList = Reservasi::with(['tamu', 'kamar.tipeKamar', 'pembayaran'])
            ->orderByDesc('reservasi_id')
            ->get();

        $tipeKamar = TipeKamar::all();
        $totalKamar = Kamar::count();
        $kamarTersedia = Kamar::where('status_kamar', 'Tersedia')->count();

        $totalPendapatan = Pembayaran::whereIn('status_bayar', ['DP', 'Lunas'])
            ->sum('jumlah_bayar');

        return view('admin.dashboard', compact(
            'reservasiList',
            'tipeKamar',
            'totalKamar',
            'kamarTersedia',
            'totalPendapatan'
        ));
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status_reservasi' => 'required|in:Pending,Confirmed,Checked-In,Checked-Out,Cancelled',
        ]);

        DB::transaction(function () use ($validated, $id) {
            $reservasi = Reservasi::with('kamar')->findOrFail($id);
            $newStatus = $validated['status_reservasi'];

            $reservasi->update([
                'status_reservasi' => $newStatus,
            ]);

            // Sinkronisasi status fisik unit kamar secara otomatis
            if ($reservasi->kamar) {
                if (in_array($newStatus, ['Checked-Out', 'Cancelled'])) {
                    $reservasi->kamar->update(['status_kamar' => 'Tersedia']);
                } elseif (in_array($newStatus, ['Confirmed', 'Checked-In'])) {
                    $reservasi->kamar->update(['status_kamar' => 'Terisi']);
                }
            }
        });

        return redirect()->route('admin.dashboard')
            ->with('success', 'Status reservasi dan ketersediaan kamar berhasil diperbarui.');
    }
}
