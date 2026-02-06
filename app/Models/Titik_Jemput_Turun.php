<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Titik_Jemput_Turun extends Model
{
    use HasFactory;
    protected $table = 'titik_jemput_turun';
    protected $connection = 'mysql';
    protected $primaryKey = 'id_titik_jemput_turun';
    protected $fillable = array('id_rute', 'nama_titik', 'alamat');
    public $timestamps = true;

    public function rute()
    {
        return $this->belongsTo(Rute::class, 'id_rute', 'id_rute');
    }
}
