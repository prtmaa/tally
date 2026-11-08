<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IndTanggalParting extends Model
{
    use HasFactory;

    protected $table = 'ind_tanggal_parting';

    protected $fillable = [
        'tanggal',
        'user_id',
        'note',
    ];

    public function isOwner(): bool
    {
        return $this->user_id === auth()->id();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parting()
    {
        return $this->hasMany(IndParting::class);
    }
}
