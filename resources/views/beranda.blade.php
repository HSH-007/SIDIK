<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIDIK — Kulon Progo Corporate University | BKPSDM Kab. Kulon Progo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        :root {
            --kp-plum: #3b1c71;
            --kp-plum-dark: #25104b;
            --kp-indigo: #5b21b6;
            --kp-gold: #d98218;
            --kp-gold-light: #fef3c7;
            --kp-soft: #f6f3fc;
            --kp-text: #334155;
        }

        body {
            font-family: "Public Sans", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: var(--kp-text);
            background-color: #ffffff;
        }

        .navbar-public {
            background-color: #ffffff;
            border-bottom: 1px solid #ede9f7;
        }

        .navbar-public .nav-link {
            color: #1e1b4b;
            font-weight: 600;
            font-size: 0.92rem;
            padding: 0.5rem 0.85rem;
        }

        .navbar-public .nav-link:hover,
        .navbar-public .nav-link.active {
            color: var(--kp-indigo);
        }

        .search-pill {
            border: 1.5px solid #dfd8f3;
            border-radius: 999px;
            background: #faf9fe;
            padding: 0.2rem 0.25rem 0.2rem 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .search-pill select,
        .search-pill input {
            border: none;
            background: transparent;
            font-size: 0.85rem;
            outline: none;
            box-shadow: none !important;
        }

        .btn-search-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--kp-indigo);
            color: #fff;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-search-circle:hover {
            background: var(--kp-plum);
            color: #fff;
        }

        .btn-kp-primary {
            background: linear-gradient(135deg, var(--kp-plum) 0%, var(--kp-indigo) 100%);
            border: none;
            color: #fff;
            font-weight: 600;
            border-radius: 999px;
            padding: 0.65rem 1.45rem;
        }

        .btn-kp-primary:hover {
            background: linear-gradient(135deg, var(--kp-plum-dark) 0%, var(--kp-plum) 100%);
            color: #fff;
        }

        .btn-kp-gold {
            background-color: var(--kp-gold);
            border: none;
            color: #fff;
            font-weight: 600;
            border-radius: 999px;
            padding: 0.65rem 1.35rem;
        }

        .btn-kp-gold:hover {
            background-color: #b86b11;
            color: #fff;
        }

        .hero-corpu {
            background: radial-gradient(circle at 85% 20%, rgba(217, 130, 24, 0.14) 0%, transparent 45%),
                        linear-gradient(135deg, #f7f4fd 0%, #ffffff 58%, #fffaf2 100%);
            border-bottom: 1px solid #ede9f7;
            position: relative;
            overflow: hidden;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            background-color: #efe9fb;
            color: var(--kp-plum);
            font-weight: 700;
            font-size: 0.78rem;
            padding: 0.38rem 0.9rem;
            border-radius: 999px;
            border: 1px solid #dfd3f8;
        }

        .hero-visual-card {
            background: linear-gradient(160deg, var(--kp-plum) 0%, var(--kp-indigo) 100%);
            color: #fff;
            border-radius: 1.5rem;
            padding: 2rem;
            box-shadow: 0 22px 45px rgba(59, 28, 113, 0.18);
            position: relative;
        }

        .gold-accent-bar {
            width: 56px;
            height: 4px;
            border-radius: 999px;
            background: var(--kp-gold);
        }

        .training-card {
            border: 1px solid #ece8f6;
            border-radius: 0.9rem;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 8px 22px rgba(59, 28, 113, 0.05);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .training-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 30px rgba(59, 28, 113, 0.11);
        }

        .training-thumb {
            position: relative;
            aspect-ratio: 4 / 5;
            width: 100%;
            background: var(--kp-soft);
            overflow: hidden;
        }

        .training-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
        }

        .pillar-card {
            border: 1px solid #ece8f6;
            border-radius: 1rem;
            padding: 1.5rem;
            background: #fff;
            height: 100%;
            transition: border-color 0.18s ease;
        }

        .pillar-card:hover {
            border-color: var(--kp-gold);
        }

        .pillar-icon {
            width: 48px;
            height: 48px;
            border-radius: 0.85rem;
            background: var(--kp-soft);
            color: var(--kp-indigo);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.45rem;
        }

        footer.footer-kp {
            background: var(--kp-plum-dark);
            color: rgba(255, 255, 255, 0.82);
        }
    </style>
