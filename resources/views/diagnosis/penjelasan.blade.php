@extends('layouts.app')

@section('title', 'Penjelasan')

@php
    $panah = '<span class="panah"><svg viewBox="0 0 44 18"><path d="M2 9h38M32 2l8 7-8 7"/></svg></span>';
    $k = $inferensi['kesimpulan'];
    $rantai = $k['rantai'];
    $jejak = collect($inferensi['jejak']);
    $ditolak = $jejak->where('hasil', 'gugur')->values();
    $dilewati = $jejak->where('hasil', 'belum_pasti')->values();
    $nTolak = $ditolak->count();
@endphp

@section('content')
<div class="halaman tengah lebar">
    @include('diagnosis._stepper', ['step' => 4])

    <h1 class="judul-tengah">Mengapa Hasilnya {{ $judul }}?</h1>

    <div class="alur">
        {{-- 1. Tujuan utama --}}
        <div class="alur-kartu">
            <span class="alur-ikon">
                <svg viewBox="0 0 64 64" class="solid"><circle cx="32" cy="22" r="11"/><path d="M10 54c0-12 9-19 22-19s22 7 22 19z"/></svg>
            </span>
            <p>Keluhan (tujuan utama):</p>
            <p class="hijau">{{ $keluhan->nama }}</p>
        </div>

        {{-- 2. Dugaan yang ditolak --}}
        @if ($nTolak > 0)
            {!! $panah !!}
            <div class="alur-kartu">
                <span class="alur-ikon">
                    <svg viewBox="0 0 64 64"><path d="M16 8h24l10 10v38H16z"/><path d="M40 8v10h10M24 28h18M24 36h18M24 44h10"/></svg>
                    <span class="tanda silang"><svg viewBox="0 0 24 24"><path d="M7 7l10 10M17 7L7 17"/></svg></span>
                </span>
                <p>{{ $nTolak }} dugaan penyebab diperiksa:</p>
                <p class="oranye">ditolak</p>
            </div>
        @endif

        {{-- 3. Dugaan terbukti --}}
        {!! $panah !!}
        <div class="alur-kartu">
            <span class="alur-ikon">
                <svg viewBox="0 0 64 64" class="solid"><rect x="22" y="8" width="20" height="12" rx="2"/><rect x="6" y="40" width="20" height="12" rx="2"/><rect x="38" y="40" width="20" height="12" rx="2"/><path d="M32 20v10M16 40v-10h32v10" fill="none" stroke="currentColor" stroke-width="4"/></svg>
                <span class="tanda centang"><svg viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span>
            </span>
            <p class="hijau tebal">Dugaan terbukti lewat {{ count($rantai) }} langkah:</p>
            <p class="biru-abu">{{ $k['gangguan']->nama }}</p>
        </div>

        {{-- 4. Kesimpulan --}}
        {!! $panah !!}
        <div class="alur-kartu">
            <span class="alur-ikon">
                <svg viewBox="0 0 64 64" class="solid"><path d="M18 8h28v14c0 9-6 16-14 16s-14-7-14-16z"/><path d="M18 12H8c0 9 4 15 11 17M46 12h10c0 9-4 15-11 17" fill="none" stroke="currentColor" stroke-width="4"/><rect x="28" y="38" width="8" height="10"/><rect x="20" y="48" width="24" height="8" rx="2"/><path d="M32 15l2.4 4.9 5.4.8-3.9 3.8.9 5.4-4.8-2.5-4.8 2.5.9-5.4-3.9-3.8 5.4-.8z" fill="#fff"/></svg>
            </span>
            <p>Kesimpulan:</p>
            <p class="hijau">{{ $k['gangguan']->nama }}</p>
        </div>
    </div>

    {{-- Rantai penalaran: tiap langkah memakai kesimpulan langkah sebelumnya sebagai syarat --}}
    @foreach ($rantai as $i => $langkah)
        <div class="ringkas">
            <span class="alur-ikon kecil">
                <svg viewBox="0 0 64 64"><path d="M16 8h24l10 10v38H16z"/><path d="M40 8v10h10M24 28h18M24 36h18M24 44h10"/></svg>
            </span>
            <div>
                <p class="hijau tebal">Langkah {{ $i + 1 }}{{ $loop->last ? ' (kesimpulan akhir)' : '' }}:</p>
                <p>Jika {{ collect($langkah['syarat'])->map(fn ($t) => lcfirst($t))->implode($langkah['operator'] === 'ATAU' ? ' atau ' : ' dan ') }}, maka <span class="hijau">{{ lcfirst($langkah['gangguan']->nama) }}</span>.</p>
            </div>
        </div>
    @endforeach

    {{-- Dugaan yang ditolak beserta alasannya --}}
    @foreach ($ditolak as $t)
        <div class="ringkas">
            <span class="alur-ikon kecil">
                <svg viewBox="0 0 64 64"><path d="M16 8h24l10 10v38H16z"/><path d="M40 8v10h10M24 28h18M24 36h18M24 44h10"/></svg>
            </span>
            <div>
                <p class="oranye tebal">Ditolak: {{ $t['gangguan']->nama }}</p>
                <p>{{ count($t['alasan']) > 0 ? 'Syarat tidak terpenuhi: ' . collect($t['alasan'])->map(fn ($x) => lcfirst($x))->implode('; ') : 'Syaratnya tidak terpenuhi' }}</p>
            </div>
        </div>
    @endforeach

    {{-- Dugaan yang dilewati karena "tidak tahu" --}}
    @foreach ($dilewati as $t)
        <div class="ringkas">
            <span class="alur-ikon kecil">
                <svg viewBox="0 0 64 64"><path d="M16 8h24l10 10v38H16z"/><path d="M40 8v10h10M24 28h18M24 36h18M24 44h10"/></svg>
            </span>
            <div>
                <p class="oranye tebal">Belum bisa dipastikan: {{ $t['gangguan']->nama }}</p>
                <p>Dijawab tidak tahu, sehingga dugaan ini dilewati.</p>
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
