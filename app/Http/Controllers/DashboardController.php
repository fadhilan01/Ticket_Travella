<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Jadwal;
use App\Models\Kendaraan;
use App\Models\Pemesanan_Tiket;
use App\Models\Rute;
use App\Models\Titik_Jemput_Turun;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik utama
        $totalUser = User::count();
        $totalKendaraan = Kendaraan::count();
        $totalJadwal = Jadwal::count();
        $totalRute = Rute::count();
        $totalTitik = Titik_Jemput_Turun::count();

        // Tiket
        $totalPemesanan = Pemesanan_Tiket::count();

        // Pendapatan dari tiket
        $totalPendapatan = Pemesanan_Tiket::sum('total_harga');

        // Tiket terbaru
        $tiketTerbaru = Pemesanan_Tiket::with(['user', 'jadwal'])
                        ->latest()
                        ->take(5)
                        ->get();

        // Kursi tersedia
        $totalKursiTersedia = Jadwal::sum('jumlah_kursi_tersedia');

        return view('admin.index', compact(
            'totalUser',
            'totalKendaraan',
            'totalJadwal',
            'totalRute',
            'totalTitik',
            'totalPemesanan',
            'totalPendapatan',
            'tiketTerbaru',
            'totalKursiTersedia'
        ));
    }
}