</head>
<body>

{{-- Navbar Utama (Tanpa Topbar Ungu Gelap) --}}
<nav class="navbar navbar-expand-lg navbar-public sticky-top py-2">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('beranda') }}">
            <img src="{{ asset('images/logo-bkpsdm.jpg') }}"
                 alt="Logo BKPSDM Kulon Progo"
                 class="rounded-3 border p-1 bg-white"
                 style="width: 44px; height: 44px; object-fit: contain;">
            <div class="lh-1">
                <div class="fw-bold fs-5" style="color: var(--kp-plum);">SIDIK</div>
                <div class="text-muted" style="font-size: 0.72rem; font-weight: 600;">KULON PROGO CORPU</div>
            </div>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="publicNavbar">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('beranda') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#katalog-pelatihan">Pelatihan &amp; Webinar</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#pilar-layanan">Pustaka &amp; KRENOVA</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#alur-akses">Panduan Akses</a>
                </li>
            </ul>

            <form action="{{ route('beranda') }}#katalog-pelatihan" method="GET" class="search-pill me-lg-3 my-2 my-lg-0">
                <select name="category_id" aria-label="Kategori">
                    <option value="">Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                <span class="text-muted">|</span>
                <input type="text"
                       name="q"
                       value="{{ request('q') }}"
                       placeholder="Cari pelatihan...">
                <button type="submit" class="btn-search-circle" aria-label="Cari">
                    <i class='bx bx-search'></i>
                </button>
            </form>

            <div class="d-flex align-items-center gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-kp-primary btn-sm px-3 py-2">
                        <i class='bx bx-grid-alt me-1'></i> Masuk Portal
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-kp-primary btn-sm px-3 py-2">
                        <i class='bx bx-user me-1'></i> Masuk / Login
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

{{-- Hero Section --}}
<section class="hero-corpu py-5">
    <div class="container py-lg-3">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-7">
                <div class="hero-badge mb-3">
                    <i class='bx bxs-award text-warning'></i>
                    <span>BKPSDM Kabupaten Kulon Progo</span>
                </div>

                <h1 class="display-5 fw-bold mb-3" style="color: var(--kp-plum); line-height: 1.18;">
                    Kulon Progo <span style="color: var(--kp-gold);">Corporate University</span>
                </h1>

                <p class="lead fs-6 text-secondary mb-4" style="max-width: 600px;">
                    Belajar kapan saja, di mana saja. Platform terintegrasi pengembangan kompetensi ASN dan masyarakat umum Kabupaten Kulon Progo melalui pelatihan, webinar, repositori Pustaka, dan inovasi KRENOVA.
                </p>

                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="#katalog-pelatihan" class="btn btn-kp-primary">
                        Jelajahi Pelatihan <i class='bx bx-right-arrow-alt ms-1'></i>
                    </a>
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-kp-gold">
                            <i class='bx bx-log-in-circle me-1'></i> Login ASN / Peserta Umum
                        </a>
                    @else
                        <a href="{{ route('kompetensi.katalog.index') }}" class="btn btn-kp-gold">
                            <i class='bx bx-book-open me-1'></i> Buka Katalog Lengkap
                        </a>
                    @endguest
                </div>

                <div class="row g-3 pt-2" style="max-width: 520px;">
                    <div class="col-4">
                        <div class="p-3 rounded-3 bg-white border">
                            <div class="fw-bold fs-4" style="color: var(--kp-plum);">{{ $stats['pelatihan'] }}</div>
                            <div class="small text-muted">Program Pelatihan</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 rounded-3 bg-white border">
                            <div class="fw-bold fs-4" style="color: var(--kp-indigo);">{{ $stats['pustaka'] }}</div>
                            <div class="small text-muted">Koleksi Pustaka</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 rounded-3 bg-white border">
                            <div class="fw-bold fs-4" style="color: var(--kp-gold);">{{ $stats['krenova'] }}</div>
                            <div class="small text-muted">Inovasi KRENOVA</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="hero-visual-card">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge rounded-pill px-3 py-2" style="background: rgba(217, 130, 24, 0.25); color: #fde68a;">
                            Akses Dua Jalur
                        </span>
                        <i class='bx bx-certification fs-2 text-warning'></i>
                    </div>

                    <h2 class="h4 fw-bold mb-2">ASN Unggul &amp; Masyarakat Adaptif</h2>
                    <div class="gold-accent-bar mb-3"></div>
                    <p class="small text-white-75 mb-4">
                        Satu portal untuk pendaftaran webinar &amp; diklat, presensi, evaluasi pembelajaran, penerbitan sertifikat bertanda tangan elektronik (TTE), serta berbagi pengetahuan daerah.
                    </p>

                    <div class="bg-white bg-opacity-10 rounded-3 p-3 mb-3">
                        <div class="fw-semibold small text-warning mb-1">
                            <i class='bx bx-id-card me-1'></i> Jalur Akun Kepegawaian
                        </div>
                        <div class="small text-white-75">
                            ASN, Admin OPD, Kepala OPD, dan Superadmin BKPSDM menggunakan NIP atau Email Kepegawaian.
                        </div>
                    </div>

                    <div class="bg-white bg-opacity-10 rounded-3 p-3">
                        <div class="fw-semibold small text-warning mb-1">
                            <i class='bx bxl-gmail me-1'></i> Jalur Peserta Umum
                        </div>
                        <div class="small text-white-75">
                            Peserta eksternal dapat masuk langsung menggunakan alamat <strong>@gmail.com</strong> aktif untuk mengikuti kelas terbuka.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Katalog Pelatihan & Webinar Publik --}}
