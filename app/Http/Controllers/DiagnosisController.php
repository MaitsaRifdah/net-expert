<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\Keluhan;
use App\Services\BackwardChaining;
use App\Services\PencocokGejala;
use Illuminate\Http\Request;

class DiagnosisController extends Controller
{
    /** Langkah 1: Pilih keluhan (tujuan utama), atau ceritakan masalah dengan kalimat sendiri. */
    public function pilihKeluhan()
    {
        return view('diagnosis.pilih-keluhan', [
            'keluhan' => Keluhan::orderBy('urutan')->get(),
        ]);
    }

    /** Pengguna awam menulis masalahnya -> sistem memilih satu keluhan (tujuan utama). */
    public function cerita(Request $request, PencocokGejala $pencocok)
    {
        $data = $request->validate([
            'cerita' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'cerita.required' => 'Tuliskan dulu masalah yang Anda alami.',
            'cerita.min'      => 'Ceritanya terlalu singkat, tuliskan sedikit lebih lengkap.',
        ]);

        $id = $pencocok->cocokkanKeluhan($data['cerita']);

        if (! $id) {
            return redirect()->route('diagnosis.pilih')
                ->withInput()
                ->withErrors(['cerita' => 'Sistem belum bisa mengenali keluhan dari cerita Anda. Coba tulis dengan kalimat lain, atau pilih keluhan di bawah.']);
        }

        return $this->mulaiDengan($request, $id);
    }

    /** Mulai penelusuran untuk keluhan yang dipilih. */
    public function mulai(Request $request)
    {
        $data = $request->validate([
            'keluhan_id' => ['required', 'exists:keluhan,id'],
        ], [
            'keluhan_id.required' => 'Pilih salah satu keluhan terlebih dahulu.',
        ]);

        return $this->mulaiDengan($request, (int) $data['keluhan_id']);
    }

    /** Langkah 2: Verifikasi. Sistem menguji dugaan penyebab dan menanyakan gejalanya. */
    public function tanya(BackwardChaining $mesin)
    {
        $keluhan = $this->keluhan();
        if (! $keluhan) {
            return redirect()->route('diagnosis.pilih');
        }

        $jawaban = session('bc_jawaban', []);
        $inferensi = $mesin->infer($keluhan, $jawaban);

        if ($inferensi['status'] !== 'tanya') {
            return redirect()->route('diagnosis.hasil');
        }

        return view('diagnosis.tanya', [
            'keluhan'     => $keluhan,
            'inferensi'   => $inferensi,
            'jumlahTanya' => count($jawaban) + 1,
            'bisaKembali' => count($jawaban) > 0,
        ]);
    }

    /** Simpan jawaban (ya, tidak, tidak_tahu) untuk satu gejala, lalu lanjutkan penelusuran. */
    public function jawab(Request $request)
    {
        $data = $request->validate([
            'gejala'  => ['required', 'string', 'exists:gejala,kode'],
            'jawaban' => ['required', 'in:ya,tidak,tidak_tahu'],
        ]);

        $jawaban = $request->session()->get('bc_jawaban', []);
        $jawaban[$data['gejala']] = $data['jawaban'];
        $request->session()->put('bc_jawaban', $jawaban);

        return redirect()->route('diagnosis.tanya');
    }

    /** Batalkan jawaban terakhir. */
    public function kembali(Request $request)
    {
        $jawaban = $request->session()->get('bc_jawaban', []);
        array_pop($jawaban);
        $request->session()->put('bc_jawaban', $jawaban);

        return redirect()->route('diagnosis.tanya');
    }

    /** Langkah 3: Hasil Diagnosis = SATU kesimpulan akhir (atau tidak ditemukan). */
    public function hasil(BackwardChaining $mesin)
    {
        $keluhan = $this->keluhan();
        if (! $keluhan) {
            return redirect()->route('diagnosis.pilih');
        }

        $inferensi = $mesin->infer($keluhan, session('bc_jawaban', []));

        if ($inferensi['status'] === 'tanya') {
            return redirect()->route('diagnosis.tanya');
        }

        return view('diagnosis.hasil', [
            'keluhan'   => $keluhan,
            'inferensi' => $inferensi,
        ]);
    }

    /** Langkah 4: Penjelasan penelusuran backward chaining. */
    public function penjelasan(BackwardChaining $mesin)
    {
        $keluhan = $this->keluhan();
        if (! $keluhan) {
            return redirect()->route('diagnosis.pilih');
        }

        $inferensi = $mesin->infer($keluhan, session('bc_jawaban', []));

        if ($inferensi['status'] === 'tanya') {
            return redirect()->route('diagnosis.tanya');
        }

        if (empty($inferensi['kesimpulan'])) {
            return redirect()->route('diagnosis.hasil');
        }

        return view('diagnosis.penjelasan', [
            'keluhan'    => $keluhan,
            'inferensi'  => $inferensi,
            'judul'      => $inferensi['kesimpulan']['gangguan']->nama,
        ]);
    }

    /** Diagnosis ulang: kosongkan keluhan dan jawaban. */
    public function ulang(Request $request)
    {
        $request->session()->forget(['bc_keluhan', 'bc_jawaban']);

        return redirect()->route('diagnosis.pilih');
    }

    private function mulaiDengan(Request $request, int $keluhanId)
    {
        $request->session()->put('bc_keluhan', $keluhanId);
        $request->session()->forget('bc_jawaban');

        return redirect()->route('diagnosis.tanya');
    }

    private function keluhan(): ?Keluhan
    {
        $id = session('bc_keluhan');

        return $id ? Keluhan::find($id) : null;
    }
}
