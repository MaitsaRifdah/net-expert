<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriGejala extends Model
{
    protected $table = 'kategori_gejala';

    protected $fillable = ['nama', 'urutan'];

    public function gejala(): HasMany
    {
        return $this->hasMany(Gejala::class, 'kategori_id')->orderBy('kode');
    }
}
