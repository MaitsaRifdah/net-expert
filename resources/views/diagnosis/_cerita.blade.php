{{-- Kotak cerita bebas untuk pengguna awam. Letakkan di luar <form id="form-diagnosis">. --}}
<div class="cerita-box">
    <h2>Ceritakan masalah Anda</h2>
    <p class="sub">Tidak paham istilah jaringan? Tulis saja dengan kata-kata sendiri, nanti sistem yang mencarikan gejalanya.</p>

    @if (session('info_cerita'))
        <div class="info-ok">{{ session('info_cerita') }}</div>
    @endif
    @error('cerita')
        <div class="alert">{{ $message }}</div>
    @enderror

    <form method="POST" action="{{ route('diagnosis.cerita') }}">
        @csrf
        <textarea name="cerita" rows="3" maxlength="1000"
                  placeholder="Contoh: Semua lampu di modem mati dan wifi tidak bisa dipakai">{{ old('cerita') }}</textarea>
        <button type="submit" class="btn primary">Kenali Gejala</button>
    </form>
    <p class="atau">atau centang gejala secara manual di bawah</p>
</div>
