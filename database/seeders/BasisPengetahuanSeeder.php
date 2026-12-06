<?php

namespace Database\Seeders;

use App\Models\Aturan;
use App\Models\Gangguan;
use App\Models\Gejala;
use App\Models\KategoriGejala;
use App\Models\Keluhan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Basis pengetahuan NetExpert (versi backward chaining):
 * 6 kategori, 9 keluhan, 23 gejala (akibat), 21 penyebab (gangguan), 5 kesimpulan antara, 26 aturan berantai.
 * Sumber: dokumen "Basis Pengetahuan Backward Chaining" (Sebab -> Akibat).
 * Solusi tiap penyebab masih rancangan dan perlu divalidasi pakar.
 */
class BasisPengetahuanSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus pengetahuan lama (28 gejala, 15 gangguan, 17 aturan) agar tidak tercampur.
        DB::table('keluhan_gangguan')->delete();
        DB::table('keluhan')->delete();
        DB::table('aturan_syarat_gangguan')->delete();
        DB::table('aturan_gejala')->delete();
        DB::table('aturan')->delete();
        DB::table('gangguan')->delete();
        DB::table('gejala')->delete();
        DB::table('kategori_gejala')->delete();

        // ---------- KATEGORI GEJALA ----------
        $kategori = [
            1 => 'Router/Modem',
            2 => 'Kabel dan Fiber Optik',
            3 => 'Perangkat Pengguna',
            4 => 'Jaringan Wi-Fi',
            5 => 'IP dan DNS',
            6 => 'Kecepatan dan Layanan ISP',
        ];
        $kategoriId = [];
        foreach ($kategori as $urutan => $nama) {
            $kategoriId[$urutan] = KategoriGejala::create(['urutan' => $urutan, 'nama' => $nama])->id;
        }

        // ---------- GEJALA = AKIBAT (kode, nama, urutan kategori, pertanyaan awam, cara memeriksa) ----------
        $gejala = [
            ['G01', 'Lost connection (koneksi terputus)', 1,
                'Apakah koneksi internet terputus, dan lampu LAN atau WAN pada router mati?',
                'Lihat lampu pada router. Lampu bertuliskan LAN atau WAN/Internet yang mati termasuk gejala ini.'],
            ['G02', 'Tidak dapat mengonfigurasi interface/antarmuka jaringan WiFi', 1,
                'Apakah seluruh lampu router mati, sehingga pengaturan WiFi pada router tidak bisa dibuka?',
                'Pastikan kabel adaptor terpasang ke router dan stop kontak, lalu lihat apakah ada lampu yang menyala.'],
            ['G03', 'Tidak dapat mengakses internet menggunakan WiFi', 1,
                'Apakah internet tidak bisa dipakai lewat WiFi, dan lampu internet/WAN pada modem berkedip merah?',
                'Lihat lampu bertuliskan Internet, WAN, atau gambar bola dunia pada modem.'],
            ['G04', 'Masih bisa terhubung ke WiFi, tetapi tidak dapat terhubung ke internet', 1,
                'Apakah perangkat masih bisa tersambung ke WiFi tetapi tidak bisa membuka internet, dan lampu LOS pada modem/ONT menyala merah?',
                'Lampu LOS ada pada modem fiber (ONT). Menyala merah berarti sinyal dari penyedia internet tidak diterima.'],
            ['G05', 'Tidak dapat masuk ke halaman konfigurasi router', 1,
                'Apakah Anda lupa username atau password untuk masuk ke halaman pengaturan router, sehingga tidak bisa masuk?',
                'Alamat halaman router biasanya 192.168.1.1. Username dan password bawaan biasanya tertera pada stiker di bawah router.'],
            ['G06', 'Tidak mendapatkan jaringan', 2,
                'Apakah kabel LAN sudah terpasang ke komputer, tetapi ikon jaringan menampilkan tanda silang (tidak terhubung)?',
                'Lihat ikon jaringan di pojok kanan bawah layar, dekat jam.'],
            ['G07', 'Tetap mendapatkan jaringan atau internet, tetapi putus-putus', 2,
                'Apakah internet masih ada tetapi sering putus-putus, dan kabel fiber optik terlihat tertekuk atau terjepit?',
                'Periksa kabel tipis dari tiang atau dinding menuju modem. Cari bagian yang ditekuk tajam atau terjepit pintu atau perabot.'],
            ['G08', 'Tidak mendapatkan jaringan atau internet', 2,
                'Apakah tidak ada jaringan atau internet sama sekali, dan kabel fiber optik terlihat putus?',
                'Periksa kabel fiber dari tiang hingga modem. Jika terlihat terpotong, jangan disambung sendiri.'],
            ['G09', 'Tidak mendapatkan jaringan', 3,
                'Apakah laptop tidak mendapat jaringan karena adapter jaringan (WiFi/LAN) tidak terdeteksi?',
                'Klik kanan tombol Start lalu buka Device Manager, dan lihat bagian Network adapters. Jika kosong atau tidak ada pilihan WiFi di laptop, jawab Ya.'],
            ['G10', 'Sinyal WiFi lemah atau sering terputus', 4,
                'Apakah sinyal WiFi lemah atau sering terputus, dan router dipasang di tempat yang terhalang tembok atau atap?',
                'Perhatikan apakah antara router dan perangkat Anda ada tembok tebal, lantai, atau atap.'],
            ['G11', 'Gagal tersambung ke jaringan WiFi tersebut', 4,
                'Apakah WiFi terlihat di daftar tetapi gagal tersambung setelah password dimasukkan, dengan pesan password salah atau "can\'t connect to this network"?',
                'Coba sambungkan ke WiFi tersebut dan perhatikan pesan yang muncul.'],
            ['G12', 'Melalui port LAN dapat mengakses internet, tetapi melalui sinyal WiFi gagal', 4,
                'Apakah internet lancar bila memakai kabel LAN, tetapi lewat WiFi pada perangkat yang sama gagal?',
                'Colokkan laptop ke router dengan kabel LAN, lalu bandingkan dengan WiFi.'],
            ['G13', 'Muncul pesan "IP address conflict"', 5,
                'Apakah muncul pesan "IP address conflict" di layar?',
                'Pesan ini biasanya muncul sebagai notifikasi di pojok kanan bawah layar.'],
            ['G14', 'Ping ke gateway gagal (request timed out)', 5,
                'Apakah uji ping ke router (gateway) gagal dengan pesan "Request timed out"?',
                'Buka Command Prompt, ketik ping 192.168.1.1 lalu Enter (alamat router bisa berbeda). Jika muncul Request timed out, jawab Ya.'],
            ['G15', 'Perangkat mendapat alamat IP 169.254.x.x', 5,
                'Apakah perangkat mendapat alamat IP berawalan 169.254?',
                'Buka Command Prompt, ketik ipconfig, lalu lihat IPv4 Address. Jika berawalan 169.254, jawab Ya.'],
            ['G16', 'Perangkat tidak mendapat IP otomatis (DHCP)', 5,
                'Apakah perangkat tidak mendapat alamat IP otomatis (DHCP)?',
                'Pada hasil ipconfig, IPv4 Address kosong, atau muncul tulisan Obtaining IP address terus-menerus.'],
            ['G17', 'Walaupun mendapatkan IP, perangkat tidak dapat terhubung ke jaringan', 5,
                'Apakah perangkat sudah mendapat alamat IP, tetapi tetap tidak bisa terhubung ke jaringan?',
                'Pada hasil ipconfig, IPv4 Address ada, tetapi jaringan tetap tidak bisa dipakai.'],
            ['G18', 'Terhubung ke WiFi, tetapi website tidak bisa dibuka', 5,
                'Apakah perangkat terhubung ke WiFi tetapi website tertentu tidak bisa dibuka?',
                'Coba buka beberapa situs berbeda. Jika sebagian terbuka dan sebagian tidak, jawab Ya.'],
            ['G19', 'Tidak dapat terhubung ke jaringan atau WiFi', 5,
                'Apakah alamat IP/gateway perangkat diatur manual (statis), dan sekarang tidak bisa terhubung ke jaringan atau WiFi?',
                'Buka pengaturan adapter, pilih Properties lalu IPv4. Jika "Use the following IP address" terpilih, berarti diatur manual.'],
            ['G20', 'Koneksi lambat pada jam tertentu', 6,
                'Apakah internet lambat hanya pada jam tertentu, misalnya malam hari saat banyak orang memakai internet?',
                'Bandingkan kecepatan internet pada pagi dan malam hari.'],
            ['G21', 'Seluruh perangkat tidak dapat mengakses internet', 6,
                'Apakah semua perangkat di rumah (HP, laptop, dan lainnya) tidak bisa mengakses internet?',
                'Coba dari HP dan laptop lain yang tersambung ke jaringan yang sama.'],
            ['G22', 'Jaringan menjadi lambat', 6,
                'Apakah internet menjadi lambat, dan kuota atau FUP paket berlangganan sudah terlampaui?',
                'Cek aplikasi atau situs penyedia internet Anda untuk melihat sisa kuota atau status FUP.'],
            ['G23', 'Jaringan menjadi lambat', 6,
                'Apakah internet menjadi lambat ketika banyak perangkat terhubung bersamaan?',
                'Hitung perangkat yang sedang tersambung, misalnya HP, TV, dan laptop anggota keluarga.'],
        ];
        $gejalaId = [];
        foreach ($gejala as [$kode, $nama, $urutanKategori, $pertanyaan, $caraCek]) {
            $gejalaId[$kode] = Gejala::create([
                'kode'        => $kode,
                'nama'        => $nama,
                'kategori_id' => $kategoriId[$urutanKategori],
                'pertanyaan'  => $pertanyaan,
                'cara_cek'    => $caraCek,
            ])->id;
        }

        // ---------- GANGGUAN = PENYEBAB (kode, nama, prioritas, solusi) ----------
        // Prioritas: angka kecil = penyebab lebih mendasar, diperiksa lebih dulu.
        $gangguan = [
            ['P01', 'Port LAN/WAN router bermasalah', 6, 'Periksa kabel dan konektor RJ-45 pada port LAN/WAN, coba port lain, lalu restart router. Jika lampu tetap mati, ganti kabel atau router'],
            ['P02', 'Router tidak menyala (daya/adaptor bermasalah)', 1, 'Periksa adaptor, kabel daya, dan stop kontak, lalu restart perangkat. Jika tetap mati, ganti adaptor atau router'],
            ['P03', 'Gangguan koneksi WAN pada modem', 5, 'Restart modem dan periksa kabel dari ISP ke port WAN. Jika lampu WAN masih berkedip merah, hubungi ISP'],
            ['P04', 'Sinyal optik dari ISP tidak diterima (LOS)', 4, 'Periksa kabel fiber dan konektornya pada ONT (jangan ditekuk), lalu laporkan gangguan ke ISP'],
            ['P05', 'Kredensial login router terlupa', 10, 'Coba kredensial bawaan pada stiker router. Jika tidak berhasil, reset router ke pengaturan pabrik lalu konfigurasi ulang, atau minta bantuan ISP'],
            ['P06', 'Kabel ethernet atau port LAN bermasalah', 7, 'Cabut dan pasang ulang kabel, periksa konektor RJ-45, coba kabel atau port LAN lain, ganti kabel jika rusak'],
            ['P07', 'Kabel fiber optik tertekuk/terjepit', 3, 'Luruskan kabel fiber tanpa menariknya paksa dan pastikan tidak terjepit. Jika masih putus-putus, laporkan ke ISP'],
            ['P08', 'Kabel fiber optik putus', 2, 'Laporkan ke ISP untuk penyambungan atau penggantian kabel fiber. Jangan menyambung sendiri'],
            ['P09', 'Adapter jaringan tidak terdeteksi', 8, 'Aktifkan adapter, perbarui atau instal ulang driver, restart perangkat'],
            ['P10', 'Penempatan titik WiFi terhalang (tembok, atap, dan sejenisnya)', 18, 'Pindahkan router/access point ke posisi lebih terbuka dan di tengah ruangan, jauhkan dari dinding tebal dan sumber interferensi, ganti kanal WiFi'],
            ['P11', 'Password WiFi salah / gagal autentikasi', 16, 'Periksa password dan jenis keamanan, lupakan jaringan lalu sambungkan ulang'],
            ['P12', 'Sinyal WiFi tidak diaktifkan pada router (hanya port LAN)', 15, 'Aktifkan radio WiFi (2.4/5 GHz) di halaman konfigurasi router, simpan pengaturan, lalu restart router'],
            ['P13', 'IP statis bertabrakan', 14, 'Ubah ke IP otomatis (DHCP) atau tetapkan IP unik untuk tiap perangkat'],
            ['P14', 'Kesalahan routing pada router', 9, 'Periksa tabel routing dan alamat gateway pada router, kembalikan ke pengaturan bawaan atau reset router bila perlu'],
            ['P15', 'Kesalahan konfigurasi DHCP', 12, 'Aktifkan DHCP di router, periksa rentang alamat IP, restart router, lalu perbarui IP perangkat'],
            ['P16', 'Firewall memblokir website tertentu', 17, 'Periksa aturan firewall dan filter website di router, lalu hapus aturan yang memblokir situs tersebut'],
            ['P17', 'Pengaturan IP/gateway manual tidak sesuai', 13, 'Kembalikan ke IP otomatis (DHCP) atau sesuaikan IP, subnet mask, dan gateway dengan jaringan'],
            ['P18', 'Jam sibuk (rush hour)', 21, 'Hindari pemakaian berat saat jam sibuk, atur QoS, atau naikkan paket. Jika terus berulang, hubungi ISP'],
            ['P19', 'Kesalahan konfigurasi router/modem (WAN/PPPoE/DNS)', 11, 'Periksa pengaturan WAN/PPPoE (username dan password) serta DNS pada router. Jika perlu, reset konfigurasi atau minta bantuan ISP'],
            ['P20', 'Kuota/FUP terlampaui', 19, 'Cek kuota dan FUP, lakukan speed test, hubungi ISP atau naikkan paket'],
            ['P21', 'Terlalu banyak perangkat terhubung bersamaan', 20, 'Batasi perangkat atau aplikasi berat yang terhubung, atur QoS'],
        ];
        $gangguanId = [];
        foreach ($gangguan as [$kode, $nama, $prioritas, $solusi]) {
            $gangguanId[$kode] = Gangguan::create([
                'kode'      => $kode,
                'nama'      => $nama,
                'solusi'    => $solusi,
                'prioritas' => $prioritas,
            ])->id;
        }

        // ---------- KESIMPULAN ANTARA (kode, nama) ----------
        // Dipakai sebagai syarat aturan lain, sehingga aturan menjadi berantai.
        $antara = [
            ['S01', 'Jalur fiber dari ISP ke modem terganggu (lampu LOS merah)'],
            ['S02', 'Gangguan terjadi pada seluruh jaringan (semua perangkat terdampak)'],
            ['S03', 'Perangkat tidak mendapat alamat IP dari router'],
            ['S04', 'Perangkat tidak dapat menjangkau router'],
            ['S05', 'Sinyal optik dari ISP tidak sampai ke seluruh jaringan'],
        ];
        foreach ($antara as [$kode, $nama]) {
            $gangguanId[$kode] = Gangguan::create([
                'kode'      => $kode,
                'nama'      => $nama,
                'solusi'    => '',
                'akhir'     => false,
                'prioritas' => 0,
            ])->id;
        }

        // ---------- ATURAN BERANTAI (kode, kesimpulan, [syarat], operator) ----------
        // Syarat berkode G = gejala (ditanyakan), berkode S = kesimpulan antara (dibuktikan lewat aturan lain).
        $aturan = [
            ['R01', 'S01', ['G04'],              'AND'],
            ['R02', 'S02', ['G21'],              'AND'],
            ['R03', 'S03', ['G15', 'G16'],       'ATAU'],
            ['R04', 'S04', ['G14'],              'AND'],
            ['R05', 'S05', ['S01', 'S02'],       'AND'],
            ['R06', 'P01', ['S04', 'G01'],       'AND'],
            ['R07', 'P02', ['G02'],              'AND'],
            ['R08', 'P03', ['S02', 'G03'],       'AND'],
            ['R09', 'P04', ['S05'],              'AND'],
            ['R10', 'P05', ['G05'],              'AND'],
            ['R11', 'P06', ['G06'],              'AND'],
            ['R12', 'P07', ['S01', 'G07'],       'AND'],
            ['R13', 'P08', ['S05', 'G08'],       'AND'],
            ['R14', 'P09', ['G09'],              'AND'],
            ['R15', 'P10', ['G10'],              'AND'],
            ['R16', 'P11', ['G11'],              'AND'],
            ['R17', 'P12', ['G12'],              'AND'],
            ['R18', 'P13', ['G13'],              'AND'],
            ['R19', 'P14', ['S04', 'S02'],       'AND'],
            ['R20', 'P15', ['S03', 'G17'],       'ATAU'],
            ['R21', 'P16', ['G18'],              'AND'],
            ['R22', 'P17', ['G19'],              'AND'],
            ['R23', 'P18', ['G20'],              'AND'],
            ['R24', 'P19', ['S02'],              'AND'],
            ['R25', 'P20', ['G22'],              'AND'],
            ['R26', 'P21', ['G23'],              'AND'],
        ];
        foreach ($aturan as [$kode, $kesimpulan, $syarat, $operator]) {
            $a = Aturan::create([
                'kode'        => $kode,
                'gangguan_id' => $gangguanId[$kesimpulan],
                'operator'    => $operator,
            ]);
            $kodeGejala = array_filter($syarat, fn ($k) => str_starts_with($k, 'G'));
            $kodeAntara = array_filter($syarat, fn ($k) => str_starts_with($k, 'S'));
            $a->gejala()->sync(array_values(array_map(fn ($k) => $gejalaId[$k], $kodeGejala)));
            $a->syaratGangguan()->sync(array_values(array_map(fn ($k) => $gangguanId[$k], $kodeAntara)));
        }

        // ---------- KELUHAN = TUJUAN UTAMA (kode, nama, deskripsi, kata kunci, [penyebab yang diperiksa]) ----------
        // Keluhan tanpa daftar penyebab (K09) berarti semua penyebab diperiksa.
        $keluhan = [
            ['K01', 'Tidak ada internet sama sekali', 'Tidak ada jaringan atau internet di perangkat',
                'internet mati, tidak ada internet, internet tidak ada, tidak ada jaringan, internet mati total, koneksi terputus, internet hilang, lost connection, tidak bisa internet',
                ['P01', 'P02', 'P03', 'P04', 'P06', 'P08', 'P09', 'P14', 'P15', 'P17', 'P19']],
            ['K02', 'WiFi tersambung, tetapi tidak ada internet', 'Perangkat terhubung ke WiFi tetapi tidak bisa membuka internet',
                'wifi tersambung tapi tidak ada internet, wifi connect tapi tidak bisa internet, wifi nyambung tapi internet tidak ada, terhubung wifi tapi tidak bisa internet, wifi ada tapi tidak ada internet',
                ['P03', 'P04', 'P14', 'P15', 'P16', 'P17', 'P19']],
            ['K03', 'Tidak bisa tersambung ke WiFi', 'WiFi terlihat tetapi gagal tersambung, atau WiFi tidak aktif',
                'tidak bisa connect wifi, tidak bisa konek wifi, wifi tidak mau connect, gagal tersambung wifi, tidak bisa terhubung ke wifi, password wifi salah, wifi tidak muncul',
                ['P09', 'P11', 'P12', 'P13', 'P15', 'P17']],
            ['K04', 'Internet lambat', 'Internet terasa lambat atau loading lama',
                'internet lambat, internet lemot, wifi lambat, koneksi lambat, loading lama, buffering',
                ['P10', 'P18', 'P20', 'P21']],
            ['K05', 'Internet sering putus atau sinyal lemah', 'Koneksi putus-putus atau sinyal WiFi lemah',
                'internet putus putus, wifi putus putus, sinyal wifi lemah, wifi sering putus, sinyal lemah, wifi tidak stabil, sinyal jelek',
                ['P01', 'P07', 'P10']],
            ['K06', 'Hanya situs tertentu yang tidak bisa dibuka', 'Sebagian website tidak terbuka padahal internet ada',
                'website tidak bisa dibuka, situs tidak bisa dibuka, web tidak bisa dibuka, tidak bisa buka website, tidak bisa buka situs, hanya situs tertentu',
                ['P16']],
            ['K07', 'Tidak bisa membuka halaman pengaturan router', 'Lupa password atau halaman router tidak terbuka',
                'tidak bisa masuk router, tidak bisa login router, lupa password router, halaman router tidak bisa dibuka, admin router tidak bisa dibuka, 192 168 1 1 tidak bisa',
                ['P02', 'P05']],
            ['K08', 'Muncul pesan masalah alamat IP', 'Pesan IP address conflict atau alamat IP 169.254',
                'ip conflict, ip bentrok, ip address conflict, alamat ip bentrok, ip 169 254, ip konflik',
                ['P13', 'P15', 'P17']],
            ['K09', 'Saya tidak tahu masalahnya', 'Sistem memeriksa semua kemungkinan penyebab satu per satu',
                null,
                []],
        ];
        foreach ($keluhan as $i => [$kode, $nama, $deskripsi, $kataKunci, $daftarP]) {
            $kel = Keluhan::create([
                'kode'       => $kode,
                'nama'       => $nama,
                'deskripsi'  => $deskripsi,
                'kata_kunci' => $kataKunci,
                'urutan'     => $i + 1,
            ]);
            $kel->gangguan()->sync(array_map(fn ($p) => $gangguanId[$p], $daftarP));
        }
    }
}
