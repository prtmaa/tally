<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IndBahan extends Model
{

    protected $table = 'ind_bahan';

    protected $fillable = [
        'nama_bahan',
        'kode',
    ];

    public function indPartingBahan()
    {
        return $this->hasMany(IndPartingBahan::class);
    }
}
