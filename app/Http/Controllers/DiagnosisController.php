<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\KategoriGejala;
use App\Services\ForwardChaining;
use Illuminate\Http\Request;

class DiagnosisController extends Controller
{
    /** Langkah 1: Pilih Gejala (2 bagian: kategori 1-4 dan 5-6). */
    public function pilihGejala()
    {
        $kategori = KategoriGejala::with('gejala')->orderBy('urutan')->get();

        return view('diagnosis.pilih-gejala', [
            'bagian1'  => $kategori->filter(fn ($k) => $k->urutan <= 4)->values(),
            'bagian2'  => $kategori->filter(fn ($k) => $k->urutan > 4)->values(),
            'total'    => Gejala::count(),
            'terpilih' => session('gejala_terpilih', []),
        ]);
    }

    /** Simpan gejala ke memori kerja (session), lalu tampilkan hasil. */
    public function proses(Request $request)
    {
        $data = $request->validate([
            'gejala'   => ['required', 'array', 'min:1'],
            'gejala.*' => ['string', 'exists:gejala,kode'],
        ], [
            'gejala.required' => 'Pilih minimal satu gejala terlebih dahulu.',
            'gejala.min'      => 'Pilih minimal satu gejala terlebih dahulu.',
        ]);

        $request->session()->put('gejala_terpilih', array_values(array_unique($data['gejala'])));

        return redirect()->route('diagnosis.hasil');
    }

    /** Langkah 2: Hasil Diagnosis (gangguan terdeteksi / tidak ditemukan). */
    public function hasil(ForwardChaining $mesin)
    {
        $terpilih = session('gejala_terpilih');
        if (empty($terpilih)) {
            return redirect()->route('diagnosis.pilih');
        }

        return view('diagnosis.hasil', [
            'inferensi' => $mesin->infer($terpilih),
        ]);
    }

    /** Langkah 3: Penjelasan (alur: fakta -> aturan diperiksa -> aturan terpicu -> kesimpulan). */
    public function penjelasan(ForwardChaining $mesin)
    {
        $terpilih = session('gejala_terpilih');
        if (empty($terpilih)) {
            return redirect()->route('diagnosis.pilih');
        }

        $inferensi = $mesin->infer($terpilih);

        // Tanpa kesimpulan tidak ada yang dijelaskan.
        if (empty($inferensi['hasil'])) {
            return redirect()->route('diagnosis.hasil');
        }

        // Aturan yang diperiksa lebih dulu dan tidak cocok (sebelum aturan terpicu pertama).
        $penelusuran = collect($inferensi['penelusuran']);
        $posisiPertama = $penelusuran->search(fn ($p) => $p['terpicu']);
        $tidakCocok = $penelusuran->take($posisiPertama)->map(fn ($p) => $p['aturan']->kode)->values();

        return view('diagnosis.penjelasan', [
            'inferensi'  => $inferensi,
            'tidakCocok' => $tidakCocok,
            'judul'      => collect($inferensi['hasil'])->map(fn ($h) => $h['gangguan']->nama)->implode(' dan '),
        ]);
    }

    /** Diagnosis ulang: kosongkan memori kerja. */
    public function ulang(Request $request)
    {
        $request->session()->forget('gejala_terpilih');

        return redirect()->route('diagnosis.pilih');
    }
}
