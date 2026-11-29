<?php

namespace App\Http\Controllers;

class PakarController extends Controller
{
    public function index()
    {
        return view('pakar.index', [
            'pakar' => [
                'nama'     => 'Joshua Prasetyo Sadewo Paundu',
                'peran'    => 'Pakar Domain Jaringan',
                'ringkas'  => 'Mahasiswa Ilmu Komputer Telkom University dengan pengalaman langsung sebagai Network Engineer magang di Direktorat Sistem Informasi dan Transformasi Digital Universitas Hasanuddin. Berpengalaman mengelola kabel terstruktur (UTP/fiber), perangkat Ubiquiti UniFi, serta server Proxmox VE dan Ubuntu.',
                'email'    => 'joshuapsp.dev@gmail.com',
                'foto'     => 'img/pakar.jpg',
                'pendidikan' => [
                    ['Telkom University, Bandung', 'S1 Ilmu Komputer, IPK 3,69/4,00', 'Lulus 2029 (target)'],
                    ['SMK Telkom Makassar', 'Nilai akhir 94,54/100', '2022 – 2025'],
                ],
            ],
            'keahlian' => [
                'Administrasi jaringan' => ['Cisco Packet Tracer', 'MikroTik', 'Ubiquiti UniFi', 'Kabel UTP dan fiber optik'],
                'Administrasi sistem'   => ['Proxmox VE', 'VMware', 'Ubuntu Server', 'Debian'],
                'Keamanan'              => ['Kali Linux', 'OSINT', 'Digital forensics', 'Web exploitation'],
                'IoT dan pemrograman'   => ['ESP8266 / ESP32', 'Protokol MQTT', 'Go', 'Python', 'JavaScript', 'C++'],
            ],
            'sertifikasi' => [
                ['Junior Network Administrator', 'BNSP', '2023 – 2026'],
                ['Bahasa Jepang N5', 'NAT-Test', '2024'],
            ],
            'pengalaman' => [
                [
                    'judul' => 'Magang Network Engineer',
                    'tempat' => 'Direktorat Sistem Informasi dan Transformasi Digital, Universitas Hasanuddin, Makassar',
                    'waktu' => 'November 2024 – Februari 2025',
                    'poin' => [
                        'Terlibat dalam peremajaan jaringan Fakultas Pertanian: peningkatan kabel terstruktur (UTP/fiber) dan konfigurasi ulang jaringan. Proyek ini kemudian dijadikan acuan untuk fakultas lain.',
                        'Membantu pemasangan, konfigurasi, dan perawatan perangkat Ubiquiti UniFi (switch, router, access point) untuk meningkatkan kecepatan, stabilitas, dan cakupan jaringan.',
                        'Mendukung administrasi server dengan Proxmox VE dan Ubuntu Server, termasuk pembuatan mesin virtual dan pengujian layanan.',
                        'Menjaga konektivitas dan live streaming pada acara akademik berskala besar.',
                    ],
                ],
                [
                    'judul' => 'Kelompok Studi NodeMCU',
                    'tempat' => 'Laboratorium Internet of Things, Telkom University',
                    'waktu' => 'Oktober 2025 – Juni 2026',
                    'poin' => [
                        'Mempelajari arsitektur dan pemrograman mikrokontroler ESP8266 dan ESP32, serta integrasi sensor dan aktuator.',
                    ],
                ],
                [
                    'judul' => 'Kelompok Studi Hardware dan Embedded System',
                    'tempat' => 'Laboratorium Hardware and Embedded System, Telkom University',
                    'waktu' => 'Oktober 2025 – Maret 2026',
                    'poin' => [
                        'Menerapkan protokol MQTT untuk komunikasi antar mesin dan merancang serta men-troubleshoot perangkat embedded.',
                    ],
                ],
                [
                    'judul' => 'Asisten Laboratorium',
                    'tempat' => 'Laboratorium Forensik dan Keamanan, Telkom University',
                    'waktu' => 'Agustus 2026 – sekarang',
                    'poin' => [
                        'Menyusun modul pelatihan OSINT dan membimbing praktikum keamanan siber bagi anggota kelompok studi baru.',
                    ],
                ],
            ],
        ]);
    }
}
