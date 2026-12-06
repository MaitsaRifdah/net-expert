<?php

namespace Database\Seeders;

use App\Models\Gejala;
use Illuminate\Database\Seeder;

/** Mengisi kata kunci gejala (untuk mengenali cerita bebas pengguna). Prioritas gangguan sudah diisi BasisPengetahuanSeeder. */
class PelengkapPengetahuanSeeder extends Seeder
{
    public function run(): void
    {
        $kataKunci = [
            'G01' => 'lost connection, koneksi terputus, koneksi putus, internet terputus',
            'G02' => 'tidak bisa konfigurasi wifi, tidak bisa mengonfigurasi wifi, tidak bisa atur wifi, pengaturan wifi tidak bisa dibuka, antarmuka wifi',
            'G03' => 'tidak bisa akses internet lewat wifi, tidak bisa internet pakai wifi, wifi tidak bisa internet, internet wifi tidak bisa diakses',
            'G04' => 'terhubung wifi tapi tidak ada internet, wifi connect tapi tidak bisa internet, wifi nyambung tapi internet tidak ada, terhubung ke wifi tapi tidak bisa internet, masih bisa terhubung wifi tapi tidak bisa internet',
            'G05' => 'lupa password router, lupa akun router, lupa kredensial router, tidak bisa masuk halaman router, tidak bisa login router, admin router tidak bisa dibuka, 192 168 1 1 tidak bisa',
            'G06' => 'ikon ethernet tidak terhubung, tanda silang, silang merah, kabel lan terpasang tapi tidak terhubung, kabel ethernet tidak terdeteksi, tidak dapat jaringan, tidak mendapat jaringan',
            'G07' => 'internet putus putus, koneksi putus putus, internet sering putus, kabel fiber tertekuk, kabel fiber terjepit, kabel optik tertekuk',
            'G08' => 'kabel fiber putus, kabel optik putus, kabel fiber patah, kabel fiber rusak, kabel fiber terpotong',
            'G09' => 'adapter tidak terdeteksi, adapter jaringan tidak terdeteksi, wifi hilang di laptop, tidak ada opsi wifi, kartu jaringan hilang, driver wifi',
            'G10' => 'sinyal wifi lemah, wifi lemah, sinyal lemah, wifi putus putus, wifi sering putus, wifi sering terputus, sinyal jelek, wifi jelek, wifi tidak stabil, wifi terhalang tembok',
            'G11' => 'password salah, kata sandi salah, cant connect to this network, can t connect to this network, tidak bisa terhubung ke jaringan ini, gagal tersambung wifi, wifi tidak mau connect, wifi terlihat tapi tidak bisa tersambung',
            'G12' => 'lewat kabel normal tapi wifi gagal, lewat lan normal tapi wifi gagal, pakai kabel bisa tapi wifi tidak, kabel lan bisa tapi wifi tidak, port lan bisa wifi tidak',
            'G13' => 'ip conflict, ip bentrok, ip address conflict, alamat ip bentrok, ip konflik',
            'G14' => 'ping gateway gagal, request timed out, request time out, rto',
            'G15' => '169 254, ip 169 254',
            'G16' => 'tidak dapat ip otomatis, tidak mendapat ip, dhcp gagal, dhcp error, ip otomatis gagal, obtaining ip address',
            'G17' => 'dapat ip tapi tidak bisa terhubung, dapat ip tapi tidak ada jaringan, ip ada tapi tidak bisa konek',
            'G18' => 'website tidak bisa dibuka, situs tidak bisa dibuka, web tidak bisa dibuka, tidak bisa buka website, tidak bisa buka situs, tidak bisa buka web, tidak bisa buka google',
            'G19' => 'tidak bisa terhubung ke jaringan, tidak bisa konek wifi, tidak bisa terhubung ke wifi, ip manual salah, ip statis salah, gateway salah, pengaturan ip salah, setting ip manual salah',
            'G20' => 'lambat jam tertentu, lambat malam hari, lambat sore hari, lambat jam sibuk, internet lambat malam',
            'G21' => 'semua perangkat tidak bisa internet, semua perangkat tidak ada internet, semua device tidak bisa, internet mati semua, internet mati total, tidak ada internet sama sekali',
            'G22' => 'kuota habis, fup, kuota terlampaui, kuota sudah habis, kena fup, internet lambat kuota',
            'G23' => 'banyak perangkat, banyak yang pakai, banyak orang pakai, banyak pengguna, banyak device, internet lambat banyak perangkat',
        ];
        foreach ($kataKunci as $kode => $kk) {
            Gejala::where('kode', $kode)->update(['kata_kunci' => $kk]);
        }
    }
}
