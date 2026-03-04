<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Rute;
use App\Models\Kendaraan;

class JadwalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jadwal = Jadwal::with([
            'rute:id_rute,kota_asal,kota_tujuan,harga',
            'kendaraan:id_kendaraan,nama_kendaraan,type,jumlah_kursi,harga'
        ])->latest()->get();

        return view('admin.jadwal.index', compact('jadwal'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $rute = Rute::select('id_rute', 'kota_asal', 'kota_tujuan', 'harga')->get();
        $kendaraan = Kendaraan::select('id_kendaraan', 'nama_kendaraan', 'type', 'jumlah_kursi', 'harga')->get();

        return view('admin.jadwal.create', compact('rute', 'kendaraan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_rute' => 'required|exists:rute,id_rute',
            'id_kendaraan' => 'required|exists:kendaraan,id_kendaraan',
            'tanggal' => 'required|date',
            'waktu' => 'required',
            'jumlah_kursi_tersedia' => 'required|integer|min:1',
        ]);

        $rute = Rute::findOrFail($request->id_rute);
        $kendaraan = Kendaraan::findOrFail($request->id_kendaraan);

        // contoh total harga = harga rute + harga kendaraan
        $totalHarga = $rute->harga + $kendaraan->harga;

        Jadwal::create([
            'id_rute' => $request->id_rute,
            'id_kendaraan' => $request->id_kendaraan,
            'tanggal' => $request->tanggal,
            'waktu' => $request->waktu,
            'jumlah_kursi_tersedia' => $request->jumlah_kursi_tersedia,
            'total_harga' => $totalHarga,
        ]);

        return redirect('/jadwal')->with('success', 'Jadwal berhasil ditambahkan');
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
        $jadwal = Jadwal::findOrFail($id);
        $rute = Rute::select('id_rute', 'kota_asal', 'kota_tujuan', 'harga')->get();
        $kendaraan = Kendaraan::select('id_kendaraan', 'nama_kendaraan', 'type', 'jumlah_kursi', 'harga')->get();

        return view('admin.jadwal.edit', compact('jadwal', 'rute', 'kendaraan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'id_rute' => 'required|exists:rute,id_rute',
            'id_kendaraan' => 'required|exists:kendaraan,id_kendaraan',
            'tanggal' => 'required|date',
            'waktu' => 'required',
            'jumlah_kursi_tersedia' => 'required|integer|min:1',
        ]);

        $jadwal = Jadwal::findOrFail($id);
        $rute = Rute::findOrFail($request->id_rute);
        $kendaraan = Kendaraan::findOrFail($request->id_kendaraan);

        $totalHarga = $rute->harga + $kendaraan->harga;

        $jadwal->update([
            'id_rute' => $request->id_rute,
            'id_kendaraan' => $request->id_kendaraan,
            'tanggal' => $request->tanggal,
            'waktu' => $request->waktu,
            'jumlah_kursi_tersedia' => $request->jumlah_kursi_tersedia,
            'total_harga' => $totalHarga,
        ]);

        return redirect('jadwal')->with('success', 'Jadwal berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $jadwal->delete();

        return redirect('jadwal')->with('success', 'Jadwal berhasil dihapus');
    }
}
