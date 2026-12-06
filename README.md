# NetExpert

Sistem pakar untuk mendiagnosis gangguan koneksi internet pada komputer/laptop (Wi-Fi, IP, DNS, dan router) dengan metode **backward chaining**.

Proyek UAS Kecerdasan Buatan, Teknik Komputer, Universitas Negeri Makassar, Semester Ganjil 2026/2027 (Kelompok 6).

## Fitur

- Diagnosis dalam empat langkah: pilih keluhan, verifikasi (pertanyaan Ya/Tidak/Tidak tahu), hasil diagnosis, penjelasan.
- Keluhan dapat dipilih dari daftar atau ditulis dengan kalimat sendiri (pengenalan kata kunci).
- Satu kesimpulan akhir beserta solusi. Sistem menguji dugaan penyebab satu per satu dan menolak dugaan yang tidak terbukti.
- Halaman penjelasan yang memperlihatkan keluhan, dugaan yang ditolak beserta alasannya, dan aturan yang membuktikan kesimpulan.
- Halaman admin untuk menambah dan menghapus gejala, gangguan, dan aturan. Perubahan langsung dipakai tanpa mengubah kode.
- Isi pengetahuan bawaan: 9 keluhan, 23 gejala (akibat), 21 penyebab (gangguan), 5 kesimpulan antara, 26 aturan berantai.

## Kebutuhan

| Komponen | Versi |
|---|---|
| PHP | 8.3 atau lebih baru (ekstensi: mbstring, openssl, pdo_sqlite, ctype, json, tokenizer, xml, fileinfo) |
| Composer | 2.x |
| Basis data | SQLite (bawaan) atau MySQL |
| Peramban | Chrome, Edge, atau Firefox terbaru |

Aplikasi dibangun dengan Laravel 13. Mesin AI dibuat sendiri dan tidak memanggil layanan AI luar.

## Cara menjalankan

```bash
git clone <URL-repositori>
cd net-expert

composer install

cp .env.example .env            # Windows: copy .env.example .env
php artisan key:generate

# SQLite (bawaan): buat berkas basis data kosong
touch database/database.sqlite  # Windows: type nul > database\database.sqlite

php artisan migrate:fresh --seed
php artisan serve
```

Buka http://127.0.0.1:8000 di peramban.

> `migrate:fresh --seed` menghapus seluruh data lalu mengisinya ulang dengan pengetahuan bawaan. Jalankan lagi hanya jika ingin kembali ke data awal.

### Memakai MySQL (opsional)

1. Buat database kosong bernama `netexpert`.
2. Ubah `.env`: `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=netexpert`, `DB_USERNAME=root`, `DB_PASSWORD=` (sesuaikan).
3. Jalankan `php artisan migrate:fresh --seed` dan `php artisan serve`.

## Akun admin (demo lokal)

| Email | Password |
|---|---|
| admin@netexpert.test | admin12345 |

Akun ini dibuat oleh seeder untuk percobaan lokal. Ganti atau hapus sebelum aplikasi dipasang di server yang dapat diakses orang lain.

## Halaman

| Alamat | Keterangan |
|---|---|
| `/` | Beranda |
| `/diagnosis/pilih-keluhan` | Langkah 1: pilih keluhan atau ceritakan masalah |
| `/diagnosis/tanya` | Langkah 2: verifikasi penyebab (Ya/Tidak/Tidak tahu) |
| `/diagnosis/tanya` | Langkah 2: verifikasi penyebab (pertanyaan Ya/Tidak) |
| `/diagnosis/hasil` | Langkah 3: hasil diagnosis |
| `/diagnosis/penjelasan` | Langkah 4: penelusuran backward chaining |
| `/daftar-gangguan` | Daftar gangguan beserta solusi |
| `/pakar` | Biodata pakar |
| `/login` | Login admin |
| `/pengetahuan` | Kelola basis pengetahuan (khusus admin) |

## Struktur proyek

Proyek ini memakai struktur Laravel. Padanannya dengan struktur yang diminta pada briefing UAS:

| Peran | Lokasi |
|---|---|
| Basis pengetahuan (aturan) | `database/migrations/` (tabel) dan `database/seeders/` (isi gejala, gangguan, aturan) |
| Inti AI | `app/Services/BackwardChaining.php` (inferensi goal-driven), `app/Services/PencocokGejala.php` (cerita menjadi gejala) |
| Antarmuka | `app/Http/Controllers/` dan `resources/views/` |
| Gaya tampilan | `public/css/` |
| Daftar alamat halaman | `routes/web.php` |
| Kasus uji | bagian "Kasus uji" di bawah |
| Dokumen | manual book dan laporan (dikumpulkan terpisah) |

