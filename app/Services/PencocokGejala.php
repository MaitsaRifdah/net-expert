<?php

namespace App\Services;

use App\Models\Gejala;
use App\Models\Keluhan;

/**
 * Mengubah cerita bebas pengguna awam menjadi daftar kode gejala.
 * Metode: pencocokan kata kunci (kolom gejala.kata_kunci) + kemiripan kata pada nama gejala.
 */
class PencocokGejala
{
    private const STOP = [
        'yang', 'dan', 'di', 'ke', 'dari', 'pada', 'untuk', 'dengan', 'saya', 'aku', 'itu', 'ini',
        'ada', 'atau', 'jadi', 'karena', 'sih', 'dong', 'lagi', 'sudah', 'udah', 'juga', 'lalu',
        'terus', 'tapi', 'tetapi', 'padahal', 'sangat', 'sekali', 'agak', 'mau', 'kalau', 'kalo',
        'saat', 'ketika', 'muncul', 'pesan', 'hasil', 'tidak', 'bisa', 'yaitu',
    ];

    /** @return string[] kode gejala yang dikenali, diurutkan dari skor tertinggi */
    public function cocokkan(string $cerita): array
    {
        $teks = $this->normal($cerita);
        if ($teks === '') {
            return [];
        }

        $kataTeks = array_values(array_filter(explode(' ', $teks)));
        $kataBermakna = array_diff($kataTeks, self::STOP);
        $padded = ' ' . $teks . ' ';
        $hasil = [];

        foreach (Gejala::all() as $g) {
            $skor = 0;

            // 1) Kata kunci / frasa
            foreach (explode(',', (string) $g->kata_kunci) as $frasa) {
                $f = $this->normal($frasa);
                if ($f === '') {
                    continue;
                }
                $kataFrasa = explode(' ', $f);
                $n = count($kataFrasa);

                if (str_contains($padded, ' ' . $f . ' ')) {
                    $skor += 3 * $n;                       // frasa muncul utuh
                } elseif (count(array_diff($kataFrasa, $kataTeks)) === 0) {
                    $skor += 2 * $n;                       // semua kata ada tapi tidak berurutan
                }
            }

            // 2) Kemiripan dengan nama gejala (minimal 2 kata bermakna sama)
            $kataGejala = array_filter(
                array_unique(array_diff(explode(' ', $this->normal($g->nama)), self::STOP)),
                fn ($k) => mb_strlen($k) >= 4
            );
            $sama = count(array_intersect($kataGejala, $kataBermakna));
            if ($sama >= 2) {
                $skor += $sama * 2;
            }

            if ($skor >= 3) {
                $hasil[$g->kode] = $skor;
            }
        }

        arsort($hasil);

        return array_keys($hasil);
    }

    /**
     * Mengubah cerita bebas menjadi SATU keluhan (tujuan utama) berdasarkan kolom keluhan.kata_kunci.
     * @return int|null id keluhan, atau null bila tidak dikenali
     */
    public function cocokkanKeluhan(string $cerita): ?int
    {
        $teks = $this->normal($cerita);
        if ($teks === '') {
            return null;
        }

        $kataTeks = array_values(array_filter(explode(' ', $teks)));
        $padded = ' ' . $teks . ' ';
        $terbaik = null;
        $skorTerbaik = 0;

        foreach (Keluhan::orderBy('urutan')->get() as $k) {
            $skor = 0;
            foreach (explode(',', (string) $k->kata_kunci) as $frasa) {
                $f = $this->normal($frasa);
                if ($f === '') {
                    continue;
                }
                $kataFrasa = explode(' ', $f);
                $n = count($kataFrasa);

                if (str_contains($padded, ' ' . $f . ' ')) {
                    $skor += 3 * $n;
                } elseif (count(array_diff($kataFrasa, $kataTeks)) === 0) {
                    $skor += 2 * $n;
                }
            }
            if ($skor > $skorTerbaik) {
                $skorTerbaik = $skor;
                $terbaik = $k->id;
            }
        }

        return $skorTerbaik >= 3 ? $terbaik : null;
    }

    private function normal(string $s): string
    {
        $s = mb_strtolower($s);
        $s = preg_replace('/[^\p{L}\p{N}]+/u', ' ', $s);
        $s = ' ' . trim($s) . ' ';

        // bahasa sehari-hari -> baku
        $s = str_replace(
            [' gak ', ' ga ', ' nggak ', ' enggak ', ' ngga ', ' tak ', ' gabisa ', ' wi fi ', ' yg ', ' lemot ', ' hp '],
            [' tidak ', ' tidak ', ' tidak ', ' tidak ', ' tidak ', ' tidak ', ' tidak bisa ', ' wifi ', ' yang ', ' lambat ', ' perangkat '],
            $s
        );

        // buang akhiran -nya ("wifinya" -> "wifi")
        $s = preg_replace('/(\p{L}{3,})nya\b/u', '$1', $s);

        return trim(preg_replace('/\s+/', ' ', $s));
    }
}
