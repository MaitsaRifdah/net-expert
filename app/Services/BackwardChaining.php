<?php

namespace App\Services;

use App\Models\Gangguan;
use App\Models\Gejala;
use App\Models\Keluhan;

/**
 * Mesin inferensi backward chaining murni (goal-driven) dengan aturan berantai.
 *
 * Pohon tujuan:
 *   keluhan (tujuan utama) -> dugaan penyebab (sub-tujuan)
 *     -> aturan JIKA syarat MAKA kesimpulan
 *        syarat berupa gejala (ditanyakan ke pengguna) atau kesimpulan antara (dibuktikan lewat aturan lain)
 *
 * Contoh rantai: jika gejala a dan b maka kesimpulan c; jika c dan gejala f maka penyebab d.
 * Untuk membuktikan d, mesin lebih dulu membuktikan c (mundur), lalu menanyakan gejala yang belum diketahui.
 * Jawaban "tidak tahu" membuat suatu kesimpulan belum bisa dipastikan.
 */
class BackwardChaining
{
    /**
     * @param array<string,string> $jawaban kode gejala => 'ya' | 'tidak' | 'tidak_tahu'. Tidak ada = belum ditanya.
     */
    public function infer(Keluhan $keluhan, array $jawaban): array
    {
        $fakta = [];
        foreach ($jawaban as $kode => $nilai) {
            $fakta[$kode] = match ($nilai) {
                'ya'    => true,
                'tidak' => false,
                default => 'lewat',
            };
        }

        $semua = Gangguan::with(['aturan.gejala', 'aturan.syaratGangguan'])->get()->keyBy('id');

        $idTujuan = $keluhan->gangguan()->pluck('gangguan.id')->all();
        $tujuan = $semua->filter(fn ($g) => $g->akhir && (empty($idTujuan) || in_array($g->id, $idTujuan, true)));

        // Urutan pemeriksaan hanya dari prioritas (penyebab paling mendasar dulu), bukan dari jawaban.
        $urut = $tujuan
            ->filter(fn ($g) => $g->aturan->isNotEmpty())
            ->sort(fn ($a, $b) => ($a->prioritas <=> $b->prioritas) ?: strnatcmp($a->kode, $b->kode))
            ->values();

        $memo = [];
        $jejak = [];
        $belumPasti = [];

        foreach ($urut as $gangguan) {
            $hasil = $this->buktikan($gangguan, $fakta, $semua, $memo, []);

            if ($hasil['hasil'] === 'terbukti') {
                $jejak[] = ['gangguan' => $gangguan, 'hasil' => 'terbukti', 'alasan' => []];

                return [
                    'status'      => 'selesai',
                    'kesimpulan'  => ['gangguan' => $gangguan, 'rantai' => $hasil['rantai']],
                    'hipotesis'   => $gangguan,
                    'pertanyaan'  => null,
                    'jejak'       => $jejak,
                    'belum_pasti' => $belumPasti,
                ];
            }

            if ($hasil['hasil'] === 'tanya') {
                $jejak[] = ['gangguan' => $gangguan, 'hasil' => 'tanya', 'alasan' => []];

                return [
                    'status'      => 'tanya',
                    'kesimpulan'  => null,
                    'hipotesis'   => $gangguan,
                    'pertanyaan'  => Gejala::where('kode', $hasil['tanya'])->first(),
                    'jejak'       => $jejak,
                    'belum_pasti' => $belumPasti,
                ];
            }

            if ($hasil['hasil'] === 'belum_pasti') {
                $belumPasti[] = $gangguan;
            }
            $jejak[] = ['gangguan' => $gangguan, 'hasil' => $hasil['hasil'] === 'belum_pasti' ? 'belum_pasti' : 'gugur', 'alasan' => $hasil['alasan']];
        }

        return [
            'status'      => 'tidak_ditemukan',
            'kesimpulan'  => null,
            'hipotesis'   => null,
            'pertanyaan'  => null,
            'jejak'       => $jejak,
            'belum_pasti' => $belumPasti,
        ];
    }