## Cara kerja singkat

Murni backward chaining (goal-driven). Pengguna tidak perlu mengetahui gejala teknis.

1. Pengguna memilih keluhan dalam bahasa sehari-hari, atau menulis masalahnya dengan kalimat sendiri. Keluhan menjadi tujuan utama dan menentukan daftar dugaan penyebab yang diperiksa (tabel `keluhan` dan `keluhan_gangguan`). Keluhan tanpa daftar penyebab ("Saya tidak tahu masalahnya") memeriksa semua penyebab.
2. Dugaan penyebab (gangguan) diperiksa satu per satu menurut prioritas (angka kecil = penyebab lebih mendasar).
3. Aturan bersifat berantai: syarat sebuah aturan bisa berupa gejala atau kesimpulan antara (kesimpulan aturan lain). Untuk tiap dugaan, mesin mencari aturannya, membuktikan kesimpulan antara lebih dulu (mundur), lalu membuktikan gejalanya dengan bertanya (pertanyaan berbahasa awam disertai cara memeriksa):
   1. Ya: gejala terbukti. Jika syarat aturan terpenuhi, dugaan menjadi kesimpulan.
   2. Tidak: dugaan ditolak, mesin pindah ke dugaan berikutnya.
   3. Tidak tahu: dugaan belum bisa dipastikan, mesin melewatinya dan lanjut.
4. Operator aturan: AND (semua gejala) atau ATAU (satu gejala cukup). Aturan DHCP memakai ATAU.
5. Jika semua dugaan ditolak atau dilewati, hasilnya "Diagnosis Tidak Ditemukan" beserta daftar dugaan yang belum bisa dipastikan.

> Rantai aturan, kesimpulan antara, solusi, prioritas, pemetaan keluhan ke penyebab, dan teks pertanyaan awam masih rancangan dan perlu divalidasi pakar.

## Menambah pengetahuan

Login sebagai admin, buka **Basis Pengetahuan**, lalu isi bagian Gejala, Gangguan, dan Aturan. Kode dibuat otomatis (G, P, R). Saat membuat aturan, pilih operator AND atau ATAU. Gejala yang masih dipakai aturan tidak dapat dihapus, dan menghapus gangguan ikut menghapus aturannya.

## Kasus uji

Pilih keluhan lalu jawab pertanyaan sesuai kolom "Jawaban".

| No | Keluhan | Jawaban | Hasil yang diharapkan |
|---|---|---|---|
| 1 | Tidak ada internet sama sekali | Ya pada pertanyaan pertama (router mati total) | Router tidak menyala |
| 2 | Tidak ada internet sama sekali | Tidak pada lampu router, lalu Ya pada lampu LOS merah, semua perangkat tidak bisa internet, dan kabel fiber terlihat putus | Kabel fiber optik putus (rantai 4 langkah) |
| 3 | Internet lambat | Tidak pada sinyal lemah, Ya pada kuota/FUP | Kuota/FUP terlampaui |
| 4 | Muncul pesan masalah alamat IP | Ya pada pertanyaan IP 169.254 | Kesalahan konfigurasi DHCP |
| 5 | Hanya situs tertentu tidak bisa dibuka | Ya | Firewall memblokir website tertentu |
| 6 | Saya tidak tahu masalahnya | Tidak untuk semua pertanyaan | Diagnosis tidak ditemukan |
| 7 | Tidak ada internet sama sekali | Tidak tahu pada pertanyaan pertama, lalu Ya pada tiga pertanyaan berikutnya | Dugaan pertama dilewati, kabel fiber putus terbukti |
| 8 | Ketik "wifi tersambung tapi tidak ada internet" | - | Keluhan "WiFi tersambung, tetapi tidak ada internet" terpilih otomatis |

## Anggota

- Jefferson Joshua Slay
- Muh. Farel Febrian
- Nur Berlian Putri
- Maitsa Rifdah Fadhillah

Dosen pengampu: Dewi Fatmarani Surianto, S.Kom., M.Kom. dan Asmaul Husnah Nasrullah, S.Kom., M.Kom.