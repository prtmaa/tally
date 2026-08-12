<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimbanganByproduk extends Model
{
    protected $fillable = [
        'rit_byproduk_id',
        'pcs',
        'berat',
        'urutan'
    ];

    public function ritByproduk()
    {
        return $this->belongsTo(RitByproduk::class);
    }
}
