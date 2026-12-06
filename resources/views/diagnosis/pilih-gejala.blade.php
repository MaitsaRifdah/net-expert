@extends('layouts.app')

@section('title', 'Pilih Gejala')

@section('content')
<div class="halaman">
    @include('diagnosis._stepper', ['step' => 1])

    @include('diagnosis._cerita')

    <form id="form-diagnosis" method="POST" action="{{ route('diagnosis.proses') }}">
        @csrf
        <div class="layout">
            <div class="utama">
                <div class="judul-row">
                    <div>
                        <h1>Pilih Gejala yang Anda Alami</h1>
                        <p class="sub">Centang gejala yang tampak pada komputer/laptop Anda. Sistem akan menelusuri penyebabnya secara backward chaining dan menanyakan gejala lain bila perlu.</p>
                    </div>
                    <div class="cari">
                        <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
                        <input type="search" id="cari" placeholder="Cari gejala..." autocomplete="off">
                    </div>
                </div>

                @if ($errors->has('gejala'))
                    <div class="alert">{{ $errors->first('gejala') }}</div>
                @endif

                @foreach ([1 => $bagian1, 2 => $bagian2] as $no => $daftar)
                    <section class="bagian bagian-{{ $no }} {{ $no === 1 ? 'aktif' : '' }}" data-bagian="{{ $no }}">
                        @foreach ($daftar as $k)
                            <div class="kartu">
                                <div class="kartu-judul">
                                    <span class="ikon">@include('diagnosis._ikon', ['urutan' => $k->urutan])</span>
                                    <h2>{{ $k->urutan }}. {{ $k->nama }}</h2>
                                </div>
                                <div class="item-grid">
                                    @foreach ($k->gejala as $g)
                                        <label class="item" data-teks="{{ strtolower($g->kode . ' ' . $g->nama . ' ' . $g->keterangan) }}">
                                            <input type="checkbox" class="cb" name="gejala[]" value="{{ $g->kode }}" @checked(in_array($g->kode, $terpilih))>
                                            <span class="kode">{{ $g->kode }}</span>
                                            <span class="teks">{{ $g->nama }}@if ($g->keterangan)<br><small>{{ $g->keterangan }}</small>@endif</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </section>
                @endforeach

                <p class="tidak-ada" id="tidak-ada">Tidak ada gejala yang cocok dengan pencarian.</p>

                <div class="pager" id="pager">
                    <button type="button" class="btn primary" id="btn-prev">Sebelumnya</button>
                    <span id="pager-teks">Bagian 1 dari 2</span>
                    <button type="button" class="btn primary" id="btn-next">Berikutnya</button>
                </div>
            </div>

            <aside class="samping">
                <div class="panel">
                    <h3>Gejala yang Dialami</h3>
                    <div class="hitung"><b id="jumlah">0</b> dari {{ $total }} dipilih</div>
                    <div class="chips" id="chips"></div>

                    <button type="submit" class="btn primary block" id="btn-diagnosis" disabled>Mulai Diagnosis</button>
                    <button type="submit" name="mulai" value="tanya" class="btn abu block" id="btn-tanya">Tidak yakin? Tanyai saya</button>
                    <button type="button" class="btn abu block" id="btn-reset">Reset Pilihan</button>

                    <div class="catatan">
                        <h4>Catatan</h4>
                        <p>Sistem hanya memberi diagnosis dan saran penanganan, tidak melakukan perbaikan otomatis.</p>
                    </div>
                </div>
            </aside>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var form = document.getElementById('form-diagnosis');
    var cbs = [].slice.call(document.querySelectorAll('.cb'));
    var items = [].slice.call(document.querySelectorAll('.item'));
    var kartu = [].slice.call(document.querySelectorAll('.kartu'));
    var bagian = [].slice.call(document.querySelectorAll('.bagian'));
    var chips = document.getElementById('chips');
    var jumlah = document.getElementById('jumlah');
    var btnDiag = document.getElementById('btn-diagnosis');
    var btnReset = document.getElementById('btn-reset');
    var btnPrev = document.getElementById('btn-prev');
    var btnNext = document.getElementById('btn-next');
    var pagerTeks = document.getElementById('pager-teks');
    var pager = document.getElementById('pager');
    var cari = document.getElementById('cari');
    var tidakAda = document.getElementById('tidak-ada');
    var total = bagian.length;
    var sekarang = 1;

    function render() {
        chips.innerHTML = '';
        var n = 0;
        cbs.forEach(function (cb) {
            cb.closest('.item').classList.toggle('on', cb.checked);
            if (cb.checked) {
                n++;
                var s = document.createElement('span');
                s.className = 'chip';
                s.textContent = cb.value;
                chips.appendChild(s);
            }
        });
        jumlah.textContent = n;
        btnDiag.disabled = (n === 0);
    }

    function tampil(no, gulir) {
        sekarang = no;
        bagian.forEach(function (el) {
            el.classList.toggle('aktif', Number(el.dataset.bagian) === no);
        });
        btnPrev.style.visibility = (no === 1) ? 'hidden' : 'visible';
        btnNext.style.visibility = (no === total) ? 'hidden' : 'visible';
        pagerTeks.textContent = 'Bagian ' + no + ' dari ' + total;
        if (gulir) { window.scrollTo({ top: 0, behavior: 'smooth' }); }
    }

    cbs.forEach(function (cb) { cb.addEventListener('change', render); });

    btnReset.addEventListener('click', function () {
        cbs.forEach(function (cb) { cb.checked = false; });
        render();
    });
    btnPrev.addEventListener('click', function () { tampil(Math.max(1, sekarang - 1), true); });
    btnNext.addEventListener('click', function () { tampil(Math.min(total, sekarang + 1), true); });

    // Pencarian: saat mengetik, semua bagian ditampilkan agar gejala di bagian lain ikut tercari.
    cari.addEventListener('input', function () {
        var q = this.value.trim().toLowerCase();
        form.classList.toggle('mencari', q !== '');
        pager.style.display = q ? 'none' : '';
        items.forEach(function (it) {
            it.style.display = (!q || it.dataset.teks.indexOf(q) > -1) ? '' : 'none';
        });
        var ada = false;
        kartu.forEach(function (k) {
            var punya = [].some.call(k.querySelectorAll('.item'), function (i) { return i.style.display !== 'none'; });
            k.style.display = punya ? '' : 'none';
            if (punya) { ada = true; }
        });
        tidakAda.style.display = (q && !ada) ? 'block' : 'none';
    });

    form.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && e.target === cari) { e.preventDefault(); }
    });

    render();
    tampil(1, false);
})();
</script>
@endpush