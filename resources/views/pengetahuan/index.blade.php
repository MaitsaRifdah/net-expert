@extends('layouts.app')

@section('title', 'Basis Pengetahuan')

@section('content')
<div class="halaman sempit">
    <h1 class="judul-kiri">Kelola Basis Pengetahuan</h1>
    <p class="sub">Tambah gejala, gangguan, dan aturan baru. Kode dibuat otomatis. Perubahan langsung dipakai oleh mesin diagnosis.</p>

    @if (session('sukses'))
        <div class="info-ok">{{ session('sukses') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert">{{ $errors->first() }}</div>
    @endif

    {{-- ===== 1. GEJALA ===== --}}
    <section class="pk-blok">
        <h2>1. Gejala ({{ $gejala->count() }})</h2>
        <form method="POST" action="{{ route('pengetahuan.gejala.store') }}" class="pk-form">
            @csrf
            <label>Nama gejala
                <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Lampu LAN berkedip terus-menerus" required>
            </label>
            <label>Kategori
                <select name="kategori_id" required>
                    @foreach ($kategori as $k)
                        <option value="{{ $k->id }}">{{ $k->urutan }}. {{ $k->nama }}</option>
                    @endforeach
                </select>
            </label>
            <label>Pertanyaan untuk pengguna (bahasa awam)
                <input type="text" name="pertanyaan" value="{{ old('pertanyaan') }}" placeholder="Apakah lampu LAN pada router berkedip terus-menerus?">
            </label>
            <label>Cara memeriksa (opsional)
                <input type="text" name="cara_cek" value="{{ old('cara_cek') }}" placeholder="Lihat lampu LAN pada bagian belakang router.">
            </label>
            <button type="submit" class="btn primary">Tambah Gejala</button>
        </form>

        <div class="pk-tabel">
            <table>
                <thead><tr><th>Kode</th><th>Gejala</th><th>Kategori</th><th></th></tr></thead>
                <tbody>
                @foreach ($gejala as $g)
                    <tr>
                        <td><b>{{ $g->kode }}</b></td>
                        <td>{{ $g->nama }}@if ($g->pertanyaan)<br><small>{{ $g->pertanyaan }}</small>@endif</td>
                        <td>{{ $g->kategori->nama ?? '-' }}</td>
                        <td>
                            <form method="POST" action="{{ route('pengetahuan.gejala.destroy', $g) }}" onsubmit="return confirm('Hapus gejala {{ $g->kode }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="pk-hapus">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- ===== 2. GANGGUAN ===== --}}
    <section class="pk-blok">
        <h2>2. Gangguan / Penyebab ({{ $gangguan->count() }})</h2>
        <form method="POST" action="{{ route('pengetahuan.gangguan.store') }}" class="pk-form">
            @csrf
            <label>Nama gangguan
                <input type="text" name="nama" value="{{ old('nama') }}" required>
            </label>
            <label>Solusi
                <textarea name="solusi" rows="2" required>{{ old('solusi') }}</textarea>
            </label>
            <label>Prioritas penanganan (1-99, makin kecil = penyebab makin mendasar, diperiksa lebih dulu)
                <input type="number" name="prioritas" min="1" max="99" value="{{ old('prioritas', 50) }}">
            </label>
            <button type="submit" class="btn primary">Tambah Gangguan</button>
        </form>

        <div class="pk-tabel">
            <table>
                <thead><tr><th>Kode</th><th>Gangguan</th><th>Solusi</th><th>Prior.</th><th>Aturan</th><th></th></tr></thead>
                <tbody>
                @foreach ($gangguan as $p)
                    <tr>
                        <td><b>{{ $p->kode }}</b></td>
                        <td>{{ $p->nama }}</td>
                        <td>{{ $p->solusi }}</td>
                        <td>{{ $p->prioritas }}</td>
                        <td>{{ $p->aturan_count }}</td>
                        <td>
                            <form method="POST" action="{{ route('pengetahuan.gangguan.destroy', $p) }}" onsubmit="return confirm('Hapus gangguan {{ $p->kode }} beserta {{ $p->aturan_count }} aturannya?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="pk-hapus">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- ===== 3. ATURAN ===== --}}
    <section class="pk-blok">
        <h2>3. Aturan JIKA - MAKA ({{ $aturan->count() }})</h2>
        <form method="POST" action="{{ route('pengetahuan.aturan.store') }}" class="pk-form">
            @csrf
            <label>MAKA (penyebab / gangguan)
                <select name="gangguan_id" required>
                    <option value="">-- pilih gangguan --</option>
                    @foreach ($gangguan as $p)
                        <option value="{{ $p->id }}" @selected(old('gangguan_id') == $p->id)>{{ $p->kode }} - {{ $p->nama }}</option>
                    @endforeach
                </select>
            </label>
            <label>Operator syarat
                <select name="operator" required>
                    <option value="AND" @selected(old('operator') === 'AND')>AND (semua gejala harus dialami)</option>
                    <option value="ATAU" @selected(old('operator') === 'ATAU')>ATAU (satu gejala sudah cukup)</option>
                </select>
            </label>
            <fieldset class="pk-cek">
                <legend>JIKA (centang gejala yang menjadi syarat)</legend>
                @foreach ($kategori as $k)
                    <p class="pk-kat">{{ $k->urutan }}. {{ $k->nama }}</p>
                    @foreach ($k->gejala as $g)
                        <label class="pk-item">
                            <input type="checkbox" name="gejala[]" value="{{ $g->id }}" @checked(in_array($g->id, old('gejala', [])))>
                            <b>{{ $g->kode }}</b> {{ $g->nama }}
                        </label>
                    @endforeach
                @endforeach
            </fieldset>
            <button type="submit" class="btn primary">Tambah Aturan</button>
        </form>

        <div class="pk-tabel">
            <table>
                <thead><tr><th>Kode</th><th>JIKA (syarat)</th><th>MAKA</th><th></th></tr></thead>
                <tbody>
                @foreach ($aturan as $a)
                    <tr>
                        <td><b>{{ $a->kode }}</b></td>
                        <td>{{ $a->gejala->pluck('kode')->sort()->implode($a->operator === 'ATAU' ? ' ATAU ' : ' AND ') }}</td>
                        <td>{{ $a->gangguan->kode }} - {{ $a->gangguan->nama }}</td>
                        <td>
                            <form method="POST" action="{{ route('pengetahuan.aturan.destroy', $a) }}" onsubmit="return confirm('Hapus aturan {{ $a->kode }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="pk-hapus">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
