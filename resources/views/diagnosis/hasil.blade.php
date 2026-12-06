@extends('layouts.app')

@section('title', 'Hasil Diagnosis')

@section('content')
@php $k = $inferensi['kesimpulan']; @endphp
@if ($k)
    <div class="halaman tengah">
        @include('diagnosis._stepper', ['step' => 3])

        <h1 class="judul-tengah">Hasil Diagnosis</h1>

        {{-- Backward chaining: SATU kesimpulan akhir (dugaan penyebab yang terbukti) --}}
        <div class="hasil-card">
            <span class="lencana-hijau">Kesimpulan Akhir</span>
            <h2>{{ $k['gangguan']->kode }} - {{ $k['gangguan']->nama }}</h2>
            <p class="solusi-besar">{{ $k['gangguan']->solusi }}</p>

            <p class="catatan-hasil">Sistem hanya memberi diagnosis dan saran, tidak melakukan perbaikan otomatis.</p>
            <div class="aksi-tengah">
                <a href="{{ route('diagnosis.penjelasan') }}" class="btn primary">Lihat Penjelasan</a>
                <form method="POST" action="{{ route('diagnosis.ulang') }}" class="inline">
                    @csrf
                    <button type="submit" class="btn putih">Diagnosis Ulang</button>
                </form>
            </div>
        </div>
    </div>
@else
    <div class="kosong">
        <svg class="kosong-ikon" viewBox="0 0 100 100" aria-hidden="true">
            <circle cx="50" cy="50" r="42" stroke-width="8"/>
            <path d="M50 28v28" stroke-width="9"/>
            <path d="M50 71v.5" stroke-width="10"/>
        </svg>
        <h1>Diagnosis Tidak Ditemukan</h1>
        <p>Jawaban Anda tidak membuktikan satu pun penyebab dalam basis pengetahuan.</p>
        @if (count($inferensi['belum_pasti']) > 0)
            <p>Kemungkinan yang belum bisa dipastikan karena dijawab "tidak tahu": {{ collect($inferensi['belum_pasti'])->pluck('nama')->implode('; ') }}.</p>
        @endif
        <a href="{{ route('diagnosis.pilih') }}" class="btn primary">Diagnosis Ulang</a>
    </div>
@endif
@endsection