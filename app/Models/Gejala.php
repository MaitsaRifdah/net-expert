<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Gejala extends Model
{
    protected $table = 'gejala';

    protected $fillable = ['kode', 'nama', 'kategori_id', 'kata_kunci', 'pertanyaan', 'cara_cek'];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriGejala::class, 'kategori_id');
    }

    public function aturan(): BelongsToMany
    {
        return $this->belongsToMany(Aturan::class, 'aturan_gejala', 'gejala_id', 'aturan_id');
    }
}