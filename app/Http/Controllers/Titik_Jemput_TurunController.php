<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Titik_Jemput_Turun;
use App\Models\Rute;

class Titik_Jemput_TurunController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Titik_Jemput_Turun::with('rute');

        if ($request->filled('kota')) {
            $query->whereHas('rute', function ($q) use ($request) {
                $q->where('kota_asal', $request->kota);
            });
        }

        $titik_jemput_turun = $query->get();

        $rute = Rute::all();

        return view('admin.titik_jemput_turun.index', compact('titik_jemput_turun','rute'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $rute = Rute::all(); 
        return view('admin.titik_jemput_turun.create', compact('rute'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_rute'    => 'required|exists:rute,id_rute',
            'nama_titik' => 'required|string|max:255',
            'alamat'     => 'required|string|max:255',
        ]);

        Titik_Jemput_Turun::create([
            'id_rute'     => $request->id_rute,
            'nama_titik'  => $request->nama_titik,
            'alamat'      => $request->alamat,
        ]);

        return redirect('/titik_jemput_turun')->with('success', 'Data Titik Jemput dan Turun berhasil ditambahkan.');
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
        $titik_jemput_turun = Titik_Jemput_Turun::findOrFail($id);
        $rute  = Rute::all();

        return view('admin.titik_jemput_turun.edit', compact('titik_jemput_turun', 'rute'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'id_rute'    => 'required|exists:rute,id_rute',
            'nama_titik' => 'required|string|max:255',
            'alamat'     => 'required|string|max:255',
        ]);

        $titik_jemput_turun = Titik_Jemput_Turun::findOrFail($id);

        $titik_jemput_turun->update([
            'id_rute'     => $request->id_rute,
            'nama_titik'  => $request->nama_titik,
            'alamat'      => $request->alamat,
        ]);

        return redirect('/titik_jemput_turun')->with('success', 'Data Titik Jemput dan Turun berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $titik_jemput_turun = Titik_Jemput_Turun::findOrFail($id);
        $titik_jemput_turun->delete();

        return redirect('/titik_jemput_turun')->with('success', 'Data Titik Jemput dan Turun berhasil dihapus.');
    }
}
