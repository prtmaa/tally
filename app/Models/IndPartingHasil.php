<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndPartingHasil extends Model
{
    protected $table = 'ind_parting_hasil';

    protected $fillable = [
        'ind_hasil_id',
        'ind_parting_id',
        'is_reject',
    ];

    protected $casts = [
        'is_reject' => 'boolean',
    ];

    public function scopeNonReject($query)
    {
        return $query->where('is_reject', false);
    }

    public function hasil()
    {
        return $this->belongsTo(IndHasil::class, 'ind_hasil_id');
    }

    public function parting()
    {
        return $this->belongsTo(IndParting::class, 'ind_parting_id');
    }

    public function timbangans()
    {
        return $this->hasMany(IndTimbanganPartingHasil::class, 'parting_hasil_id')->orderBy('urutan');
    }
}
