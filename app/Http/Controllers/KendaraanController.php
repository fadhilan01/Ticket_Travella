<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kendaraan;

class KendaraanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['kendaraan'] = Kendaraan::get();
        return view('admin.kendaraan.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.kendaraan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'nama_kendaraan' => 'required|string',
        'type' => 'required|string',
        'jumlah_kursi' => 'required|numeric',
        'harga' => 'required|numeric'
        ]);

        Kendaraan::create([
            'nama_kendaraan' => $request->nama_kendaraan,
            'type' => $request->type,
            'jumlah_kursi' => $request->jumlah_kursi,
            'harga' => $request->harga
        ]);

        return redirect('/kendaraan')->with('success', "Data kendaraan berhasil ditambahkan!");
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
        $data['kendaraan'] = Kendaraan::find($id);
        return view('admin.kendaraan.edit',$data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kendaraan = Kendaraan::find($id);
        $kendaraan->fill($request->all())->update();
        return redirect('kendaraan')->with('success', "Data kendaraan dengan ID $id berhasil diubah!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kendaraan = Kendaraan::find($id)->delete();
        return redirect('kendaraan')->with('success', "Data kendaraan dengan ID $id berhasil dihapus!");
    }
}
