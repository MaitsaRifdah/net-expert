# NetExpert

Sistem pakar untuk mendiagnosis gangguan koneksi internet pada komputer/laptop (Wi-Fi, IP, DNS, dan router) dengan metode **forward chaining**.

Proyek UAS Kecerdasan Buatan, Teknik Komputer, Universitas Negeri Makassar, Semester Ganjil 2026/2027 (Kelompok 6).

## Fitur

- Diagnosis dalam tiga langkah: pilih gejala, hasil diagnosis, penjelasan.
- Gejala dapat ditulis dengan kalimat sendiri (pengenalan kata kunci) atau dicentang manual.
- Satu kesimpulan akhir beserta solusi. Jika beberapa aturan terpenuhi, sistem memilih satu lewat resolusi konflik.
- Halaman penjelasan yang memperlihatkan fakta, aturan yang diperiksa, aturan yang terpicu, dan alasan aturan dipilih.
- Halaman admin untuk menambah dan menghapus gejala, gangguan, dan aturan. Perubahan langsung dipakai tanpa mengubah kode.
- Isi pengetahuan bawaan: 28 gejala, 15 gangguan, 17 aturan.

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
| `/diagnosis/pilih-gejala` | Langkah 1: cerita bebas atau pilih gejala |
| `/diagnosis/hasil` | Langkah 2: hasil diagnosis |
| `/diagnosis/penjelasan` | Langkah 3: penelusuran forward chaining |
| `/daftar-gangguan` | Daftar gangguan beserta solusi |
| `/pakar` | Biodata pakar |
| `/login` | Login admin |
| `/pengetahuan` | Kelola basis pengetahuan (khusus admin) |

## Struktur proyek

Proyek ini memakai struktur Laravel. Padanannya dengan struktur yang diminta pada briefing UAS:

| Peran | Lokasi |
|---|---|
| Basis pengetahuan (aturan) | `database/migrations/` (tabel) dan `database/seeders/` (isi gejala, gangguan, aturan) |
| Inti AI | `app/Services/ForwardChaining.php` (inferensi dan resolusi konflik), `app/Services/PencocokGejala.php` (cerita menjadi gejala) |
| Antarmuka | `app/Http/Controllers/` dan `resources/views/` |
| Gaya tampilan | `public/css/` |
| Daftar alamat halaman | `routes/web.php` |
| Kasus uji | bagian "Kasus uji" di bawah |
| Dokumen | manual book dan laporan (dikumpulkan terpisah) |

## Cara kerja singkat

1. Gejala yang dipilih menjadi fakta awal (memori kerja).
2. Setiap aturan dicocokkan. Aturan terpicu jika semua syaratnya (AND) ada di memori kerja.
3. Jika beberapa aturan terpicu, resolusi konflik memilih satu:
   1. aturan paling spesifik (syarat terbanyak),
   2. jika sama, gangguan dengan angka prioritas lebih kecil (penyebab lebih mendasar),
   3. jika masih sama, aturan dengan kode lebih awal.
4. Kesimpulan, solusi, dan jejak penalaran ditampilkan.

## Menambah pengetahuan

Login sebagai admin, buka **Basis Pengetahuan**, lalu isi bagian Gejala, Gangguan, dan Aturan. Kode dibuat otomatis (G, P, R). Gejala yang masih dipakai aturan tidak dapat dihapus, dan menghapus gangguan ikut menghapus aturannya.

## Kasus uji

Centang gejala berikut pada halaman Pilih Gejala, lalu klik Diagnosis Sekarang. Isi "Aturan terpenuhi" dapat dilihat di halaman Penjelasan.

| No | Gejala | Aturan terpenuhi | Hasil yang diharapkan | Menguji |
|---|---|---|---|---|
| 1 | G02 | R1 | P02 Router/modem mati atau rusak | Satu aturan, satu syarat |
| 2 | G05, G06 | R4 | P04 Gangguan DNS | Satu aturan, dua syarat |
| 3 | G14, G15, G19, G20, G27 | R16, R11, R14 | P14 Konfigurasi WiFi/filter di router salah | Konflik: syarat terbanyak (3 melawan 2) |
| 4 | G14, G19, G20, G27 | R11, R14 | P10 Adapter jaringan/driver bermasalah | Konflik: jumlah syarat sama, prioritas 5 melawan 11 |
| 5 | G09, G13, G21, G22 | R6, R13 | P06 Gangguan DHCP | Konflik: syarat dan prioritas sama, kode aturan lebih awal |
| 6 | G10 | tidak ada | "Diagnosis Tidak Ditemukan" | Kasus batas |

## Anggota

- Jefferson Joshua Slay
- Muh. Farel Febrian
- Nur Berlian Putri
- Maitsa Rifdah Fadhillah

Dosen pengampu: Dewi Fatmarani Surianto, S.Kom., M.Kom. dan Asmaul Husnah Nasrullah, S.Kom., M.Kom.