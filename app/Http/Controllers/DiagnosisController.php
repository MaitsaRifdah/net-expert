<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\KategoriGejala;
use App\Services\ForwardChaining;
use App\Services\PencocokGejala;
use Illuminate\Http\Request;

class DiagnosisController extends Controller
{
    /** Langkah 1: Pilih Gejala (2 bagian: kategori 1-4 dan 5-6) + kotak cerita bebas. */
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

    /** Pengguna awam menulis masalahnya dengan kalimat sendiri -> sistem mengenali gejala. */
    public function cerita(Request $request, PencocokGejala $pencocok)
    {
        $data = $request->validate([
            'cerita' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'cerita.required' => 'Tuliskan dulu masalah yang Anda alami.',
            'cerita.min'      => 'Ceritanya terlalu singkat, tuliskan sedikit lebih lengkap.',
        ]);

        $kode = $pencocok->cocokkan($data['cerita']);

        if (empty($kode)) {
            return redirect()->route('diagnosis.pilih')
                ->withInput()
                ->withErrors(['cerita' => 'Sistem belum bisa mengenali gejala dari cerita Anda. Coba tulis dengan kalimat lain, atau centang gejala secara manual di bawah.']);
        }

        $request->session()->put('gejala_terpilih', $kode);

        return redirect()->route('diagnosis.pilih')
            ->with('info_cerita', count($kode) . ' gejala dikenali dari cerita Anda dan sudah dicentang. Periksa kembali, tambah atau hapus bila perlu, lalu klik "Diagnosis Sekarang".');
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

    /** Langkah 2: Hasil Diagnosis = SATU kesimpulan akhir (atau tidak ditemukan). */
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

    /** Langkah 3: Penjelasan (fakta -> aturan diperiksa -> aturan terpicu -> resolusi konflik -> kesimpulan). */
    public function penjelasan(ForwardChaining $mesin)
    {
        $terpilih = session('gejala_terpilih');
        if (empty($terpilih)) {
            return redirect()->route('diagnosis.pilih');
        }

        $inferensi = $mesin->infer($terpilih);

        // Tanpa kesimpulan tidak ada yang dijelaskan.
        if (empty($inferensi['kesimpulan'])) {
            return redirect()->route('diagnosis.hasil');
        }

        // Aturan yang diperiksa lebih dulu dan tidak cocok (sebelum aturan terpicu pertama).
        $penelusuran = collect($inferensi['penelusuran']);
        $posisiPertama = $penelusuran->search(fn ($p) => $p['terpicu']);
        $tidakCocok = $penelusuran->take($posisiPertama)->map(fn ($p) => $p['aturan']->kode)->values();

        return view('diagnosis.penjelasan', [
            'inferensi'  => $inferensi,
            'tidakCocok' => $tidakCocok,
            'judul'      => $inferensi['kesimpulan']['gangguan']->nama,
        ]);
    }

    /** Diagnosis ulang: kosongkan memori kerja. */
    public function ulang(Request $request)
    {
        $request->session()->forget('gejala_terpilih');

        return redirect()->route('diagnosis.pilih');
    }
}