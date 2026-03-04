<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rute;

class RuteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['rute'] = Rute::get();
        return view('admin.rute.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.rute.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'kota_asal' => 'required|string',
        'kota_tujuan' => 'required|string',
        'harga' => 'required|numeric'
        ]);

        Rute::create([
            'kota_asal' => $request->kota_asal,
            'kota_tujuan' => $request->kota_tujuan,
            'harga' => $request->harga
        ]);

        return redirect('/rute');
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
        $data['rute'] = Rute::find($id);
        return view('admin.rute.edit',$data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $rute = Rute::find($id);
        $rute->fill($request->all())->update();

        return redirect('rute')->with('success', "Data rute dengan ID $id berhasil diperbarui!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $rute = Rute::find($id)->delete();
        return redirect('rute')->with('success', "Data rute dengan ID $id berhasil dihapus!");
    }


    public function reverse(Request $request)
    {
        $rute = Rute::findOrFail($request->id_rute);

        // Buat rute baru dengan kota asal dan tujuan terbalik
        Rute::create([
            'kota_asal' => $rute->kota_tujuan,
            'kota_tujuan' => $rute->kota_asal,
            'harga' => $rute->harga,
        ]);

        return redirect()->back()->with('success', 'Rute berhasil dibalik dan ditambahkan!');
    }

}
