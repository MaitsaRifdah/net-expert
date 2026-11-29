@extends('layouts.app')

@section('title', 'Penjelasan')

@php
    $panah = '<span class="panah"><svg viewBox="0 0 44 18"><path d="M2 9h38M32 2l8 7-8 7"/></svg></span>';
    $awal = $inferensi['memori_awal'];
    $fakta = count($awal) > 1
        ? implode(', ', array_slice($awal, 0, -1)) . ' dan ' . end($awal)
        : $awal[0];
    $nTidak = $tidakCocok->count();
    $k = $inferensi['kesimpulan'];
@endphp

@section('content')
<div class="halaman tengah lebar">
    @include('diagnosis._stepper', ['step' => 3])

    <h1 class="judul-tengah">Mengapa Hasilnya {{ $judul }}?</h1>

    <div class="alur">
        {{-- 1. Fakta dari pengguna --}}
        <div class="alur-kartu">
            <span class="alur-ikon">
                <svg viewBox="0 0 64 64" class="solid"><circle cx="32" cy="22" r="11"/><path d="M10 54c0-12 9-19 22-19s22 7 22 19z"/></svg>
            </span>
            <p>Fakta dari pengguna:</p>
            <p class="hijau">{{ $fakta }}</p>
        </div>

        {{-- 2. Aturan sebelumnya tidak cocok --}}
        @if ($nTidak > 0)
            {!! $panah !!}
            <div class="alur-kartu">
                <span class="alur-ikon">
                    <svg viewBox="0 0 64 64"><path d="M16 8h24l10 10v38H16z"/><path d="M40 8v10h10M24 28h18M24 36h18M24 44h10"/></svg>
                    <span class="tanda silang"><svg viewBox="0 0 24 24"><path d="M7 7l10 10M17 7L7 17"/></svg></span>
                </span>
                <p>
                    @if ($nTidak === 1)
                        Aturan {{ $tidakCocok->first() }} diperiksa:
                    @else
                        Aturan {{ $tidakCocok->first() }} sampai {{ $tidakCocok->last() }} diperiksa:
                    @endif
                </p>
                <p class="oranye">tidak cocok</p>
            </div>
        @endif

        {{-- 3. Aturan terpicu (satu kartu per aturan) --}}
        @foreach ($inferensi['terpicu'] as $t)
            {!! $panah !!}
            <div class="alur-kartu">
                <span class="alur-ikon">
                    <svg viewBox="0 0 64 64" class="solid"><rect x="22" y="8" width="20" height="12" rx="2"/><rect x="6" y="40" width="20" height="12" rx="2"/><rect x="38" y="40" width="20" height="12" rx="2"/><path d="M32 20v10M16 40v-10h32v10" fill="none" stroke="currentColor" stroke-width="4"/></svg>
                    <span class="tanda centang"><svg viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span>
                </span>
                <p class="hijau tebal">{{ $t['aturan']->kode }}:</p>
                <p class="biru-abu">IF {{ implode(' AND ', $t['syarat']) }}</p>
                <p>terpenuhi</p>
            </div>
        @endforeach

        {{-- 4. Resolusi konflik (hanya bila ada beberapa aturan terpicu ke gangguan berbeda) --}}
        @if ($k['alasan'])
            {!! $panah !!}
            <div class="alur-kartu">
                <span class="alur-ikon">
                    <svg viewBox="0 0 64 64"><path d="M32 8v48M12 20h40M12 20l-6 20h24zM52 20l-6 20h24z" transform="translate(-6 0)"/></svg>
                </span>
                <p class="tebal">Resolusi konflik:</p>
                <p class="biru-abu">{{ $k['jumlah_terpicu'] }} aturan terpicu, sistem memilih satu</p>
                <p class="hijau">{{ $k['aturan']->kode }}</p>
            </div>
        @endif

        {{-- 5. Kesimpulan (satu) --}}
        {!! $panah !!}
        <div class="alur-kartu">
            <span class="alur-ikon">
                <svg viewBox="0 0 64 64" class="solid"><path d="M18 8h28v14c0 9-6 16-14 16s-14-7-14-16z"/><path d="M18 12H8c0 9 4 15 11 17M46 12h10c0 9-4 15-11 17" fill="none" stroke="currentColor" stroke-width="4"/><rect x="28" y="38" width="8" height="10"/><rect x="20" y="48" width="24" height="8" rx="2"/><path d="M32 15l2.4 4.9 5.4.8-3.9 3.8.9 5.4-4.8-2.5-4.8 2.5.9-5.4-3.9-3.8 5.4-.8z" fill="#fff"/></svg>
            </span>
            <p>Kesimpulan:</p>
            <p class="hijau">{{ $k['gangguan']->kode }} {{ $k['gangguan']->nama }}</p>
        </div>
    </div>

    @if ($k['alasan'])
        <p class="catatan-konflik">{{ $k['alasan'] }}</p>
    @endif

    {{-- Ringkasan aturan yang terpicu --}}
    @foreach ($inferensi['terpicu'] as $t)
        <div class="ringkas">
            <span class="alur-ikon kecil">
                <svg viewBox="0 0 64 64"><path d="M16 8h24l10 10v38H16z"/><path d="M40 8v10h10M24 28h18M24 36h18M24 44h10"/></svg>
            </span>
            <div>
                <p class="hijau tebal">{{ $t['aturan']->kode }}:</p>
                <p class="rumus">IF {{ implode(' AND ', $t['syarat']) }} THEN <span class="hijau">{{ $t['aturan']->gangguan->kode }}</span></p>
            </div>
        </div>
    @endforeach

    <div class="aksi-tengah">
        <a href="{{ route('diagnosis.hasil') }}" class="btn primary">Kembali ke Hasil</a>
        <form method="POST" action="{{ route('diagnosis.ulang') }}" class="inline">
            @csrf
            <button type="submit" class="btn putih">Diagnosis Ulang</button>
        </form>
    </div>
</div>
@endsection