@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<section class="hero">
    <div class="hero-teks">
        <h1>Sistem Pakar Troubleshooting Koneksi Internet</h1>
        <p>Diagnosis gangguan Wi-Fi, IP, DNS, dan Router dengan metode Backward Chaining</p>
        <div class="hero-aksi">
            <a href="{{ route('diagnosis.pilih') }}" class="btn primary">Mulai Diagnosis</a>
            <a href="{{ route('gangguan.index') }}" class="btn outline">Daftar Gangguan</a>
        </div>

        <div class="stat-row">
            <div class="stat">
                <span class="stat-ikon"><svg viewBox="0 0 24 24"><path d="M5 12.55a11 11 0 0 1 14 0M1.42 9a16 16 0 0 1 21.16 0M8.53 16.11a6 6 0 0 1 6.95 0M12 20h.01"/></svg></span>
                <b>{{ $jumlahGejala }}</b><span>Gejala</span>
            </div>
            <div class="stat">
                <span class="stat-ikon"><svg viewBox="0 0 24 24"><rect x="2" y="14" width="20" height="7" rx="2"/><path d="M6 17.5h.01M10 17.5h.01M7 14L5 7M17 14l2-7"/></svg></span>
                <b>{{ $jumlahGangguan }}</b><span>Gangguan</span>
            </div>
            <div class="stat">
                <span class="stat-ikon"><svg viewBox="0 0 24 24"><rect x="9" y="2" width="6" height="6" rx="1"/><rect x="2" y="16" width="6" height="6" rx="1"/><rect x="16" y="16" width="6" height="6" rx="1"/><path d="M12 8v4M5 16v-4h14v4"/></svg></span>
                <b>{{ $jumlahAturan }}</b><span>Aturan</span>
            </div>
        </div>
    </div>

    <div class="hero-gambar" aria-hidden="true">
        <svg viewBox="0 0 520 380" xmlns="http://www.w3.org/2000/svg">
            <g fill="none" stroke="#3b82f6" stroke-width="16" stroke-linecap="round">
                <path d="M176 79A110 110 0 0 1 344 79" opacity=".55"/>
                <path d="M202 102A75 75 0 0 1 318 102" opacity=".8"/>
                <path d="M229 124A40 40 0 0 1 291 124"/>
            </g>
            <circle cx="260" cy="152" r="13" fill="#2f6bff"/>
            <g fill="#f4f7fc" stroke="#d3ddef" stroke-width="2">
                <rect x="92" y="175" width="18" height="110" rx="9"/>
                <rect x="132" y="190" width="18" height="95" rx="9"/>
                <rect x="370" y="190" width="18" height="95" rx="9"/>
                <rect x="410" y="175" width="18" height="110" rx="9"/>
            </g>
            <rect x="50" y="270" width="420" height="40" rx="14" fill="#ffffff" stroke="#d3ddef" stroke-width="2"/>
            <path d="M50 296h420v14a14 14 0 0 1-14 14H64a14 14 0 0 1-14-14z" fill="#e9eff9" stroke="#d3ddef" stroke-width="2"/>
            <g fill="#58c26b">
                <circle cx="190" cy="292" r="4"/><circle cx="230" cy="292" r="4"/>
                <circle cx="270" cy="292" r="4"/><circle cx="310" cy="292" r="4"/>
            </g>
            <g fill="#a9b6cc" font-size="10" font-family="Arial, sans-serif" text-anchor="middle">
                <text x="190" y="308">Power</text><text x="230" y="308">Internet</text>
                <text x="270" y="308">Wi-Fi</text><text x="310" y="308">LAN</text>
            </g>
        </svg>
    </div>
</section>
@endsection
