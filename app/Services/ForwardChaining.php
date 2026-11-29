<?php

namespace App\Services;

use App\Models\Aturan;

class ForwardChaining
{
    /**
     * Mesin inferensi forward chaining.
     * Siklus: (1) cocokkan aturan dengan memori kerja -> (2) resolusi konflik -> (3) satu kesimpulan akhir.
     */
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

        // ---------- RESOLUSI KONFLIK: pilih SATU kesimpulan akhir ----------
        // 1) Specificity : aturan dengan syarat paling banyak menang.
        // 2) Prioritas   : angka prioritas gangguan lebih kecil menang (penyebab paling mendasar dulu).
        // 3) Urutan kode : aturan yang lebih awal menang.
        $urut = collect($terpicu)->values()->sort(fn ($a, $b) =>
            count($b['syarat']) <=> count($a['syarat'])
            ?: $a['aturan']->gangguan->prioritas <=> $b['aturan']->gangguan->prioritas
            ?: strnatcmp($a['aturan']->kode, $b['aturan']->kode)
        )->values();

        $kesimpulan = null;
        if ($urut->isNotEmpty()) {
            $menang = $urut->first();

            // Pesaing terkuat = aturan terpicu lain yang menunjuk ke gangguan berbeda.
            $pesaing = $urut->first(fn ($t) => $t['aturan']->gangguan_id !== $menang['aturan']->gangguan_id);

            $alasan = null;
            if ($pesaing) {
                $alasan = count($menang['syarat']) > count($pesaing['syarat'])
                    ? 'Aturan ' . $menang['aturan']->kode . ' paling spesifik (' . count($menang['syarat']) . ' syarat terpenuhi).'
                    : ($menang['aturan']->gangguan->prioritas < $pesaing['aturan']->gangguan->prioritas
                        ? 'Jumlah syarat sama, maka dipilih gangguan dengan prioritas penanganan tertinggi (penyebab paling mendasar).'
                        : 'Jumlah syarat dan prioritas sama, maka dipilih aturan dengan urutan kode paling awal.');
            }

            $kesimpulan = [
                'gangguan'       => $menang['aturan']->gangguan,
                'aturan'         => $menang['aturan'],
                'syarat'         => $menang['syarat'],
                'alasan'         => $alasan,
                'jumlah_terpicu' => $urut->count(),
            ];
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
            'terpicu'     => $urut->all(),
            'kesimpulan'  => $kesimpulan,   // SATU kesimpulan akhir (atau null)
            'penelusuran' => $penelusuran,
            'iterasi'     => $iterasi,
        ];
    }
}