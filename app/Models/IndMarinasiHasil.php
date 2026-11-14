<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndMarinasiHasil extends Model
{
    protected $table = 'ind_marinasi_hasil';

    protected $fillable = [
        'ind_parting_id',
        'ind_item_marinasi_id',
    ];

    public function hasil()
    {
        return $this->belongsTo(IndItemMarinasi::class, 'ind_item_marinasi_id');
    }

    public function parting()
    {
        return $this->belongsTo(IndParting::class, 'ind_parting_id');
    }

    public function timbangans()
    {
        return $this->hasMany(IndTimbanganMarinasiHasil::class, 'marinasi_hasil_id')->orderBy('urutan');
    }
}
