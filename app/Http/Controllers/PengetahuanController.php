<?php

namespace App\Http\Controllers;

use App\Models\Aturan;
use App\Models\Gangguan;
use App\Models\Gejala;
use App\Models\KategoriGejala;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Fasilitas pakar untuk menambah/menghapus basis pengetahuan: gejala, gangguan, aturan. */
class PengetahuanController extends Controller
{
    public function index()
    {
        return view('pengetahuan.index', [
            'kategori' => KategoriGejala::with('gejala')->orderBy('urutan')->get(),
            'gangguan' => Gangguan::withCount('aturan')->get()->sortBy('kode', SORT_NATURAL)->values(),
            'aturan'   => Aturan::with(['gejala', 'gangguan'])->get()->sortBy('kode', SORT_NATURAL)->values(),
            'gejala'   => Gejala::with('kategori')->get()->sortBy('kode', SORT_NATURAL)->values(),
        ]);
    }

    public function storeGejala(Request $request)
    {
        $data = $request->validate([
            'nama'        => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'exists:kategori_gejala,id'],
            'kata_kunci'  => ['nullable', 'string', 'max:1000'],
            'pertanyaan'  => ['nullable', 'string', 'max:500'],
            'cara_cek'    => ['nullable', 'string', 'max:500'],
        ], ['nama.required' => 'Nama gejala wajib diisi.']);

        $g = Gejala::create([
            'kode'        => $this->kodeBerikut(Gejala::class, 'G'),
            'nama'        => $data['nama'],
            'kategori_id' => $data['kategori_id'],
            'kata_kunci'  => $data['kata_kunci'] ?? null,
            'pertanyaan'  => $data['pertanyaan'] ?? null,
            'cara_cek'    => $data['cara_cek'] ?? null,
        ]);

        return back()->with('sukses', "Gejala {$g->kode} berhasil ditambahkan.");
    }

    public function storeGangguan(Request $request)
    {
        $data = $request->validate([
            'nama'      => ['required', 'string', 'max:150'],
            'solusi'    => ['required', 'string'],
            'prioritas' => ['nullable', 'integer', 'min:1', 'max:99'],
        ], [
            'nama.required'   => 'Nama gangguan wajib diisi.',
            'solusi.required' => 'Solusi wajib diisi.',
        ]);

        $p = Gangguan::create([
            'kode'      => $this->kodeBerikut(Gangguan::class, 'P'),
            'nama'      => $data['nama'],
            'solusi'    => $data['solusi'],
            'prioritas' => $data['prioritas'] ?? 50,
        ]);

        return back()->with('sukses', "Gangguan {$p->kode} berhasil ditambahkan. Jangan lupa buat aturannya.");
    }

    public function storeAturan(Request $request)
    {
        $data = $request->validate([
            'gangguan_id' => ['required', 'exists:gangguan,id'],
            'gejala'      => ['required', 'array', 'min:1'],
            'gejala.*'    => ['exists:gejala,id'],
            'operator'    => ['required', 'in:AND,ATAU'],
        ], [
            'gangguan_id.required' => 'Pilih gangguan (kesimpulan) untuk aturan ini.',
            'gejala.required'      => 'Pilih minimal satu gejala sebagai syarat aturan.',
        ]);

        $ids = collect($data['gejala'])->map(fn ($i) => (int) $i)->unique()->sort()->values()->all();

        // Tolak aturan dengan himpunan syarat yang sama persis dengan aturan lain.
        $kembar = Aturan::with('gejala')->get()->first(
            fn ($a) => $a->gejala->pluck('id')->map(fn ($i) => (int) $i)->sort()->values()->all() == $ids
        );
        if ($kembar) {
            return back()->withInput()->withErrors(['gejala' => "Aturan dengan syarat yang sama sudah ada ({$kembar->kode})."]);
        }

        $a = DB::transaction(function () use ($data, $ids) {
            $a = Aturan::create([
                'kode'        => $this->kodeBerikut(Aturan::class, 'R'),
                'gangguan_id' => $data['gangguan_id'],
                'operator'    => $data['operator'],
            ]);
            $a->gejala()->sync($ids);

            return $a;
        });

        return back()->with('sukses', "Aturan {$a->kode} berhasil ditambahkan.");
    }

    public function destroyGejala(Gejala $gejala)
    {
        if ($gejala->aturan()->exists()) {
            return back()->withErrors(['hapus' => "Gejala {$gejala->kode} masih dipakai oleh aturan. Hapus aturannya terlebih dahulu."]);
        }
        $gejala->delete();

        return back()->with('sukses', "Gejala {$gejala->kode} dihapus.");
    }

    public function destroyGangguan(Gangguan $gangguan)
    {
        $jumlah = $gangguan->aturan()->count();
        $gangguan->delete(); // aturan terkait ikut terhapus (cascade)

        return back()->with('sukses', "Gangguan {$gangguan->kode} dihapus" . ($jumlah ? " beserta {$jumlah} aturannya." : '.'));
    }

    public function destroyAturan(Aturan $aturan)
    {
        $aturan->delete();

        return back()->with('sukses', "Aturan {$aturan->kode} dihapus.");
    }

    /** Kode otomatis: G29, P16, R18, ... */
    private function kodeBerikut(string $model, string $awalan): string
    {
        $maks = $model::pluck('kode')->map(fn ($k) => (int) substr($k, 1))->max() ?? 0;

        return $awalan . str_pad((string) ($maks + 1), 2, '0', STR_PAD_LEFT);
    }
}
