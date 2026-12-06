@extends('layouts.app')

@section('title', 'Verifikasi Penyebab')

@section('content')
@php
    $h = $inferensi['hipotesis'];
    $g = $inferensi['pertanyaan'];
    $pertanyaan = $g->pertanyaan ?: 'Apakah Anda mengalami kondisi berikut: ' . lcfirst($g->nama) . '?';
@endphp
<div class="halaman tengah">
    @include('diagnosis._stepper', ['step' => 2])

    <h1 class="judul-tengah">Verifikasi Penyebab</h1>

    {{-- Backward chaining: sistem menguji satu dugaan penyebab lalu menanyakan gejalanya --}}
    <div class="hasil-card">
        <p class="sub">Keluhan: {{ $keluhan->nama }}</p>
        <p class="sub">Dugaan penyebab yang sedang diperiksa (pertanyaan {{ $jumlahTanya }}):</p>
        <span class="lencana-hijau">{{ $h->nama }}</span>

        <h2 style="margin-top:22px">{{ $pertanyaan }}</h2>
        @if ($g->cara_cek)
            <p class="solusi-besar"><strong>Cara memeriksa:</strong> {{ $g->cara_cek }}</p>
        @endif

        <div class="aksi-tengah">
            @foreach (['ya' => ['Ya', 'primary'], 'tidak' => ['Tidak', 'putih'], 'tidak_tahu' => ['Tidak tahu', 'putih']] as $nilai => [$label, $kelas])
                <form method="POST" action="{{ route('diagnosis.jawab') }}" class="inline">
                    @csrf
                    <input type="hidden" name="gejala" value="{{ $g->kode }}">
                    <input type="hidden" name="jawaban" value="{{ $nilai }}">
                    <button type="submit" class="btn {{ $kelas }}">{{ $label }}</button>
                </form>
            @endforeach
        </div>

        <p class="catatan-hasil">Jika belum bisa memeriksanya, pilih "Tidak tahu". Sistem akan melanjutkan ke dugaan lain.</p>
        <div class="aksi-tengah">
            @if ($bisaKembali)
                <form method="POST" action="{{ route('diagnosis.kembali') }}" class="inline">
                    @csrf
                    <button type="submit" class="btn putih">Kembali</button>
                </form>
            @endif
            <form method="POST" action="{{ route('diagnosis.ulang') }}" class="inline">
                @csrf
                <button type="submit" class="btn putih">Diagnosis Ulang</button>
            </form>
        </div>
    </div>
</div>
@endsection
