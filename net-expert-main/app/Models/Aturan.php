<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Aturan extends Model
{
    protected $table = 'aturan';

    protected $fillable = ['kode', 'gangguan_id'];

    public function gangguan(): BelongsTo
    {
        return $this->belongsTo(Gangguan::class, 'gangguan_id');
    }

    /** Gejala yang menjadi syarat (bagian IF, digabung AND). */
    public function gejala(): BelongsToMany
    {
        return $this->belongsToMany(Gejala::class, 'aturan_gejala', 'aturan_id', 'gejala_id');
    }
}
