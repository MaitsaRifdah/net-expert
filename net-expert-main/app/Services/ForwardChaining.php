<?php

namespace App\Services;

use App\Models\Aturan;

/**
 * Mesin inferensi forward chaining (sesuai proposal, Subbab 3.3).
 *
 * 1. Gejala yang dipilih pengguna menjadi fakta di memori kerja.
 * 2. Setiap aturan diperiksa mulai dari R1: jika SEMUA gejala syarat (IF)
 *    ada di memori kerja, aturan dipicu dan gangguan (THEN) menjadi kesimpulan.
 * 3. Kesimpulan ditambahkan ke memori kerja, proses diulang sampai tidak ada
 *    aturan baru yang dapat dipicu.
 */
class ForwardChaining
{
    public function infer(array $kodeGejala): array
    {
        $awal = array_values(array_unique($kodeGejala));
        $memori = $awal;

        $aturanList = Aturan::with(['gejala', 'gangguan'])
            ->get()
            ->sortBy('kode', SORT_NATURAL)
            ->values();

        $terpicu = [];
        $iterasi = 0;

        do {
            $adaBaru = false;
            $iterasi++;

            foreach ($aturanList as $aturan) {
                if (isset($terpicu[$aturan->kode])) {
                    continue;
                }

                $syarat = $aturan->gejala->pluck('kode')->all();

                if (count($syarat) > 0 && count(array_diff($syarat, $memori)) === 0) {
                    $terpicu[$aturan->kode] = [
                        'aturan'  => $aturan,
                        'syarat'  => $syarat,
                        'iterasi' => $iterasi,
                    ];

                    if (! in_array($aturan->gangguan->kode, $memori, true)) {
                        $memori[] = $aturan->gangguan->kode;
                    }

                    $adaBaru = true;
                }
            }
        } while ($adaBaru);

        // Kelompokkan per gangguan (satu gangguan bisa dipicu beberapa aturan).
        $hasil = [];
        foreach ($terpicu as $kodeAturan => $t) {
            $g = $t['aturan']->gangguan;
            $hasil[$g->kode]['gangguan'] = $g;
            $hasil[$g->kode]['aturan'][] = $kodeAturan;
        }

        // Penelusuran semua aturan (untuk halaman Penjelasan).
        $penelusuran = [];
        foreach ($aturanList as $aturan) {
            $syarat = $aturan->gejala->pluck('kode')->all();
            $penelusuran[] = [
                'aturan'  => $aturan,
                'syarat'  => $syarat,
                'terpicu' => isset($terpicu[$aturan->kode]),
                'kurang'  => array_values(array_diff($syarat, $awal)),
            ];
        }

        return [
            'memori_awal' => $awal,
            'terpicu'     => array_values($terpicu),
            'hasil'       => $hasil,
            'penelusuran' => $penelusuran,
            'iterasi'     => $iterasi,
        ];
    }
}
