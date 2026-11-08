<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndTimbanganMarinasiHasil extends Model
{
    protected $table = 'ind_timbangan_marinasi_hasil';

    public $timestamps = false;

    protected $fillable = [
        'marinasi_hasil_id',
        'pcs',
        'berat',
        'urutan',
    ];

    public function marinasiHasil()
    {
        return $this->belongsTo(IndMarinasiHasil::class, 'marinasi_hasil_id');
    }
}
