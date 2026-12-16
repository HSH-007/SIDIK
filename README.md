<div align="center">

# SIDIK - Sistem Informasi Diklat
**Badan Kepegawaian dan Pengembangan Sumber Daya Manusia (BKPSDM) Kabupaten Kulon Progo**

Platform pengelolaan katalog pelatihan & webinar, pendaftaran peserta, verifikasi & kelulusan, penjadwalan sesi, serta pemantauan sertifikat dan Tanda Tangan Elektronik (TTE) pengembangan kompetensi ASN.

![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=flat-square&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![TinyMCE](https://img.shields.io/badge/TinyMCE-8-1976D2?style=flat-square)
![Theme](https://img.shields.io/badge/Accent-%239332a8-9332a8?style=flat-square)

</div>

---

## Fitur Utama

* **Manajemen Katalog Pelatihan & Webinar (`Kompetensi\KatalogController`)**
  * Pengelolaan data pelatihan dan webinar (judul, kategori, metode, jumlah JP, tanggal mulai, status, target peserta, dan deskripsi *rich-text* menggunakan TinyMCE 8).
  * Unggah dan pratinjau poster kegiatan rasio **4:5** ke `storage/app/public/posters` yang diakses melalui `public/storage`.
  * Pembuatan `slug` otomatis dan normalisasi nilai tanggal serta status (`ENUM`) agar penyimpanan ke basis data berjalan konsisten.
* **Dashboard Multi-Peran (`DashboardController`)**
  * **Peserta (`ASN` / `Umum`):** ringkasan pelatihan berjalan, status kelulusan, sertifikat tertandatangani, total JP, jadwal sesi mendatang, dan daftar pelatihan terbuka.
  * **Pengelola (`superadmin` & `admin_opd`):** metrik pelatihan dan peserta, antrean verifikasi pendaftaran, antrean pengajuan sertifikat, jadwal sesi hari ini, serta analitik sebaran materi (kategori, tujuan nasional, visi-misi daerah, OPD, tren bulanan, dan evaluasi) untuk *superadmin*.
  * **Kepala OPD (`kepala_opd`):** rekap status persetujuan TTE sertifikat (`Menunggu TTE`, `Ditandatangani`, `Ditolak`), pelatihan berjalan di OPD, dan daftar sertifikat terbaru.
* **Penjagaan Ketersediaan Tabel & Identitas Visual**
  * Penanganan aman saat tabel pendukung (seperti `training_sessions`) belum tersedia di basis data lokal.
  * Antarmuka berbasis **Bootstrap 5 / Sneat** dan **Boxicons** dengan aksen warna `#9332a8` pada header, footer, dan elemen navigasi aktif.

---

## Tech Stack

| Kategori | Teknologi |
| :--- | :--- |
| **Backend** | PHP 8.3, Laravel 13 |
| **Database** | MySQL / MariaDB |
| **Frontend & UI** | Blade, Bootstrap 5, Boxicons, TinyMCE 8 |
| **Environment Lokal** | Laragon / Windows (`127.0.0.1:8000`) |

---

## Panduan Instalasi Lokal

### 1. Clone Repositori
```bash
git clone <url-repositori-kamu> sidik-bkpsdm
cd sidik-bkpsdm
### 2. Instal Dependensi PHP
Bash
composer install
3. Siapkan .env dan Application Key
Bash
cp .env.example .env
php artisan key:generate
Sesuaikan pengaturan basis data di berkas .env:

Code snippet
APP_NAME="SIDIK BKPSDM"
APP_ENV=local
APP_DEBUG=true
APP_URL=[http://127.0.0.1:8000](http://127.0.0.1:8000)

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_sidik_bkpsdm
DB_USERNAME=root
DB_PASSWORD=
4. Migrasi Database & Storage Link
Buat basis data db_sidik_bkpsdm di MySQL, lalu jalankan:

Bash
php artisan migrate
php artisan storage:link
Opsional jika tersedia data awal (seeder):

Bash
php artisan db:seed
5. Bersihkan Cache & Jalankan Server
Bash
php artisan optimize:clear
php artisan serve
Buka http://127.0.0.1:8000 di browser.

Struktur Proyek
Plaintext
├── app/
│   ├── Http/Controllers/
│   │   ├── DashboardController.php
│   │   └── Kompetensi/
│   │       └── KatalogController.php
│   └── Models/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
│   ├── sneat/
│   ├── storage/
│   └── vendor/tinymce/
└── resources/
    └── views/
        ├── layouts/
        ├── dashboard/
        └── kompetensi/
            └── katalog/
