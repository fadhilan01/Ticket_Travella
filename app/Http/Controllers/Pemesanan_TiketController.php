<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemesanan_Tiket;
use App\Models\User;
use App\Models\Jadwal;
use App\Models\Titik_Jemput_Turun;
use Carbon\Carbon;
use App\Mail\BookingConfirmedMail;
use Illuminate\Support\Facades\Mail;

class Pemesanan_TiketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // ubah pending → expired (lebih dari 30 menit)
        Pemesanan_Tiket::where('status', 'Pending')
            ->where('created_at', '<', Carbon::now()->subMinutes(30))
            ->update([
                'status' => 'Expired'
            ]);

        // hapus otomatis expired setelah 10 meniti
        Pemesanan_Tiket::where('status', 'Expired')
            ->where('updated_at', '<', Carbon::now()->subMinutes(10))
            ->delete();

        $pemesanan_tiket = Pemesanan_Tiket::with([
            'user',
            'jadwal.rute',
            'jadwal.kendaraan'
        ])
        ->orderBy('created_at','desc')
        ->get();

        return view('admin.pemesanan_tiket.index', compact('pemesanan_tiket'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all(); 
        $jadwals = Jadwal::with(['rute','kendaraan'])->get(); 
        $titik = Titik_Jemput_Turun::all(); 

        return view('admin.pemesanan_tiket.create', compact('users', 'jadwals', 'titik'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_user' => 'required|exists:users,id',
            'id_jadwal' => 'required|exists:jadwal,id_jadwal',
            'id_titik_jemput_turun' => 'required|exists:titik_jemput_turun,id_titik_jemput_turun',
            'nama_penumpang' => 'required|string|max:255',
            'jumlah_tiket_dipesan' => 'required|integer|min:1',
            'nomor_kursi_dipilih' => 'required|string|max:255',
            'kode_booking' => 'required|string|max:50|unique:pemesanan_tiket,kode_booking',
            'total_harga' => 'required|numeric|min:0',
            'status' => 'required|in:Pending,Lunas,Expired,Batal',
        ]);

        // Buat kode booking otomatis jika ingin (opsional)
        // $kode_booking = strtoupper(uniqid('BK'));

        // Simpan data
        Pemesanan_Tiket::create([
            'id_user' => $request->id_user,
            'id_jadwal' => $request->id_jadwal,
            'id_titik_jemput_turun' => $request->id_titik_jemput_turun,
            'nama_penumpang' => $request->nama_penumpang,
            'jumlah_tiket_dipesan' => $request->jumlah_tiket_dipesan,
            'nomor_kursi_dipilih' => $request->nomor_kursi_dipilih,
            'kode_booking' => $request->kode_booking,
            'total_harga' => $request->total_harga,
            'status' => $request->status,
        ]);
        
        return redirect()->route('pemesanan_tiket.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
       //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pemesanan = Pemesanan_Tiket::findOrFail($id);
        $users = User::all();
        $jadwals = Jadwal::with(['rute','kendaraan'])->get();
        $titik = Titik_Jemput_Turun::all();

        return view('admin.pemesanan_tiket.edit', compact('pemesanan','users','jadwals','titik'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $pemesanan = Pemesanan_Tiket::findOrFail($id);

        $request->validate([
            'id_user' => 'required|exists:users,id',
            'id_jadwal' => 'required|exists:jadwal,id_jadwal',
            'id_titik_jemput_turun' => 'required|exists:titik_jemput_turun,id_titik_jemput_turun',
            'nama_penumpang' => 'required|string|max:255',
            'jumlah_tiket_dipesan' => 'required|integer|min:1',
            'nomor_kursi_dipilih' => 'required|string|max:255',
            'kode_booking' => 'required|string|max:50|unique:pemesanan_tiket,kode_booking,' . $id . ',id_pemesanan_tiket',
            'total_harga' => 'required|numeric|min:0',
            'status' => 'required|in:Pending,Lunas,Expired,Batal',
        ]);

        $pemesanan->update($request->all());

        return redirect()->route('pemesanan_tiket.index')->with('success', 'Data pemesanan tiket berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pemesanan = Pemesanan_Tiket::findOrFail($id);
        $pemesanan->delete();

        return redirect()->route('pemesanan_tiket.index')
        ->with('success', 'Data pemesanan tiket berhasil dihapus!');
    }

    public function konfirmasi($id)
    {
        $pemesanan = Pemesanan_Tiket::with('user')->findOrFail($id);

        $pemesanan->status = 'Lunas';
        $pemesanan->save();

        // Kirim email ke customer
        Mail::to($pemesanan->user->email)
            ->send(new BookingConfirmedMail($pemesanan));

        return redirect()->back()->with('success','Pembayaran dikonfirmasi & Email terkirim');
    }
}
