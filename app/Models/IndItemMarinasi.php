<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IndItemMarinasi extends Model
{
    use HasFactory;

    protected $table = 'ind_item_marinasi';

    protected $fillable = [
        'nama_hasil',
        'kode',
    ];
}
