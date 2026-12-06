@extends('layouts.app')

@section('title', 'Pilih Keluhan')

@section('content')
<style>
    .keluhan-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 14px; margin-top: 18px; }
    .keluhan-grid form { margin: 0; }
    .keluhan-kartu { width: 100%; height: 100%; text-align: left; cursor: pointer; font: inherit; color: inherit;
        background: #fff; border: 2px solid #d9e2ec; border-radius: 14px; padding: 16px 18px; display: block; }
    .keluhan-kartu:hover, .keluhan-kartu:focus { border-color: #1f7a4d; outline: none; }
    .keluhan-kartu b { display: block; font-size: 1.02rem; margin-bottom: 4px; }
    .keluhan-kartu span { font-size: .9rem; color: #52606d; }
</style>
<div class="halaman tengah">
    @include('diagnosis._stepper', ['step' => 1])

    <h1 class="judul-tengah">Apa keluhan Anda?</h1>
    <p class="sub" style="text-align:center">Pilih yang paling mirip dengan masalah di perangkat Anda. Sistem akan menelusuri penyebabnya lewat beberapa pertanyaan.</p>

    @error('keluhan_id')
        <div class="alert">{{ $message }}</div>
    @enderror

    <div class="keluhan-grid">
        @foreach ($keluhan as $k)
            <form method="POST" action="{{ route('diagnosis.mulai') }}">
                @csrf
                <input type="hidden" name="keluhan_id" value="{{ $k->id }}">
                <button type="submit" class="keluhan-kartu">
                    <b>{{ $k->nama }}</b>
                    <span>{{ $k->deskripsi }}</span>
                </button>
            </form>
        @endforeach
    </div>

    <div style="margin-top:28px">
        @include('diagnosis._cerita')
    </div>
</div>
@endsection