<section id="katalog-pelatihan" class="py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="text-uppercase small fw-bold" style="color: var(--kp-gold); letter-spacing: 0.06em;">
                    Katalog Kompetensi
                </span>
                <h2 class="h3 fw-bold mb-1" style="color: var(--kp-plum);">Webinar &amp; Pelatihan Terbaru</h2>
                <p class="text-muted small mb-0">Pilih program pengembangan kompetensi untuk melihat detail materi, jadwal, dan pendaftaran.</p>
            </div>

            <a href="{{ route('kompetensi.katalog.index') }}" class="btn btn-outline-primary rounded-pill btn-sm px-3 fw-semibold"
               style="border-color: var(--kp-indigo); color: var(--kp-indigo);">
                Lihat Semua Katalog <i class='bx bx-right-arrow-alt ms-1'></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse ($trainings as $item)
                @php
                    $statusText = $item->status ?? 'Aktif';
                    $badgeBg = match (strtolower($statusText)) {
                        'belum dimulai', 'upcoming' => '#dc2626',
                        'berjalan', 'aktif' => '#2563eb',
                        default => '#16a34a',
                    };
                    $posterUrl = !empty($item->poster_url)
                        ? asset($item->poster_url)
                        : asset('images/logo-bkpsdm.jpg');
                    $plainDesc = trim(preg_replace('/\s+/', ' ', strip_tags($item->deskripsi ?? '')));
                @endphp

                <div class="col-sm-6 col-lg-3">
                    <div class="training-card h-100 d-flex flex-column">
                        <div class="training-thumb">
                            <span class="position-absolute top-0 start-0 m-2 badge"
                                  style="background-color: {{ $badgeBg }};">
                                {{ $statusText }}
                            </span>
                            <img src="{{ $posterUrl }}" alt="{{ $item->judul }}">
                        </div>

                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <div class="mb-2">
                                <span class="badge rounded-pill" style="background: #efe9fb; color: var(--kp-plum);">
                                    {{ $item->jenis_pelatihan ?? 'Online' }}
                                </span>
                                @if (!empty($item->total_jp))
                                    <span class="badge rounded-pill" style="background: var(--kp-gold-light); color: #92400e;">
                                        {{ $item->total_jp }} JP
                                    </span>
                                @endif
                            </div>

                            <h3 class="h6 fw-bold mb-2" style="color: #1e1b4b; line-height: 1.38;">
                                {{ $item->judul }}
                            </h3>

                            <p class="small text-muted mb-3"
                               style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ $plainDesc }}
                            </p>

                            <div class="mt-auto pt-2 border-top">
                                <div class="small text-muted mb-2" style="font-size: 0.76rem;">
                                    <i class='bx bx-calendar me-1'></i>
                                    {{ $item->tanggal_mulai ?? 'Jadwal Tersedia' }}
                                </div>

                                <a href="{{ route('kompetensi.katalog.show', $item->id) }}"
                                   class="btn btn-sm w-100 fw-semibold text-white rounded-3"
                                   style="background-color: var(--kp-gold);">
                                    <i class='bx bx-detail me-1'></i> Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="p-5 text-center rounded-4 border bg-light">
                        <i class='bx bx-calendar-event fs-1 mb-2' style="color: var(--kp-indigo);"></i>
                        <div class="fw-semibold" style="color: var(--kp-plum);">Belum ada pelatihan yang ditampilkan.</div>
                        <div class="small text-muted">Silakan masuk ke portal untuk melihat jadwal atau mengelola data pelatihan.</div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- Pilar Layanan --}}
