# Integrasi Sneat pada SIDIK

- Template: Sneat Bootstrap Admin Template Free v3.0.0.
- Asset disalin ke `public/sneat/assets`.
- Layout internal: `resources/views/layouts/app.blade.php`.
- Sidebar role-aware: `resources/views/layouts/sidebar.blade.php`.
- Navbar: `resources/views/layouts/navbar.blade.php`.
- Halaman publik (`beranda`) dan autentikasi (`auth/login`) sengaja tidak diubah karena menggunakan layout tersendiri.
- View fitur yang sudah ada tetap dipertahankan dan tetap mewarisi `layouts.app`.

Catatan: rute menu yang belum tersedia tetap ditampilkan sebagai placeholder `#` seperti perilaku sebelumnya; implementasi modulnya dilakukan pada tahap berikutnya.
