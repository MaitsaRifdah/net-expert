<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Aturan extends Model
{
    protected $table = 'aturan';

    protected $fillable = ['kode', 'gangguan_id', 'operator'];

    public function gangguan(): BelongsTo
    {
        return $this->belongsTo(Gangguan::class, 'gangguan_id');
    }

    /** Gejala yang menjadi syarat (bagian JIKA, digabung sesuai kolom operator: AND atau ATAU). */
    public function gejala(): BelongsToMany
    {
        return $this->belongsToMany(Gejala::class, 'aturan_gejala', 'aturan_id', 'gejala_id');
    }

    /** Syarat berupa kesimpulan antara (aturan berantai): kesimpulan aturan lain dipakai sebagai syarat. */
    public function syaratGangguan(): BelongsToMany
    {
        return $this->belongsToMany(Gangguan::class, 'aturan_syarat_gangguan', 'aturan_id', 'gangguan_id');
    }
}
