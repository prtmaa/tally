<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IndSupplier extends Model
{
    protected $table = 'ind_supplier';

    protected $fillable = [
        'nama_supplier',
        'keterangan',
    ];

    public function indPartingBahan()
    {
        return $this->hasMany(IndPartingBahan::class);
    }
}
