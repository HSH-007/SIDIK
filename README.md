<div align="center">

# SIDIK — Sistem Informasi Diklat
**Badan Kepegawaian dan Pengembangan Sumber Daya Manusia (BKPSDM) Kabupaten Kulon Progo**

Sistem manajemen katalog pelatihan & webinar, pendaftaran peserta, verifikasi & kelulusan, penjadwalan sesi, serta pemantauan sertifikat dan Tanda Tangan Elektronik (TTE) pengembangan kompetensi ASN.

![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=flat-square&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![TinyMCE](https://img.shields.io/badge/TinyMCE-8-1976D2?style=flat-square)
![Theme](https://img.shields.io/badge/Accent-%239332a8-9332a8?style=flat-square)

</div>

---

## Daftar Isi
- [Gambaran Umum](#gambaran-umum)
- [Alur Bisnis & Peran Pengguna](#alur-bisnis--peran-pengguna)
- [Fitur Utama](#fitur-utama)
- [Tech Stack](#tech-stack)
- [Panduan Instalasi Lokal](#panduan-instalasi-lokal)
- [Struktur Proyek](#struktur-proyek)
- [Troubleshooting Umum](#troubleshooting-umum)
- [Catatan Keamanan & Operasional](#catatan-keamanan--operasional)

---

## Gambaran Umum

**SIDIK** membantu pengelolaan program pengembangan kompetensi aparatur di **BKPSDM Kabupaten Kulon Progo** agar lebih terpusat, terdokumentasi, dan mudah dipantau lintas peran. Aplikasi ini mencakup pengelolaan katalog kegiatan, alur pendaftaran hingga kelulusan, serta rekapitulasi sertifikat dan Jam Pelajaran (JP).

---

## Alur Bisnis & Peran Pengguna

```text
[Katalog Diklat/Webinar] 
        │
        ▼
[Pendaftaran Peserta (ASN / Umum)] ──▶ [Menunggu Verifikasi] ──▶ [Diterima]
                                                                      │
                                                                      ▼
[Sertifikat & TTE] ◀── [Pengajuan Sertifikat] ◀── [Lulus / Tidak Lulus]
