<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndPartingBahan extends Model
{
    protected $table = 'ind_parting_bahan';

    protected $fillable = [
        'ind_bahan_id',
        'ind_supplier_id',
        'ind_parting_id',
    ];

    public function bahan()
    {
        return $this->belongsTo(IndBahan::class, 'ind_bahan_id');
    }

    public function supplier()
    {
        return $this->belongsTo(IndSupplier::class, 'ind_supplier_id');
    }

    public function parting()
    {
        return $this->belongsTo(IndParting::class, 'ind_parting_id');
    }

    public function timbangans()
    {
        return $this->hasMany(IndTimbanganPartingBahan::class, 'parting_bahan_id')->orderBy('urutan');
    }
}