<section id="pilar-layanan" class="py-5" style="background-color: var(--kp-soft);">
    <div class="container">
        <div class="text-center mb-4">
            <span class="text-uppercase small fw-bold" style="color: var(--kp-gold); letter-spacing: 0.06em;">
                Ekosistem Pembelajaran
            </span>
            <h2 class="h3 fw-bold" style="color: var(--kp-plum);">Layanan Terpadu SIDIK Kulon Progo</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="pillar-card">
                    <div class="pillar-icon mb-3"><i class='bx bx-laptop'></i></div>
                    <h3 class="h5 fw-bold" style="color: var(--kp-plum);">Ruang Belajar &amp; Webinar</h3>
                    <p class="small text-muted mb-3">
                        Akses materi pelatihan, jadwal tatap muka maupun Zoom hybrid, presensi digital, serta evaluasi pascapelatihan.
                    </p>
                    <a href="{{ route('kompetensi.ruang-belajar.index') }}" class="small fw-semibold text-decoration-none" style="color: var(--kp-indigo);">
                        Masuk Ruang Belajar <i class='bx bx-right-arrow-alt'></i>
                    </a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="pillar-card">
                    <div class="pillar-icon mb-3"><i class='bx bx-library'></i></div>
                    <h3 class="h5 fw-bold" style="color: var(--kp-plum);">Pustaka Pengetahuan</h3>
                    <p class="small text-muted mb-3">
                        Repositori modul ajar, panduan kebijakan, ringkasan pembelajaran, dan praktik baik perangkat daerah Kabupaten Kulon Progo.
                    </p>
                    <a href="{{ route('pustaka.index') }}" class="small fw-semibold text-decoration-none" style="color: var(--kp-indigo);">
                        Jelajahi Pustaka <i class='bx bx-right-arrow-alt'></i>
                    </a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="pillar-card">
                    <div class="pillar-icon mb-3" style="color: var(--kp-gold);"><i class='bx bx-bulb'></i></div>
                    <h3 class="h5 fw-bold" style="color: var(--kp-plum);">Galeri Inovasi KRENOVA</h3>
                    <p class="small text-muted mb-3">
                        Wadah publikasi gagasan kreativitas dan inovasi ASN maupun masyarakat untuk peningkatan kualitas pelayanan publik.
                    </p>
                    <a href="https://inovasiku.mgsilabs.com/public/ZnJvbnQ6Mw==#"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="small fw-semibold text-decoration-none"
                       style="color: var(--kp-indigo);">
                        Lihat Inovasi KRENOVA <i class='bx bx-link-external'></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Alur Akses Singkat --}}
<section id="alur-akses" class="py-5">
    <div class="container">
        <div class="p-4 p-lg-5 rounded-4 text-white d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4"
             style="background: linear-gradient(135deg, var(--kp-plum) 0%, var(--kp-indigo) 100%);">
            <div>
                <h2 class="h4 fw-bold mb-2">Siap Meningkatkan Kompetensi Bersama SIDIK?</h2>
                <p class="small text-white-75 mb-0">
                    Gunakan akun kepegawaian Anda atau masuk menggunakan Gmail aktif untuk mendaftar pelatihan dan mengunduh sertifikat.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('login') }}" class="btn btn-kp-gold px-4">
                    <i class='bx bx-log-in me-1'></i> Masuk Sekarang
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Footer --}}
<footer class="footer-kp py-4">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small">
        <div>
            <strong>SIDIK</strong> &mdash; Badan Kepegawaian dan Pengembangan Sumber Daya Manusia Kabupaten Kulon Progo
        </div>
        <div class="text-white-50">
            &copy; {{ date('Y') }} Pemerintah Kabupaten Kulon Progo
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>