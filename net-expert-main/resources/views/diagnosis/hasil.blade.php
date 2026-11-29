@extends('layouts.app')

@section('title', 'Hasil Diagnosis')

@section('content')
@if (count($inferensi['hasil']) > 0)
    <div class="halaman tengah">
        @include('diagnosis._stepper', ['step' => 2])

        <h1 class="judul-tengah">Hasil Diagnosis</h1>

        @foreach ($inferensi['hasil'] as $kode => $h)
            <div class="hasil-card">
                <span class="lencana-hijau">Gangguan Terdeteksi</span>
                <h2>{{ $kode }} - {{ $h['gangguan']->nama }}</h2>
                <p class="solusi-besar">{{ $h['gangguan']->solusi }}</p>

                @if ($loop->last)
                    <p class="catatan-hasil">Sistem hanya memberi diagnosis dan saran, tidak melakukan perbaikan otomatis.</p>
                    <div class="aksi-tengah">
                        <a href="{{ route('diagnosis.penjelasan') }}" class="btn primary">Lihat Penjelasan</a>
                        <form method="POST" action="{{ route('diagnosis.ulang') }}" class="inline">
                            @csrf
                            <button type="submit" class="btn putih">Diagnosis Ulang</button>
                        </form>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
@else
    <div class="kosong">
        <svg class="kosong-ikon" viewBox="0 0 100 100" aria-hidden="true">
            <circle cx="50" cy="50" r="42" stroke-width="8"/>
            <path d="M50 28v28" stroke-width="9"/>
            <path d="M50 71v.5" stroke-width="10"/>
        </svg>
        <h1>Diagnosis Tidak Ditemukan</h1>
        <p>Kombinasi gejala yang dipilih tidak cocok dengan aturan mana pun dalam basis pengetahuan.</p>
        <a href="{{ route('diagnosis.pilih') }}" class="btn primary">Pilih Gejala Lagi</a>
    </div>
@endif
@endsection
