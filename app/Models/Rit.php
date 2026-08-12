<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\OwnedByUser;

class Rit extends Model
{
    use OwnedByUser;

    protected $fillable = [
        'tanggal_byproduk_id',
        'nomor_rit'
    ];

    public function tanggal()
    {
        return $this->belongsTo(TanggalByproduk::class, 'tanggal_byproduk_id');
    }

    public function ritByproduks()
    {
        return $this->hasMany(RitByproduk::class);
    }
}