    /**
     * Membuktikan satu kesimpulan (penyebab akhir atau kesimpulan antara) secara rekursif.
     *
     * @return array{hasil:string,tanya:?string,rantai:array,alasan:array}
     *   hasil: 'terbukti' | 'gugur' | 'tanya' | 'belum_pasti'
     *   rantai: langkah penalaran yang terbukti, urut dari bawah (gejala) ke atas (kesimpulan)
     */
    private function buktikan(Gangguan $g, array $fakta, $semua, array &$memo, array $tumpukan): array
    {
        if (isset($memo[$g->id])) {
            return $memo[$g->id];
        }
        if (in_array($g->id, $tumpukan, true)) {
            return ['hasil' => 'gugur', 'tanya' => null, 'rantai' => [], 'alasan' => []];   // cegah siklus aturan
        }
        $tumpukan[] = $g->id;

        $terbukti = null;
        $tanya = null;
        $adaBelumPasti = false;
        $alasan = [];

        foreach ($g->aturan->sortBy('kode', SORT_NATURAL) as $aturan) {
            $syarat = [];

            // Kesimpulan antara dibuktikan lebih dulu (mundur), baru gejala.
            foreach ($aturan->syaratGangguan->sortBy('kode', SORT_NATURAL) as $s) {
                $sub = $this->buktikan($semua[$s->id], $fakta, $semua, $memo, $tumpukan);
                $syarat[] = [
                    'jenis'  => 'simpulan',
                    'nama'   => $s->nama,
                    'nilai'  => match ($sub['hasil']) {
                        'terbukti'    => true,
                        'gugur'       => false,
                        'belum_pasti' => 'lewat',
                        default       => null,
                    },
                    'tanya'  => $sub['tanya'],
                    'rantai' => $sub['rantai'],
                ];
            }
            foreach ($aturan->gejala->sortBy('kode', SORT_NATURAL) as $x) {
                $syarat[] = [
                    'jenis'  => 'gejala',
                    'nama'   => $x->nama,
                    'nilai'  => $fakta[$x->kode] ?? null,
                    'tanya'  => $x->kode,
                    'rantai' => [],
                ];
            }

            $nilai = array_column($syarat, 'nilai');
            $adaYa = in_array(true, $nilai, true);
            $adaTidak = in_array(false, $nilai, true);
            $adaLewat = in_array('lewat', $nilai, true);
            $adaBelum = in_array(null, $nilai, true);

            if (count($nilai) === 0) {
                $hasil = 'gugur';
            } elseif ($aturan->operator === 'ATAU') {
                $hasil = $adaYa ? 'terbukti' : ($adaBelum ? 'tanya' : ($adaLewat ? 'belum_pasti' : 'gugur'));
            } else {
                $hasil = $adaTidak ? 'gugur' : ($adaLewat ? 'belum_pasti' : ($adaBelum ? 'tanya' : 'terbukti'));
            }

            foreach ($syarat as $s) {
                if ($s['nilai'] === false) {
                    $alasan[] = $s['nama'];
                }
            }

            if ($hasil === 'terbukti' && $terbukti === null) {
                $rantai = [];
                $dipakai = [];
                foreach ($syarat as $s) {
                    if ($s['nilai'] === true) {
                        $rantai = array_merge($rantai, $s['rantai']);
                        $dipakai[] = $s['nama'];
                    }
                }
                $rantai[] = ['gangguan' => $g, 'syarat' => $dipakai, 'operator' => $aturan->operator];
                $terbukti = $rantai;
            } elseif ($hasil === 'tanya' && $tanya === null) {
                foreach ($syarat as $s) {
                    if ($s['nilai'] === null) {
                        $tanya = $s['tanya'];
                        break;
                    }
                }
            } elseif ($hasil === 'belum_pasti') {
                $adaBelumPasti = true;
            }
        }

        if ($terbukti !== null) {
            $hasil = ['hasil' => 'terbukti', 'tanya' => null, 'rantai' => $terbukti, 'alasan' => []];
        } elseif ($tanya !== null) {
            $hasil = ['hasil' => 'tanya', 'tanya' => $tanya, 'rantai' => [], 'alasan' => []];
        } elseif ($adaBelumPasti) {
            $hasil = ['hasil' => 'belum_pasti', 'tanya' => null, 'rantai' => [], 'alasan' => array_values(array_unique($alasan))];
        } else {
            $hasil = ['hasil' => 'gugur', 'tanya' => null, 'rantai' => [], 'alasan' => array_values(array_unique($alasan))];
        }

        return $memo[$g->id] = $hasil;
    }
}
