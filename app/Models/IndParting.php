<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IndParting extends Model
{
    protected $table = 'ind_parting';

    protected $fillable = [
        'tanggal_parting_id',
        'nama',
        'marinasi',
        'prod_date',
        'klorin',
        'team',
        'mulai',
        'selesai'
    ];

    protected $casts = [
        'klorin' => 'boolean',
    ];

    public function tanggalParting()
    {
        return $this->belongsTo(IndTanggalParting::class, 'tanggal_parting_id');
    }

    public function partingBahan()
    {
        return $this->hasMany(IndPartingBahan::class, 'ind_parting_id');
    }

    public function partingHasil()
    {
        return $this->hasMany(IndPartingHasil::class, 'ind_parting_id');
    }

    public function isOwner()
    {
        return true;
    }
}
