<p align="center">
  <img src="public/images/logo-bkpsdm.jpg" alt="BKPSDM Kabupaten Kulon Progo" height="90">
</p>

<h1 align="center">SiDiK — Kulon Progo Corporate University</h1>

<p align="center">
  Aplikasi pembelajaran dan pengembangan kompetensi ASN<br>
  <b>BKPSDM Kabupaten Kulon Progo</b>
</p>

<p align="center">
  <img alt="PHP" src="https://img.shields.io/badge/PHP-%E2%89%A5%208.3-777BB4?logo=php&logoColor=white">
  <img alt="Laravel" src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white">
  <img alt="MySQL" src="https://img.shields.io/badge/MySQL%20%2F%20MariaDB-wajib-4479A1?logo=mysql&logoColor=white">
  <img alt="Tema" src="https://img.shields.io/badge/Tema-Sneat%20(Bootstrap%205)-696cff">
</p>

---

## Daftar Isi

1. [Fitur](#fitur)
2. [Alur Utama](#alur-utama)
3. [Prasyarat](#prasyarat)
4. [Instalasi (Tutorial)](#instalasi-tutorial)
5. [Akun Demo & Skenario Uji](#akun-demo--skenario-uji)
6. [Mengaktifkan Login Google](#mengaktifkan-login-google)
7. [Konfigurasi `.env`](#konfigurasi-env)
8. [Aturan Bisnis Penting](#aturan-bisnis-penting)
9. [Struktur Proyek](#struktur-proyek)
10. [Perintah Berguna](#perintah-berguna)
11. [Panduan Deploy ke Server](#panduan-deploy-ke-server)
12. [Troubleshooting](#troubleshooting)
13. [Catatan Keamanan](#catatan-keamanan)
14. [Kredit & Lisensi](#kredit--lisensi)

---

## Fitur

### Peran Pengguna

| Peran | Akun | Fokus |
|---|---|---|
| **ASN** | Akun kepegawaian | Belajar, presensi, tes, evaluasi, sertifikat, mengusulkan ide KRENOVA |
| **Umum** | Gmail (login dengan Google) | Mengikuti pelatihan yang terbuka untuk umum dan pustaka yang ditandai terbuka |
| **Admin OPD** | Akun kepegawaian | Mengelola pelatihan milik OPD-nya: peserta, presensi, soal, materi, hasil |
| **Superadmin** (BKPSDM, PIC) | Akun kepegawaian | Semua pelatihan, master data, kurasi KRENOVA |
| **Kepala OPD** | Akun kepegawaian | ACC TTE sertifikat pelatihan OPD-nya |

### Modul

| Modul | Isi |
|---|---|
| **Katalog Pelatihan** | Pembelajaran **mandiri**, **webinar/sosialisasi**, **pelatihan teknis** (mis. DAIS), klasikal, blended |
| **Kelas Umum & Khusus** | Kelas Khusus memakai **kuota** dan **passcode**; verifikasi pendaftar opsional |
| **Klasifikasi Materi** | Kategori Materi, **Tujuan Nasional**, **Visi-Misi Daerah**, Perangkat Daerah — untuk pencarian dan pelaporan (mis. "Pemerintahan Digital") |
| **Materi Pembelajaran** | PDF (privat), video YouTube/Vimeo, tautan, teks; penanda selesai per peserta |
| **Presensi** | Sesi per pertemuan, kode presensi mandiri, rekap manual, ekspor CSV |
| **Pretest / Posttest** | Pilihan ganda, bank soal (impor CSV), acak soal, durasi, batas percobaan, KKM |
| **Evaluasi Penyelenggaraan** | Rating materi, narasumber, penyelenggaraan + saran |
| **Sertifikat** | Diajukan admin → **ACC TTE Kepala OPD** → nomor otomatis + **QR verifikasi** → PDF |
| **Pustaka** | Arsip hasil pelatihan (prajabatan, kepemimpinan, teknis), modul, regulasi, kajian |
| **KRENOVA** | Ide inovasi dari pustaka, dikurasi BAPPERIDA dengan riwayat status |
| **Dashboard** | Per peran; Superadmin mendapat sebaran materi menurut klasifikasi |
| **Master Data** | CRUD Kategori, Tujuan Nasional, Visi-Misi, OPD (+ sinkron pegawai) |

---

## Alur Utama

```mermaid
flowchart LR
    A[Admin membuat pelatihan] --> B[Peserta mendaftar<br/>kuota / passcode]
    B --> C{Perlu verifikasi?}
    C -- ya --> D[Admin menerima / menolak]
    C -- tidak --> E
    D --> E[Belajar: materi, presensi,<br/>pretest, posttest]
    E --> F[Evaluasi penyelenggaraan]
    F --> G{Lulus?}
    G -- ya --> H[Admin ajukan sertifikat]
    H --> I[Kepala OPD ACC TTE]
    I --> J[Sertifikat PDF + QR]
    G -- tidak --> K[Tidak Lulus]
    J --> L[Arsip ke Pustaka]
    L --> M[Ide KRENOVA<br/>dikurasi BAPPERIDA]
```

---

## Prasyarat

| Kebutuhan | Versi / Catatan |
|---|---|
| PHP | **8.3+** dengan ekstensi `mbstring`, `xml`, `curl`, `zip`, `pdo_mysql`, **`gd`** (QR sertifikat), `fileinfo` |
| Composer | 2.x |
| Database | **MySQL 8 / MariaDB 10.6+** — *wajib*; beberapa query memakai fungsi MySQL (`FIELD`, `DATE_FORMAT`), **SQLite tidak didukung** |
| Web server | Apache / Nginx (document root ke `public/`), atau `php artisan serve` untuk dev |
| Node.js | **Tidak diperlukan** — aset tema Sneat sudah tersedia statis di `public/sneat` |

---

## Instalasi (Tutorial)

### 1. Ambil kode

```bash
git clone <url-repositori> sidik
cd sidik
```

### 2. Pasang dependensi PHP

```bash
composer install
composer require dompdf/dompdf endroid/qr-code   # pembuatan PDF sertifikat & QR
```

### 3. Siapkan file lingkungan

```bash
cp .env.example .env        # Windows PowerShell: copy .env.example .env
php artisan key:generate
```

### 4. Buat database MySQL

```sql
CREATE DATABASE sidik CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Lalu ubah bagian berikut di `.env`:

```dotenv
APP_NAME=SiDiK
APP_URL=http://127.0.0.1:8000     # dipakai pada URL QR sertifikat — harus benar
APP_LOCALE=id
APP_TIMEZONE=Asia/Jakarta         # menentukan jendela waktu presensi & tes

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sidik
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Migrasi database + data awal

```bash
php artisan migrate --seed
```

Perintah ini membuat tabel, OPD, kategori materi, Tujuan Nasional, akun dasar,
**dan data uji lengkap** (hanya di lingkungan non-production, lihat [Akun Demo](#akun-demo--skenario-uji)).

> Ingin mengulang dari nol? `php artisan migrate:fresh --seed`

### 6. Tautkan penyimpanan publik

```bash
php artisan storage:link
```

Diperlukan agar poster pelatihan tampil. Dokumen materi, pustaka, dan PDF **tidak** publik — disajikan lewat aplikasi dengan pengecekan hak akses.

### 7. Jalankan

```bash
php artisan serve
```

Buka <http://127.0.0.1:8000> dan masuk dengan salah satu akun demo di bawah.

---

## Akun Demo & Skenario Uji

Semua kata sandi: **`password123`** (kecuali peserta umum). Login pegawai memakai NIP atau email.

| Peran | NIP | Email |
|---|---|---|
| Superadmin | — | `superadmin@sidik.kulonprogokab.go.id` |
| Kepala OPD BKPSDM | — | `kepala.bkpsdm@kulonprogokab.go.id` |
| Admin OPD Diskominfo | — | `admin.kominfo@kulonprogokab.go.id` |
| Kepala OPD Diskominfo | `197008081996031002` | `kepala.kominfo@kulonprogokab.go.id` |
| Admin BAPPERIDA (kurator KRENOVA) | `198707072012011004` | `admin.bapperida@kulonprogokab.go.id` |
| ASN: Dian | — | `dian.puspitasari@kulonprogokab.go.id` |
| ASN: Budi, Sari, Agus, Rina, Joko | lihat tabel yang dicetak seeder | `budi.santoso@…`, `sari.wulandari@…`, `agus.prasetyo@…`, `rina.kusuma@…`, `joko.widodo.demo@…` |
| Umum (demo) | — | `umum1@gmail.com`, `umum2@gmail.com` — di lingkungan `local` masuk lewat tombol **Mode pengembangan** pada halaman login (tanpa Google) |

> Daftar lengkap NIP dicetak di terminal saat seeder dijalankan.

### Skenario yang siap dicoba

| # | Skenario | Masuk sebagai | Yang diuji |
|---|---|---|---|
| 1 | **Pengantar SPBE** (mandiri) | Budi → Superadmin → Kepala BKPSDM | Budi sudah *Lulus*; admin menekan **Ajukan Sertifikat** di tab **Hasil**, Kepala meng-ACC |
| 2 | **Webinar Manajemen ASN** | Dian / Agus | Presensi mandiri dengan kode **`WEB123`**; rekap manual oleh admin |
| 3 | **Pelatihan Teknis DAIS** (Khusus) | Dian | Daftar dengan passcode **`DAIS2026`**, uji kuota 5 |
| 3b | Verifikasi pendaftar | Admin Diskominfo | Terima/tolak 3 pendaftar yang menunggu (massal & satuan) |
| 4 | **PKP Angkatan I** (selesai) | Dian | Sertifikat sudah terbit; pindai QR → halaman verifikasi |
| 4b | Peserta *Tidak Lulus* | Joko | Percobaan posttest habis |
| 5 | **Pustaka & KRENOVA** | Admin BAPPERIDA | Kurasi ide: Diusulkan → Dikurasi → **Masuk KRENOVA** |

> Data **Visi-Misi** pada seeder bertanda `[CONTOH]`. Ganti dengan isi RPJMD resmi lewat
> **Master Data → Visi-Misi Daerah**.

---

## Mengaktifkan Login Google

Peserta umum masuk dengan tombol **Masuk dengan Google** (OAuth 2.0 lewat `accounts.google.com`).

1. Buka [Google Cloud Console](https://console.cloud.google.com/) → pilih/buat proyek → **APIs & Services → OAuth consent screen**
   (tipe *External*, isi nama aplikasi, email dukungan, dan domain bila ada).
2. **Credentials → Create credentials → OAuth client ID → Web application**.
3. Pada **Authorized redirect URIs** isi persis:
   ```
   http://127.0.0.1:8000/auth/google/callback        # lokal
   https://domain-anda/auth/google/callback          # production
   ```
4. Salin *Client ID* dan *Client secret* ke `.env`:
   ```dotenv
   GOOGLE_CLIENT_ID=xxxxxxxx.apps.googleusercontent.com
   GOOGLE_CLIENT_SECRET=xxxxxxxx
   ```
5. `php artisan config:clear`, lalu coba dari halaman login.

Aturan yang diterapkan aplikasi:

- Hanya alamat **`@gmail.com`** dengan email **terverifikasi** oleh Google.
- Akun baru otomatis berperan **Umum**.
- Email yang sudah terdaftar sebagai **akun kepegawaian** (ASN/Admin/Kepala/Superadmin) **ditolak** di jalur Google, sehingga tidak ada pengambilalihan akun lewat kesamaan email.
- Selama aplikasi *Testing* di Google, tambahkan akun uji di **Test users**; untuk umum, publikasikan aplikasi (*In production*).

---

## Konfigurasi `.env`

| Variabel | Default | Fungsi |
|---|---|---|
| `APP_URL` | `http://localhost:8000` | Dasar URL QR verifikasi sertifikat |
| `APP_TIMEZONE` | `Asia/Jakarta` | Zona waktu presensi/tes |
| `SIDIK_NOMOR_SERTIFIKAT` | `800/{seq}/{opd}/{tahun}` | Format nomor sertifikat (`{seq}` urut per OPD per tahun) |
| `SIDIK_KRENOVA_OPD` | `BAPPERIDA` | Singkatan OPD yang berwenang mengurasi ide KRENOVA |
| `OPD_SYNC_TOKEN` | — | Token bearer API sinkron pegawai OPD |
| `OPD_SYNC_TIMEOUT` | `15` | Batas waktu sinkron (detik) |
| `OPD_SYNC_ALLOW_MOCK` | `true` | Data tiruan bila endpoint belum siap — **set `false` di production** |
| `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` | — | Kredensial OAuth untuk login peserta umum (lihat [Mengaktifkan Login Google](#mengaktifkan-login-google)) |

---

## Aturan Bisnis Penting

- **Pendaftaran**: hanya saat status pelatihan *Dibuka/Berlangsung*; target peserta ASN/Umum/Semua dicek; kuota dijaga dengan *row lock* (tidak bisa terlampaui pendaftaran bersamaan); kelas Khusus wajib passcode.
- **Presensi mandiri**: sesi harus dibuka admin, pada tanggal sesi, dan dalam rentang jam bila diatur; kode sesi dicek.
- **Tes**: Pretest 1 kali; Posttest sampai batas percobaan; nilai terbaik dipakai; kunci jawaban tidak dikirim ke browser; batas waktu ditegakkan di server.
- **Lulus** bila: nilai Posttest ≥ KKM (jika ada Posttest) **dan** kehadiran ≥ minimum (jika ada sesi) **dan** evaluasi terisi. **Tidak Lulus** bila percobaan Posttest habis dan nilai < KKM.
- **Sertifikat**: hanya untuk peserta *Lulus*; Kepala OPD hanya dapat menandatangani pengajuan OPD-nya; nomor diterbitkan saat ditandatangani.
- **Akses pustaka**: pegawai melihat semua; peserta umum hanya arsip bertanda *terbuka untuk umum*.

---

## Struktur Proyek

```
app/
├── Http/Controllers/
│   ├── Kompetensi/     # katalog, ruang belajar, tes, materi, evaluasi, sertifikat peserta
│   ├── Kelola/         # peserta, presensi, soal, materi, hasil (Admin OPD / Superadmin)
│   ├── KepalaOpd/      # ACC TTE
│   ├── Pustaka/        # pustaka & KRENOVA
│   └── Master/         # CRUD referensi (Superadmin)
├── Models/
├── Services/           # PendaftaranService, TesService, KelulusanService,
│                       # VerifikasiPesertaService, SertifikatService, SertifikatPdfService
└── Support/HtmlBersih.php   # sanitizer HTML untuk konten editor
config/sidik.php        # format nomor sertifikat, OPD kurator KRENOVA
database/
├── migrations/
└── seeders/            # DatabaseSeeder, ReferensiKlasifikasiSeeder, DemoDataSeeder
resources/views/        # layouts/app (Sneat), dashboard, kelola, kompetensi, pustaka, master, ...
public/sneat/assets/    # aset tema Sneat
```

---

## Perintah Berguna

```bash
php artisan migrate:fresh --seed          # ulang database + data uji
php artisan db:seed --class=DemoDataSeeder # tambah ulang data uji saja
php artisan route:list --except-vendor     # daftar rute
php artisan optimize:clear                 # bersihkan cache config/route/view
php artisan test                           # jalankan tes
./vendor/bin/pint                          # rapikan gaya kode
```

---

## Panduan Deploy ke Server

1. Arahkan *document root* web server ke folder `public/`.
2. Isi `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domain-anda`, kredensial DB, `OPD_SYNC_ALLOW_MOCK=false`.
3. Jalankan:
   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan migrate --force
   php artisan storage:link
   php artisan config:cache && php artisan route:cache && php artisan view:cache
   ```
   > Pada production, `DemoDataSeeder` **tidak** dijalankan. Untuk data awal, jalankan
   > `php artisan db:seed --class=OpdSeeder` dan `--class=ReferensiKlasifikasiSeeder`, lalu buat akun Superadmin.
4. Beri izin tulis untuk `storage/` dan `bootstrap/cache/` kepada user web server.
5. Jadwalkan **backup** database dan folder `storage/app` (berisi materi, pustaka).
6. Ganti kata sandi akun bawaan dan pastikan `.env` tidak ikut ke repositori.

---

## Troubleshooting

| Gejala | Penyebab & solusi |
|---|---|
| `SQLSTATE … FIELD does not exist` / `DATE_FORMAT` | Database bukan MySQL/MariaDB. Gunakan MySQL (`DB_CONNECTION=mysql`). |
| `Class "Dompdf\Dompdf" not found` | Jalankan `composer require dompdf/dompdf endroid/qr-code`. |
| Sertifikat PDF tanpa QR / error QR | Aktifkan ekstensi PHP `gd`, atau biarkan fallback SVG berjalan. |
| Poster pelatihan tidak muncul | Jalankan `php artisan storage:link`. |
| Presensi/tes "belum dibuka" padahal sudah | Periksa `APP_TIMEZONE=Asia/Jakarta` lalu `php artisan config:clear`. |
| Tautan QR mengarah ke `localhost` | Perbaiki `APP_URL` di `.env`. |
| Login Google: `redirect_uri_mismatch` | URI callback di Google Cloud harus persis sama dengan `APP_URL` + `/auth/google/callback`. |
| Login Google: "belum dikonfigurasi" | Isi `GOOGLE_CLIENT_ID` & `GOOGLE_CLIENT_SECRET`, lalu `php artisan config:clear`. |
| Tampilan tanpa gaya / ikon hilang | Pastikan folder `public/sneat/assets` ada dan `APP_URL`/web root benar. |
| Perubahan `.env` tidak berlaku | `php artisan config:clear` (atau `optimize:clear`). |

---

## Catatan Keamanan

> ✅ Login peserta umum memakai **Google OAuth** (email Gmail terverifikasi). Jalur lama yang hanya
> memeriksa akhiran `@gmail.com` sudah dihapus. Tombol **Mode pengembangan** pada halaman login hanya
> muncul bila `APP_ENV=local` **dan** `APP_DEBUG=true` — pastikan keduanya tidak aktif di server publik.

Lainnya:

- Persetujuan sertifikat saat ini berupa **persetujuan elektronik internal + QR verifikasi**,
  **bukan** tanda tangan elektronik tersertifikasi (BSrE). Konfirmasikan kebutuhan hukumnya.
- Jangan commit `.env` dan jangan bagikan kredensial database.
- Aktifkan HTTPS di production.

---

## Kredit & Lisensi

- Dibangun dengan [Laravel](https://laravel.com) (MIT).
- Tema antarmuka: [Sneat Bootstrap HTML Admin Template (Free)](https://themeselection.com/item/sneat-free-bootstrap-html-admin-template/) (MIT).
- PDF: [dompdf](https://github.com/dompdf/dompdf); QR: [endroid/qr-code](https://github.com/endroid/qr-code).

Hak cipta aplikasi © BKPSDM Kabupaten Kulon Progo. Tentukan lisensi distribusi sesuai kebijakan instansi.
