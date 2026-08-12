<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\OwnedByUser;

class TanggalByproduk extends Model
{

    use OwnedByUser;
    protected $fillable = [
        'tanggal',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function rits()
    {
        return $this->hasMany(Rit::class);
    }
}
