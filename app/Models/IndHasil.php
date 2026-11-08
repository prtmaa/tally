<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IndHasil extends Model
{
    protected $table = 'ind_hasil';

    protected $fillable = [
        'nama_hasil',
        'kode',
    ];
}
