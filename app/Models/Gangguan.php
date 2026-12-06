<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gangguan extends Model
{
    protected $casts = ['akhir' => 'boolean'];

    protected $table = 'gangguan';

    protected $fillable = ['kode', 'nama', 'solusi', 'akhir', 'prioritas'];

    public function aturan(): HasMany
    {
        return $this->hasMany(Aturan::class, 'gangguan_id');
    }
}