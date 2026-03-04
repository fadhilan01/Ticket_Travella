<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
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
            $bookedSeats = Pemesanan_Tiket::where('id_jadwal', $j->id_jadwal)->sum('jumlah_tiket_dipesan');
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

        $bookedSeats = Pemesanan_Tiket::where('id_jadwal', $jadwal->id_jadwal)
            ->pluck('nomor_kursi_dipilih')
            ->flatMap(fn($s) => explode(',', $s))
            ->map(fn($s) => (int) trim($s))
            ->toArray();

        for ($i=1; $i <= $totalSeats; $i++) {
            $isBooked = in_array($i, $bookedSeats);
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

        // Titik Jemput → dari rute asli (kota_asal)
        $titikJemput = Titik_Jemput_Turun::whereHas('rute', function ($q) use ($jadwal) {
            $q->where('kota_asal', $jadwal->rute->kota_asal);
        })->get();

        // Cari rute kebalikan (Aceh → Kelet)
        $ruteBalik = Rute::where('kota_asal', $jadwal->rute->kota_tujuan)
            ->where('kota_tujuan', $jadwal->rute->kota_asal)
            ->first();

        // Titik Turun → dari rute kebalikan
        $titikTurun = $ruteBalik
            ? Titik_Jemput_Turun::where('id_rute', $ruteBalik->id_rute)->get()
            : collect(); // kosong kalau rute balik belum ada

        $harga = $jadwal->total_harga;
        $total = count($seats) * $harga;

        return view('customer.ticket.detail', compact(
            'jadwal','seats','titikJemput','titikTurun','harga','total'
        ));
    }

    public function storeBooking(Request $request)
    {
        $request->validate([
            'jadwal_id' => 'required|exists:jadwal,id_jadwal',
            'seats' => 'required|string',
            'pickup_id' => 'required|exists:titik_jemput_turun,id_titik_jemput_turun',
            'dropoff_id' => 'required|exists:titik_jemput_turun,id_titik_jemput_turun',
            'nama_penumpang' => 'required|array',
            'nama_penumpang.*' => 'required|string|max:255',
        ]);

        $jadwal = Jadwal::findOrFail($request->jadwal_id);
        $seats = explode(',', $request->seats);
        $kodeBooking = strtoupper(uniqid('BK'));
        $idTitik = $request->pickup_id . ',' . $request->dropoff_id;

        $pemesanan = Pemesanan_Tiket::create([
            'id_user' => Auth::id(),
            'id_jadwal' => $jadwal->id_jadwal,
            'id_titik_jemput_turun' => $idTitik,
            'nama_penumpang' => implode(', ', $request->nama_penumpang),
            'jumlah_tiket_dipesan' => count($seats),
            'nomor_kursi_dipilih' => implode(',', $seats),
            'kode_booking' => $kodeBooking,
            'total_harga' => $jadwal->total_harga * count($seats),
            'status' => 'Pending',
        ]);

        $totalSeats = $jadwal->kendaraan->jumlah_kursi;
        $bookedSeats = Pemesanan_Tiket::where('id_jadwal', $jadwal->id_jadwal)->sum('jumlah_tiket_dipesan');
        $jadwal->jumlah_kursi_tersedia = max($totalSeats - $bookedSeats, 0);

        return redirect()->route('customer.ticket.rincian', $pemesanan->id_pemesanan_tiket)
                 ->with('success', 'Tiket berhasil dipesan!');
    }

    public function rincianTiket($id)
    {
        $pemesanan = Pemesanan_Tiket::with(['jadwal.rute','jadwal.kendaraan'])->findOrFail($id);

        $seats = explode(',', $pemesanan->nomor_kursi_dipilih);

        $ids = explode(',', $pemesanan->id_titik_jemput_turun);
        $pickup = Titik_Jemput_Turun::find($ids[0]);
        $dropoff = Titik_Jemput_Turun::find($ids[1]);

        return view('customer.ticket.rincian', compact('pemesanan','seats','pickup','dropoff'));
    }

    public function about()
    {
        return view('customer.about.index'); // pastikan view ini ada
    }

    public function contact()
    {
        return view('customer.contact.index'); // pastikan view ini ada
    }

    public function outlet()
    {
        $outlets = DB::table('titik_jemput_turun')
            ->where('nama_titik', 'LIKE', '%POOL%')
            ->get();

        return view('customer.outlet.index', compact('outlets'));
    }

    public function qr($kode)
    {
        $pemesanan = Pemesanan_Tiket::where('kode_booking', $kode)->firstOrFail();

        return view('customer.ticket.qr', compact('pemesanan'));
    }

    public function riwayat()
    {
        $tickets = Pemesanan_Tiket::with('jadwal.rute')
            ->where('id_user', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        // ambil semua id pickup & dropoff
        $allIds = [];

        foreach ($tickets as $ticket) {
            if ($ticket->id_titik_jemput_turun) {
                $ids = array_map('trim', explode(',', $ticket->id_titik_jemput_turun));
                $allIds = array_merge($allIds, $ids);
            }
        }

        $titikCollection = Titik_Jemput_Turun::whereIn('id_titik_jemput_turun', $allIds)
        ->get()
        ->keyBy('id_titik_jemput_turun');

        foreach ($tickets as $ticket) {
            if ($ticket->id_titik_jemput_turun) {
                $ids = array_map('trim', explode(',', $ticket->id_titik_jemput_turun));
                $ticket->pickup = $titikCollection[$ids[0]] ?? null;
                $ticket->dropoff = $titikCollection[$ids[1]] ?? null;
            }
        }

        return view('customer.ticket.riwayat', compact('tickets'));
    }

    public function eticket($id)
    {
        $pemesanan = Pemesanan_Tiket::with('jadwal.rute')
                        ->findOrFail($id);
        $pickup = Titik_Jemput_Turun::find(explode(',', $pemesanan->id_titik_jemput_turun)[0]);
        $dropoff = Titik_Jemput_Turun::find(explode(',', $pemesanan->id_titik_jemput_turun)[1]);

        return view('customer.ticket.e-ticket', compact('pemesanan','pickup','dropoff'));
    }


    public function downloadEticket($id)
    {
        $pemesanan = Pemesanan_Tiket::with('jadwal.rute')->findOrFail($id);

        $pickup = Titik_Jemput_Turun::find(explode(',', $pemesanan->id_titik_jemput_turun)[0]);
        $dropoff = Titik_Jemput_Turun::find(explode(',', $pemesanan->id_titik_jemput_turun)[1]);

        $pdf = Pdf::loadView('customer.ticket.e-ticket_pdf', compact(
            'pemesanan',
            'pickup',
            'dropoff'
        ));

        return $pdf->download('E-Tiket-'.$pemesanan->kode_booking.'.pdf');
    }
}
