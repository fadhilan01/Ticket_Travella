<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemesanan_Tiket extends Model
{
    use HasFactory;
    protected $table = 'pemesanan_tiket';
    protected $connection = 'mysql';
    protected $primaryKey = 'id_pemesanan_tiket';
    protected $fillable = array(
        'id_user',
        'id_jadwal',
        'id_titik_jemput_turun',
        'jumlah_tiket_dipesan',
        'nomor_kursi_dipilih',
        'kode_booking',
        'total_harga',
        'nama_penumpang',
        'status');
    public $timestamps = true;

    public function user() {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }


    public function jadwal() {
        return $this->belongsTo(Jadwal::class, 'id_jadwal');
    }

    public function titikJemput() {
        return $this->belongsTo(Titik_Jemput_Turun::class, 'id_titik_jemput_turun');
    }

}
