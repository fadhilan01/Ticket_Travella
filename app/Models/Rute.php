<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rute extends Model
{
    use HasFactory;
    protected $table = 'rute';
    protected $connection = 'mysql';
    protected $primaryKey = 'id_rute';
    protected $fillable = array('kota_asal', 'kota_tujuan', 'harga');
    public $timestamps = true;

    public function titikJemputTurun()
    {
        return $this->hasMany(Titik_Jemput_Turun::class, 'id_rute', 'id_rute');
    }
}
