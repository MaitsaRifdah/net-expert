<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Keluhan extends Model
{
    protected $table = 'keluhan';

    protected $fillable = ['kode', 'nama', 'deskripsi', 'kata_kunci', 'urutan'];

    /** Dugaan penyebab untuk keluhan ini. Jika kosong, mesin memeriksa semua gangguan. */
    public function gangguan(): BelongsToMany
    {
        return $this->belongsToMany(Gangguan::class, 'keluhan_gangguan', 'keluhan_id', 'gangguan_id');
    }
}
