# NetExpert - Sistem Pakar Troubleshooting Koneksi Internet (Laravel)

Sistem pakar diagnosis gangguan Wi-Fi, IP, DNS, dan Router dengan metode forward chaining.
Isi: 28 gejala, 15 gangguan, 17 aturan (sesuai proposal Tabel 3.1 - 3.3).

## Cara pasang

1. Buat proyek Laravel baru (butuh PHP 8.2+ dan Composer):
   composer create-project laravel/laravel netexpert

2. Buat database kosong bernama `netexpert` di phpMyAdmin (XAMPP: start Apache + MySQL).

3. Edit file `.env` di proyek:
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=netexpert
   DB_USERNAME=root
   DB_PASSWORD=

4. Salin isi folder ini ke dalam proyek (timpa jika ditanya):
   - app/                 -> app/
   - database/            -> database/
   - resources/views/     -> resources/views/
   - routes/web.php       -> routes/web.php  (menimpa file bawaan)
   - public/css/          -> public/css/

5. Jalankan di folder proyek:
   php artisan migrate:fresh --seed
   php artisan serve

6. Buka http://127.0.0.1:8000

## Halaman
- /                         Beranda
- /diagnosis/pilih-gejala   Langkah 1: Pilih Gejala (bagian 1 dan 2)
- /diagnosis/hasil          Langkah 2: Hasil Diagnosis
- /diagnosis/penjelasan     Langkah 3: Penjelasan (penelusuran aturan R1-R17)
- /daftar-gangguan          Daftar 15 gangguan beserta solusi

## Struktur penting
- app/Services/ForwardChaining.php    mesin inferensi forward chaining
- database/seeders/BasisPengetahuanSeeder.php   isi basis pengetahuan
- app/Http/Controllers/DiagnosisController.php  alur diagnosis
