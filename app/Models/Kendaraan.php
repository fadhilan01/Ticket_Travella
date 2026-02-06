<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    use HasFactory;
    protected $table = 'kendaraan';
    protected $connection = 'mysql';
    protected $primaryKey = 'id_kendaraan';
    protected $fillable = array('nama_kendaraan', 'type', 'jumlah_kursi', 'harga');
    public $timestamps = true;
}
