<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RitByproduk extends Model
{
    protected $fillable = [
        'rit_id',
        'byproduk_id'
    ];

    public function rit()
    {
        return $this->belongsTo(Rit::class);
    }

    public function byproduk()
    {
        return $this->belongsTo(Byproduk::class);
    }

    public function timbangans()
    {
        return $this->hasMany(TimbanganByproduk::class);
    }
}
