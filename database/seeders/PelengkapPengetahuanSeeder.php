<?php

namespace Database\Seeders;

use App\Models\Gangguan;
use App\Models\Gejala;
use Illuminate\Database\Seeder;

/** Mengisi prioritas gangguan dan kata kunci gejala untuk data yang sudah ada. */
class PelengkapPengetahuanSeeder extends Seeder
{
    public function run(): void
    {
        // Kecil = penyebab lebih mendasar (perangkat/fisik dulu, konfigurasi, baru kenyamanan).
        $prioritas = [
            'P02' => 1,  'P09' => 2,  'P01' => 3,  'P08' => 4,  'P10' => 5,
            'P13' => 6,  'P06' => 7,  'P11' => 8,  'P03' => 9,  'P04' => 10,
            'P12' => 11, 'P14' => 12, 'P05' => 13, 'P15' => 14, 'P07' => 15,
        ];
        foreach ($prioritas as $kode => $p) {
            Gangguan::where('kode', $kode)->update(['prioritas' => $p]);
        }

        $kataKunci = [
            'G01' => 'lampu lan mati, lampu wan mati, lampu lan wan mati',
            'G02' => 'semua lampu mati, lampu router mati, router mati total, modem mati, router tidak menyala, modem tidak menyala, router mati',
            'G03' => 'tanda silang, silang merah, kabel tidak terhubung, kabel lepas, kabel tidak tersambung',
            'G04' => 'ip conflict, ip bentrok, ip address conflict, alamat ip bentrok, ip konflik',
            'G05' => 'website tidak bisa dibuka, situs tidak bisa dibuka, web tidak bisa dibuka, tidak bisa buka website, tidak bisa buka situs, tidak bisa buka web, tidak bisa buka google',
            'G06' => 'ping domain gagal, ping ip berhasil, dns error, dns tidak merespon, dns bermasalah',
            'G07' => 'sinyal wifi lemah, wifi lemah, sinyal lemah, wifi putus putus, wifi sering putus, wifi sering terputus, sinyal jelek, wifi jelek, wifi tidak stabil',
            'G08' => 'lambat jam tertentu, lambat malam hari, lambat sore hari, lambat jam sibuk, internet lambat malam',
            'G09' => '169 254, ip 169 254',
            'G10' => 'banyak perangkat, banyak yang pakai, banyak orang pakai, banyak pengguna, banyak device',
            'G11' => 'lampu internet merah, lampu wan merah, lampu merah berkedip, lampu internet berkedip merah, lampu merah modem',
            'G12' => 'adapter tidak terdeteksi, adapter jaringan tidak terdeteksi, wifi hilang di laptop, tidak ada opsi wifi, kartu jaringan hilang, driver wifi',
            'G13' => 'ping gateway gagal, request timed out, request time out, rto',
            'G14' => 'hanya satu perangkat, cuma satu perangkat, hanya laptop saya, hanya perangkat saya, cuma laptop saya, cuma perangkat saya, hanya satu device',
            'G15' => 'perangkat lain normal, perangkat lain lancar, perangkat lain bisa, perangkat lain aman, laptop lain normal, laptop lain bisa',
            'G16' => 'semua perangkat tidak bisa internet, semua perangkat tidak ada internet, semua device tidak bisa, internet mati semua, internet mati total, tidak ada internet sama sekali',
            'G17' => 'lampu los merah, los menyala merah, los merah, lampu los',
            'G18' => 'kabel fiber putus, kabel fiber tertekuk, kabel fiber terjepit, kabel optik putus, kabel optik tertekuk, kabel fiber patah, kabel fiber rusak',
            'G19' => 'wifi terlihat tapi tidak bisa tersambung, wifi muncul tapi tidak bisa connect, tidak bisa connect wifi, gagal tersambung wifi, wifi tidak mau connect, wifi tidak bisa terhubung',
            'G20' => 'password salah, kata sandi salah, cant connect to this network, can t connect to this network, tidak bisa terhubung ke jaringan ini',
            'G21' => 'tidak dapat ip otomatis, tidak mendapat ip, dhcp gagal, dhcp error, ip otomatis gagal, obtaining ip address',
            'G22' => 'normal setelah ip manual, normal setelah ip statis, bisa kalau ip manual, jalan kalau ip statis, internet normal setelah ip diatur manual',
            'G23' => 'ip manual salah, ip statis salah, gateway salah, pengaturan ip salah, setting ip manual salah',
            'G24' => 'halaman admin router tidak bisa dibuka, admin router tidak bisa dibuka, tidak bisa buka halaman router, tidak bisa login router, 192 168 1 1 tidak bisa',
            'G25' => 'speed test rendah, speedtest rendah, kecepatan jauh di bawah paket, kecepatan tidak sesuai paket, kecepatan tidak sesuai langganan, speed tidak sesuai paket',
            'G26' => 'kuota habis, fup, kuota terlampaui, kuota sudah habis, kena fup',
            'G27' => 'lewat kabel normal tapi wifi gagal, lewat lan normal tapi wifi gagal, pakai kabel bisa tapi wifi tidak, kabel lan bisa tapi wifi tidak',
            'G28' => 'no internet, limited, tanda seru kuning, tanda seru',
        ];
        foreach ($kataKunci as $kode => $kk) {
            Gejala::where('kode', $kode)->update(['kata_kunci' => $kk]);
        }
    }
}
