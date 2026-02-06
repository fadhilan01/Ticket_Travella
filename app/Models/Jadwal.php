<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;
    protected $table = 'jadwal';
    protected $connection = 'mysql';
    protected $primaryKey = 'id_jadwal';
    protected $fillable = array('id_rute', 'id_kendaraan', 'tanggal', 'waktu', 'jumlah_kursi_tersedia', 'total_harga');
    public $timestamps = true;

    public function rute()
    {
        return $this->belongsTo(Rute::class, 'id_rute', 'id_rute');
    }

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class, 'id_kendaraan', 'id_kendaraan');
    }
}
