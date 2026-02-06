<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Rute;
use App\Models\Pemesanan_Tiket;
use App\Models\Titik_Jemput_Turun;

class TicketController extends Controller
{
   
    public function index()
    {
        $rute = Rute::all();

        $pemesanan_tiket = Pemesanan_Tiket::where('id_user', Auth::id())
            ->orderBy('id_pemesanan_tiket', 'DESC')
            ->get();

        $kotaAsal = Rute::select('kota_asal')->distinct()->pluck('kota_asal');
        $kotaTujuan = Rute::select('kota_tujuan')->distinct()->pluck('kota_tujuan');

        return view('customer.ticket.index', compact('kotaAsal', 'kotaTujuan', 'pemesanan_tiket'));
    }

    public function jadwal(Request $request)
    {
        $rute = Rute::where('kota_asal', $request->kota_asal)
            ->where('kota_tujuan', $request->kota_tujuan)
            ->first();

        if (!$rute) {
            return back()->with('error', 'Rute tidak ditemukan');
        }

        $jadwals = Jadwal::with(['rute','kendaraan'])
            ->where('id_rute', $rute->id_rute)
            ->whereDate('tanggal', $request->tanggal)
            ->get();

        foreach ($jadwals as $j) {
            $totalSeats = $j->kendaraan->jumlah_kursi ?? 0;
            $bookedSeats = Pemesanan_Tiket::where('id_jadwal', $j->id_jadwal)->count();
            $j->jumlah_kursi_tersedia = max($totalSeats - $bookedSeats, 0);
        }

        return view('customer.ticket.jadwal', compact('jadwals'));
    }

    //bagian search yang tujuan
    public function getTujuan(Request $request)
    {
        $asal = $request->asal;

        $tujuan = Rute::where('kota_asal', $asal)
            ->distinct()
            ->pluck('kota_tujuan');

        return response()->json($tujuan);
    }      

    public function pilihKursi($jadwalId)
    {
        $jadwal = Jadwal::with('kendaraan','rute')->findOrFail($jadwalId);

        $kursi = [];
        $type = strtolower($jadwal->kendaraan->type);

        $totalSeats = $jadwal->kendaraan->jumlah_kursi;

        for ($i=1; $i <= $totalSeats; $i++) {
            // cek apakah kursi sudah dipesan
            $isBooked = Pemesanan_Tiket::where('id_jadwal', $jadwal->id_jadwal)
                        ->where('nomor_kursi_dipilih', $i)
                        ->exists();

            $status = $isBooked ? 'dipesan' : 'kosong';

            $kursi[] = (object)[
                'nomor_kursi' => $i,
                'status' => $status
            ];
        }

        return view('customer.ticket.pilih_kursi', compact('jadwal','kursi'));
    }

public function detail(Request $request, $jadwalId)
{
    $jadwal = Jadwal::with(['rute','kendaraan'])->findOrFail($jadwalId);

    $seats = explode(',', $request->seat);

    // Ambil titik sesuai rute
    $titikJemput = Titik_Jemput_Turun::where('id_rute', $jadwal->rute->id_rute)->get();
    $titikTurun  = Titik_Jemput_Turun::where('id_rute', $jadwal->rute->id_rute)->get();

    $harga = $jadwal->total_harga;
    $total = count($seats) * $harga;

    return view('customer.ticket.detail', compact(
        'jadwal','seats','titikJemput', 'titikTurun', 'total'
    ));
}



}
