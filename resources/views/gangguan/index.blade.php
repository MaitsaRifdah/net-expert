@extends('layouts.app')

@section('title', 'Daftar Gangguan')

@section('content')
<div class="halaman sempit">
    <h1 class="judul-kiri">Daftar Gangguan Jaringan</h1>

    <div class="cari cari-lebar">
        <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
        <input type="search" id="cari-gangguan" placeholder="Cari gangguan..." autocomplete="off">
    </div>

    <div class="tabel-gangguan">
        <table>
            <thead>
                <tr>
                    <th class="k-kode">Kode</th>
                    <th class="k-nama">Gangguan</th>
                    <th>Solusi Singkat</th>
                </tr>
            </thead>
            <tbody id="isi-tabel">
                @foreach ($gangguan as $g)
                    <tr data-teks="{{ strtolower($g->kode . ' ' . $g->nama . ' ' . $g->solusi) }}">
                        <td class="k-kode"><b>{{ $g->kode }}</b></td>
                        <td class="k-nama">{{ $g->nama }}</td>
                        <td>{{ $g->solusi }}</td>
                    </tr>
                @endforeach
                <tr id="baris-kosong" style="display:none"><td colspan="3" class="kosong-baris">Tidak ada gangguan yang cocok dengan pencarian.</td></tr>
            </tbody>
        </table>
    </div>

    <div class="paginasi" id="paginasi">
        <button type="button" class="pg-btn" id="pg-prev">Sebelumnya</button>
        <span id="pg-angka" class="pg-angka"></span>
        <button type="button" class="pg-btn" id="pg-next">Berikutnya</button>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var PER_HALAMAN = 8;
    var baris = [].slice.call(document.querySelectorAll('#isi-tabel tr[data-teks]'));
    var kosong = document.getElementById('baris-kosong');
    var angka = document.getElementById('pg-angka');
    var prev = document.getElementById('pg-prev');
    var next = document.getElementById('pg-next');
    var cari = document.getElementById('cari-gangguan');
    var hasil = baris.slice();
    var halaman = 1;

    function jumlahHalaman() { return Math.max(1, Math.ceil(hasil.length / PER_HALAMAN)); }

    function render() {
        var total = jumlahHalaman();
        if (halaman > total) { halaman = total; }
        var mulai = (halaman - 1) * PER_HALAMAN;
        baris.forEach(function (tr) { tr.style.display = 'none'; });
        hasil.slice(mulai, mulai + PER_HALAMAN).forEach(function (tr) { tr.style.display = ''; });
        kosong.style.display = hasil.length === 0 ? '' : 'none';

        angka.innerHTML = '';
        for (var i = 1; i <= total; i++) {
            (function (n) {
                var b = document.createElement('button');
                b.type = 'button';
                b.className = 'pg-no' + (n === halaman ? ' aktif' : '');
                b.textContent = n;
                b.addEventListener('click', function () { halaman = n; render(); });
                angka.appendChild(b);
            })(i);
        }
        prev.disabled = (halaman === 1);
        next.disabled = (halaman === total);
    }

    prev.addEventListener('click', function () { if (halaman > 1) { halaman--; render(); } });
    next.addEventListener('click', function () { if (halaman < jumlahHalaman()) { halaman++; render(); } });

    cari.addEventListener('input', function () {
        var q = this.value.trim().toLowerCase();
        hasil = baris.filter(function (tr) { return !q || tr.dataset.teks.indexOf(q) > -1; });
        halaman = 1;
        render();
    });

    render();
})();
</script>
@endpush
