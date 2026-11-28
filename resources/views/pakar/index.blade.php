@extends('layouts.app')

@section('title', 'Expert')

@section('content')
<div class="halaman sempit">
    <h1 class="judul-kiri">Expert</h1>
    <p class="sub">Sumber pengetahuan di balik gejala, gangguan, dan aturan pada sistem NetExpert.</p>

    <section class="pakar-profil">
        <img class="pakar-foto" src="{{ asset($pakar['foto']) }}" alt="Foto {{ $pakar['nama'] }}" width="320" height="400">

        <div class="pakar-info">
            <span class="lencana-hijau pakar-peran">{{ $pakar['peran'] }}</span>
            <h2>{{ $pakar['nama'] }}</h2>
            <p>{{ $pakar['ringkas'] }}</p>

            <ul class="pakar-pendidikan">
                @foreach ($pakar['pendidikan'] as [$sekolah, $detail, $waktu])
                    <li>
                        <b>{{ $sekolah }}</b>
                        <span>{{ $detail }}</span>
                        <span class="kecil">{{ $waktu }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <div class="pakar-dua">
        <section class="kartu">
            <div class="kartu-judul"><h2>Bidang keahlian</h2></div>
            @foreach ($keahlian as $kelompok => $daftar)
                <h4>{{ $kelompok }}</h4>
                <div class="chips">
                    @foreach ($daftar as $item)
                        <span class="chip">{{ $item }}</span>
                    @endforeach
                </div>
            @endforeach
        </section>

        <section class="kartu">
            <div class="kartu-judul"><h2>Sertifikasi</h2></div>
            <ul class="pakar-sertifikat">
                @foreach ($sertifikasi as [$nama, $lembaga, $waktu])
                    <li>
                        <b>{{ $nama }}</b>
                        <span>{{ $lembaga }}</span>
                        <span class="kecil">{{ $waktu }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>

    <section class="kartu pakar-pengalaman">
        <div class="kartu-judul"><h2>Pengalaman terkait jaringan dan sistem</h2></div>
        @foreach ($pengalaman as $p)
            <article class="pakar-item">
                <header>
                    <h3>{{ $p['judul'] }}</h3>
                    <span class="lencana tidak">{{ $p['waktu'] }}</span>
                </header>
                <p class="pakar-tempat">{{ $p['tempat'] }}</p>
                <ul>
                    @foreach ($p['poin'] as $poin)
                        <li>{{ $poin }}</li>
                    @endforeach
                </ul>
            </article>
        @endforeach
    </section>
</div>
@endsection
