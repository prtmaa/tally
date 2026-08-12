<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Byproduk extends Model
{
    protected $fillable = [
        'nama',
        'kode',
        'warna'
    ];

    public function ritByproduks()
    {
        return $this->hasMany(RitByproduk::class);
    }
}
