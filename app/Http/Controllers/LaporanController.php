<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Rute;

class LaporanController extends Controller
{
    private function queryPenjualan($tahun, $bulan, $rute)
    {
        $query = DB::table('pemesanan_tiket as p')
            ->selectRaw("
                p.kode_booking,
                p.status,
                MIN(p.created_at) as tanggal_pesan,
                u.name as nama_pemesan,
                GROUP_CONCAT(p.nama_penumpang SEPARATOR ', ') as nama_penumpang,
                CONCAT(r.kota_asal,' - ',r.kota_tujuan) as nama_rute,
                k.nama_kendaraan,
                k.type,
                SUM(p.jumlah_tiket_dipesan) as jumlah_tiket,
                SUM(p.total_harga) as total_harga
            ")
            ->join('users as u','p.id_user','=','u.id')
            ->join('jadwal as j','p.id_jadwal','=','j.id_jadwal')
            ->join('rute as r','j.id_rute','=','r.id_rute')
            ->join('kendaraan as k','j.id_kendaraan','=','k.id_kendaraan')
            ->where('p.status','Lunas')
            ->groupBy(
                'p.kode_booking',
                'p.status',
                'u.name',
                'r.kota_asal',
                'r.kota_tujuan',
                'k.nama_kendaraan',
                'k.type'
            );

        if ($tahun) {
            $query->whereYear('p.created_at', (int)$tahun);
        }

        if ($bulan) {
            $query->whereMonth('p.created_at', (int)$bulan);
        }

        if ($rute) {
            $query->where('r.id_rute', (int)$rute);
        }

        return $query;
    }

    public function penjualanBulananTiket(Request $request)
    {
        $tahun = $request->tahun ?? date('Y');
        $bulan = $request->bulan;
        $rute  = $request->rute;

        $pemesanan = $this->queryPenjualan($tahun, $bulan, $rute)
                          ->orderByDesc('tanggal_pesan')
                          ->get();

        return view('admin.laporan.index', [
            'pemesanan' => $pemesanan,
            'tahun' => $tahun,
            'bulan_filter' => $bulan,
            'rute_filter' => $rute,
            'rute_list' => Rute::all()
        ]);
    }

    public function cetakPDF(Request $request)
    {
        $tahun = $request->tahun;
        $bulan = $request->bulan;
        $rute  = $request->rute;

        $pemesanan = $this->queryPenjualan($tahun, $bulan, $rute)->get();

        Carbon::setLocale('id');

        $namaBulan = $bulan
            ? Carbon::createFromDate(null, (int)$bulan, 1)->translatedFormat('F')
            : 'Semua-Bulan';

        $namaRute = 'Semua-Rute';

        if ($rute) {
            $ruteData = DB::table('rute')->where('id_rute', $rute)->first();

            if ($ruteData) {
                $namaRute = $ruteData->kota_asal . '-' . $ruteData->kota_tujuan;
            }
        }

        $namaRute = str_replace(' ', '_', $namaRute);
        $namaRute = preg_replace('/[^A-Za-z0-9\-]/', '', $namaRute);

        $namaFile = 'Laporan_Tiket_'
            . ($tahun ?? date('Y')) . '_'
            . $namaBulan . '_'
            . $namaRute . '_'
            . now()->format('His')
            . '.pdf';

        return Pdf::loadView(
                'admin.laporan.cetak_pdf',
                compact('pemesanan','tahun','bulan','namaRute')
            )
            ->setPaper('a4','landscape')
            ->stream($namaFile);
    }
}