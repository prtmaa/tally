<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndTimbanganPartingHasil extends Model
{
    protected $table = 'ind_timbangan_parting_hasil';

    public $timestamps = false;

    protected $fillable = [
        'parting_hasil_id',
        'pcs',
        'berat',
        'bumbu',
        'air',
        'warna',
        'urutan',
    ];

    public function partingHasil()
    {
        return $this->belongsTo(IndPartingHasil::class, 'parting_hasil_id');
    }
}
