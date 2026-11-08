<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndTimbanganPartingBahan extends Model
{
    protected $table = 'ind_timbangan_parting_bahan';

    public $timestamps = false;

    protected $fillable = [
        'parting_bahan_id',
        'pcs',
        'berat',
        'urutan',
    ];

    public function partingBahan()
    {
        return $this->belongsTo(IndPartingBahan::class, 'parting_bahan_id');
    }
}
