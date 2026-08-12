<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NamaDo extends Model
{
    use HasFactory;
    protected $table = 'dos';
    protected $fillable = ['nama_do'];
}
