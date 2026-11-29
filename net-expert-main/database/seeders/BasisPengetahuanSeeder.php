<?php

namespace Database\Seeders;

use App\Models\Aturan;
use App\Models\Gangguan;
use App\Models\Gejala;
use App\Models\KategoriGejala;
use Illuminate\Database\Seeder;

/**
 * Basis pengetahuan NetExpert: 6 kategori, 28 gejala, 15 gangguan, 17 aturan.
 * Sumber: Proposal Tabel 3.1 (gangguan), 3.2 (gejala), 3.3 (aturan).
 */
class BasisPengetahuanSeeder extends Seeder
{
    public function run(): void
    {
        // ---------- KATEGORI GEJALA ----------
        $kategori = [
            1 => 'Router/Modem dan Lampu Indikator',
            2 => 'Kabel dan Fiber Optik',
            3 => 'Perangkat Pengguna',
            4 => 'Jaringan Wi-Fi',
            5 => 'IP dan DNS',
            6 => 'Kecepatan dan Layanan ISP',
        ];
        $kategoriId = [];
        foreach ($kategori as $urutan => $nama) {
            $kategoriId[$urutan] = KategoriGejala::updateOrCreate(
                ['urutan' => $urutan],
                ['nama' => $nama]
            )->id;
        }

        // ---------- GEJALA (kode, nama, urutan kategori) ----------
        $gejala = [
            ['G01', 'Lampu indikator LAN/WAN pada router mati', 1],
            ['G02', 'Seluruh lampu router mati', 1],
            ['G03', 'Ikon jaringan menampilkan tanda silang (kabel tidak terhubung)', 2],
            ['G04', 'Muncul pesan "IP address conflict"', 5],
            ['G05', 'Terhubung ke WiFi tetapi website tidak bisa dibuka', 5],
            ['G06', 'Ping ke alamat IP (misalnya 8.8.8.8) berhasil, tetapi ping ke nama domain gagal', 5],
            ['G07', 'Sinyal WiFi lemah atau sering terputus', 4],
            ['G08', 'Koneksi lambat pada jam tertentu', 6],
            ['G09', 'Perangkat mendapat alamat IP 169.254.x.x', 5],
            ['G10', 'Banyak perangkat terhubung bersamaan', 6],
            ['G11', 'Lampu internet/WAN pada modem berkedip merah', 1],
            ['G12', 'Adapter jaringan tidak terdeteksi di perangkat', 3],
            ['G13', 'Ping ke gateway gagal (request timed out)', 5],
            ['G14', 'Hanya satu perangkat yang bermasalah', 3],
            ['G15', 'Perangkat lain pada jaringan yang sama berfungsi normal', 3],
            ['G16', 'Seluruh perangkat tidak dapat mengakses internet', 6],
            ['G17', 'Lampu LOS pada modem/ONT menyala merah', 1],
            ['G18', 'Kabel fiber optik tertekuk, terjepit, atau putus', 2],
            ['G19', 'WiFi terlihat di daftar jaringan tetapi gagal tersambung', 4],
            ['G20', 'Muncul pesan password salah atau "can\'t connect to this network"', 4],
            ['G21', 'Perangkat tidak mendapat IP otomatis (DHCP)', 5],
            ['G22', 'Internet normal setelah IP diatur manual (statis)', 5],
            ['G23', 'Pengaturan IP/gateway manual tidak sesuai dengan jaringan', 5],
            ['G24', 'Halaman admin router tidak bisa dibuka padahal lampu menyala', 1],
            ['G25', 'Hasil speed test jauh di bawah paket berlangganan', 6],
            ['G26', 'Kuota atau FUP paket sudah terlampaui', 6],
            ['G27', 'Lewat kabel LAN normal, tetapi lewat WiFi gagal (pada perangkat yang sama)', 4],
            ['G28', 'Status jaringan "No Internet" atau "Limited"', 5],
        ];
        $gejalaId = [];
        foreach ($gejala as [$kode, $nama, $urutanKategori]) {
            $gejalaId[$kode] = Gejala::updateOrCreate(
                ['kode' => $kode],
                ['nama' => $nama, 'kategori_id' => $kategoriId[$urutanKategori]]
            )->id;
        }

        // ---------- GANGGUAN (kode, nama, solusi) ----------
        $gangguan = [
            ['P01', 'Kabel jaringan putus/rusak', 'Periksa dan ganti kabel LAN, cek konektor RJ-45'],
            ['P02', 'Router/modem mati atau rusak', 'Periksa adaptor dan kabel daya, restart atau ganti perangkat'],
            ['P03', 'Konflik alamat IP', 'Ubah ke IP otomatis (DHCP) atau tetapkan IP unik'],
            ['P04', 'Gangguan DNS', 'Ganti DNS (misalnya 8.8.8.8 / 1.1.1.1), flush DNS'],
            ['P05', 'Sinyal WiFi lemah/interferensi', 'Dekatkan perangkat, pindahkan router, ganti kanal WiFi'],
            ['P06', 'Gangguan DHCP', 'Aktifkan DHCP di router, restart router, perbarui IP'],
            ['P07', 'Bandwidth penuh/trafik tinggi', 'Batasi perangkat atau aplikasi berat, atur QoS'],
            ['P08', 'Gangguan dari ISP', 'Hubungi penyedia layanan internet'],
            ['P09', 'Kabel fiber optik/ONT bermasalah', 'Periksa kabel fiber dari tiang ke rumah (jangan ditekuk), laporkan ke ISP'],
            ['P10', 'Adapter jaringan/driver bermasalah', 'Aktifkan adapter, perbarui atau instal ulang driver, restart perangkat'],
            ['P11', 'Konfigurasi IP statis salah', 'Kembalikan ke IP otomatis (DHCP) atau sesuaikan IP, subnet mask, dan gateway'],
            ['P12', 'Autentikasi WiFi gagal', 'Periksa password dan jenis keamanan, lupakan jaringan lalu sambungkan ulang'],
            ['P13', 'Router/access point hang', 'Restart perangkat, perbarui firmware'],
            ['P14', 'Konfigurasi WiFi/filter di router salah', 'Periksa pengaturan WiFi dan daftar perangkat yang diblokir (misalnya MAC filtering) di router'],
            ['P15', 'Pembatasan kecepatan/kuota oleh ISP', 'Cek kuota dan FUP, lakukan speed test, hubungi ISP atau naikkan paket'],
        ];
        $gangguanId = [];
        foreach ($gangguan as [$kode, $nama, $solusi]) {
            $gangguanId[$kode] = Gangguan::updateOrCreate(
                ['kode' => $kode],
                ['nama' => $nama, 'solusi' => $solusi]
            )->id;
        }

        // ---------- ATURAN (kode, [gejala syarat], gangguan) ----------
        $aturan = [
            ['R1',  ['G02'],                'P02'],
            ['R2',  ['G03', 'G01'],         'P01'],
            ['R3',  ['G04'],                'P03'],
            ['R4',  ['G05', 'G06'],         'P04'],
            ['R5',  ['G07'],                'P05'],
            ['R6',  ['G09', 'G13'],         'P06'],
            ['R7',  ['G08', 'G10'],         'P07'],
            ['R8',  ['G11', 'G16'],         'P08'],
            ['R9',  ['G17', 'G18'],         'P09'],
            ['R10', ['G12', 'G14', 'G15'],  'P10'],
            ['R11', ['G14', 'G27'],         'P10'],
            ['R12', ['G23', 'G28'],         'P11'],
            ['R13', ['G21', 'G22'],         'P06'],
            ['R14', ['G19', 'G20'],         'P12'],
            ['R15', ['G24', 'G16'],         'P13'],
            ['R16', ['G19', 'G14', 'G15'],  'P14'],
            ['R17', ['G25', 'G26'],         'P15'],
        ];
        foreach ($aturan as [$kode, $syarat, $kodeGangguan]) {
            $a = Aturan::updateOrCreate(
                ['kode' => $kode],
                ['gangguan_id' => $gangguanId[$kodeGangguan]]
            );
            $a->gejala()->sync(array_map(fn ($g) => $gejalaId[$g], $syarat));
        }
    }
}
