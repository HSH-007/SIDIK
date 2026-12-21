<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIDIK — Kulon Progo Corporate University | BKPSDM Kab. Kulon Progo</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/fonts/iconify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/css/core.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat/assets/css/demo.css') }}">
    <style>
        :root {
            --kp-plum: #4b4de0;
            --kp-plum-dark: #3a3cc0;
            --kp-indigo: #696cff;
            --kp-gold: #ffab00;
            --kp-gold-light: #fef3c7;
            --kp-soft: #f5f5f9;
            --kp-text: #334155;
            --nav-h: 76px;            /* diperbarui otomatis oleh skrip sesuai tinggi navbar */
            --gap: 1.5rem;
        }

        html { scroll-behavior: smooth; scroll-snap-type: y proximity; }
        body { font-family: "Public Sans", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; color: var(--kp-text); background: #fff; }
        .text-white-75 { color: rgba(255, 255, 255, .82) !important; }

        /* ---- Navbar ---- */
        .navbar-public { background: #fff; border-bottom: 1px solid #e6e6ef; }
        .navbar-public .nav-link { color: #1e1b4b; font-weight: 600; font-size: .92rem; padding: .5rem .85rem; }
        .navbar-public .nav-link { white-space: nowrap; }
        .navbar-public .nav-link:hover, .navbar-public .nav-link.active { color: var(--kp-indigo); }
        .navbar-public .btn { white-space: nowrap; }
        @media (min-width: 992px) { .search-pill select { max-width: 100px; } .search-pill input { width: 105px; } .search-pill { margin-right: .5rem !important; } }
        @media (min-width: 992px) and (max-width: 1399.98px) { .navbar-public .nav-link { padding: .5rem .55rem; font-size: .88rem; } }
        .search-pill { border: 1.5px solid #dfd8f3; border-radius: 999px; background: #faf9fe; padding: .2rem .25rem .2rem .85rem; display: flex; align-items: center; gap: .4rem; }
        .search-pill select, .search-pill input { border: none; background: transparent; font-size: .85rem; outline: none; box-shadow: none !important; }
        .btn-search-circle { width: 34px; height: 34px; border-radius: 50%; background: var(--kp-indigo); color: #fff; border: none; display: inline-flex; align-items: center; justify-content: center; }
        .btn-search-circle:hover { background: var(--kp-plum); color: #fff; }
        .btn-kp-primary { background: linear-gradient(135deg, var(--kp-plum) 0%, var(--kp-indigo) 100%); border: none; color: #fff; font-weight: 600; border-radius: 999px; padding: .65rem 1.45rem; }
        .btn-kp-primary:hover { background: linear-gradient(135deg, var(--kp-plum-dark) 0%, var(--kp-plum) 100%); color: #fff; }
        .btn-kp-gold { background: var(--kp-gold); border: none; color: #fff; font-weight: 600; border-radius: 999px; padding: .65rem 1.35rem; }
        .btn-kp-gold:hover { background: #e69a00; color: #fff; }

        /* ---- Satu section = satu layar penuh ---- */
        .layar {
            min-height: calc(100vh - var(--nav-h));
            display: flex; flex-direction: column; justify-content: center;
            scroll-snap-align: start; scroll-margin-top: var(--nav-h);
            padding-top: 2rem; padding-bottom: 2rem;
        }
        .layar > .container { width: 100%; }
        .judul-seksi { color: var(--kp-plum); }

        /* ---- Hero ---- */
        .hero-corpu { background: radial-gradient(circle at 85% 20%, rgba(255, 171, 0, .14) 0%, transparent 45%), linear-gradient(135deg, #f4f4ff 0%, #fff 58%, #fffaf2 100%); border-bottom: 1px solid #ececf4; }
        .hero-badge { display: inline-flex; align-items: center; gap: .45rem; background: #ececff; color: var(--kp-plum); font-weight: 700; font-size: .78rem; padding: .38rem .9rem; border-radius: 999px; border: 1px solid #dcdcff; }
        .hero-visual-card { background: linear-gradient(160deg, var(--kp-plum) 0%, var(--kp-indigo) 100%); color: #fff; border-radius: 1.5rem; padding: 2rem; box-shadow: 0 22px 45px rgba(75, 77, 224, .22); }
        .hero-visual-card h2 { color: #fff; }
        .hero-visual-card .kotak { background: rgba(255, 255, 255, .14) !important; border: 1px solid rgba(255, 255, 255, .18); }
        .gold-accent-bar { width: 56px; height: 4px; border-radius: 999px; background: var(--kp-gold); }

        /* ---- Slider pelatihan: 4 kartu per layar, geser kiri-kanan bila lebih ---- */
        .slider-wrap { position: relative; }
        .slider { display: flex; gap: var(--gap); overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: none; padding: .35rem .15rem 1rem; -webkit-overflow-scrolling: touch; }
        .slider::-webkit-scrollbar { display: none; }
        .slider-item { flex: 0 0 calc((100% - 3 * var(--gap)) / 4); scroll-snap-align: start; min-width: 0; }
        @media (max-width: 991.98px) { .slider-item { flex-basis: calc((100% - var(--gap)) / 2); } }
        @media (max-width: 575.98px) { .slider-item { flex-basis: 86%; } }

        .slider-btn { position: absolute; top: 38%; transform: translateY(-50%); z-index: 3; width: 44px; height: 44px; border-radius: 50%; border: 1px solid #dcdcf0; background: #fff; color: var(--kp-plum); box-shadow: 0 6px 18px rgba(75, 77, 224, .18); display: none; align-items: center; justify-content: center; font-size: 1.4rem; }
        .slider-btn:hover { background: var(--kp-indigo); color: #fff; }
        .slider-btn.kiri { left: -18px; }
        .slider-btn.kanan { right: -18px; }
        .slider-wrap.bisa-geser .slider-btn { display: inline-flex; }
        .slider-btn[disabled] { opacity: .35; pointer-events: none; }

        .training-card { border: 1px solid #e6e6ef; border-radius: .9rem; overflow: hidden; background: #fff; box-shadow: 0 8px 22px rgba(75, 77, 224, .06); transition: transform .18s ease, box-shadow .18s ease; height: 100%; display: flex; flex-direction: column; }
        .training-card:hover { transform: translateY(-4px); box-shadow: 0 14px 30px rgba(75, 77, 224, .14); }
        .training-thumb { position: relative; aspect-ratio: 4 / 5; width: 100%; max-height: max(240px, calc(100vh - var(--nav-h) - 360px)); background: var(--kp-soft); overflow: hidden; }
        .training-thumb img { width: 100%; height: 100%; object-fit: cover; object-position: top center; }
        /* Layar pendek (laptop kecil): rapatkan agar satu section tetap muat satu layar */
        @media (max-height: 820px) {
            .layar { padding-top: 1rem; padding-bottom: 1rem; }
            .training-thumb { max-height: max(200px, calc(100vh - var(--nav-h) - 430px)); }
        }
        .clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

        /* ---- Pustaka & KRENOVA ---- */
        .panel-layanan { border: 1px solid #e6e6ef; border-radius: 1rem; padding: 1.5rem; background: #fff; height: 100%; display: flex; flex-direction: column; }
        .panel-layanan:hover { border-color: var(--kp-gold); }
        .pillar-icon { width: 48px; height: 48px; border-radius: .85rem; background: var(--kp-soft); color: var(--kp-indigo); display: inline-flex; align-items: center; justify-content: center; font-size: 1.45rem; }
        .daftar-mini { list-style: none; padding: 0; margin: 0 0 1rem; }
        .daftar-mini li { padding: .55rem 0; border-bottom: 1px solid #efeff6; font-size: .88rem; }
        .daftar-mini li:last-child { border-bottom: 0; }

        /* ---- CTA & footer ---- */
        .cta-kp { background: linear-gradient(135deg, var(--kp-plum) 0%, var(--kp-indigo) 100%); color: #fff; border-radius: 1.25rem; }
        .cta-kp h2 { color: #fff; }
        footer.footer-kp { background: var(--kp-plum-dark); color: rgba(255, 255, 255, .85); }
    </style>
</head>
<body>

{{-- Navbar --}}
<nav class="navbar navbar-expand-lg navbar-public sticky-top py-2" id="navPublik">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="#beranda">
            <img src="{{ asset('images/logo-bkpsdm.jpg') }}" alt="Logo BKPSDM Kulon Progo" class="rounded-3 border p-1 bg-white" style="width: 44px; height: 44px; object-fit: contain;">
            <div class="lh-1">
                <div class="fw-bold fs-5" style="color: var(--kp-plum);">SIDIK</div>
                <div class="text-muted" style="font-size: .72rem; font-weight: 600;">KULON PROGO CORPU</div>
            </div>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="publicNavbar">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" data-spy="beranda" href="#beranda">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" data-spy="katalog-pelatihan" href="#katalog-pelatihan">Pelatihan &amp; Webinar</a></li>
                <li class="nav-item"><a class="nav-link" data-spy="pustaka-krenova" href="#pustaka-krenova">Pustaka &amp; KRENOVA</a></li>
                <li class="nav-item"><a class="nav-link" data-spy="alur-akses" href="#alur-akses">Panduan Akses</a></li>
            </ul>

            <form action="{{ route('beranda') }}#katalog-pelatihan" method="GET" class="search-pill me-lg-3 my-2 my-lg-0">
                <select name="category_id" aria-label="Kategori">
                    <option value="">Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->nama_kategori }}</option>
                    @endforeach
                </select>
                <span class="text-muted">|</span>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari pelatihan...">
                <button type="submit" class="btn-search-circle" aria-label="Cari"><i class='bx bx-search'></i></button>
            </form>

            <div class="d-flex align-items-center gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-kp-primary btn-sm px-3 py-2"><i class='bx bx-grid-alt me-1'></i> Masuk Portal</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-kp-primary btn-sm px-3 py-2"><i class='bx bx-user me-1'></i> Masuk / Login</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

{{-- 1. BERANDA — satu layar penuh --}}
<section id="beranda" class="layar hero-corpu">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-7">
                <div class="hero-badge mb-3"><i class='bx bxs-award text-warning'></i><span>BKPSDM Kabupaten Kulon Progo</span></div>

                <h1 class="display-5 fw-bold mb-3" style="color: var(--kp-plum); line-height: 1.18;">
                    Kulon Progo <span style="color: var(--kp-gold);">Corporate University</span>
                </h1>

                <p class="lead fs-6 text-secondary mb-4" style="max-width: 600px;">
                    Belajar kapan saja, di mana saja. Platform terintegrasi pengembangan kompetensi ASN dan masyarakat umum Kabupaten Kulon Progo melalui pelatihan, webinar, repositori Pustaka, dan inovasi KRENOVA.
                </p>

                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="#katalog-pelatihan" class="btn btn-kp-primary">Jelajahi Pelatihan <i class='bx bx-right-arrow-alt ms-1'></i></a>
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-kp-gold"><i class='bx bx-log-in-circle me-1'></i> Login ASN / Peserta Umum</a>
                    @else
                        <a href="{{ route('kompetensi.katalog.index') }}" class="btn btn-kp-gold"><i class='bx bx-book-open me-1'></i> Buka Katalog Lengkap</a>
                    @endguest
                </div>

                <div class="row g-3 pt-2" style="max-width: 520px;">
                    <div class="col-4"><div class="p-3 rounded-3 bg-white border"><div class="fw-bold fs-4" style="color: var(--kp-plum);">{{ $stats['pelatihan'] }}</div><div class="small text-muted">Program Pelatihan</div></div></div>
                    <div class="col-4"><div class="p-3 rounded-3 bg-white border"><div class="fw-bold fs-4" style="color: var(--kp-indigo);">{{ $stats['pustaka'] }}</div><div class="small text-muted">Koleksi Pustaka</div></div></div>
                    <div class="col-4"><div class="p-3 rounded-3 bg-white border"><div class="fw-bold fs-4" style="color: var(--kp-gold);">{{ $stats['krenova'] }}</div><div class="small text-muted">Inovasi KRENOVA</div></div></div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="hero-visual-card">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge rounded-pill px-3 py-2" style="background: rgba(255, 171, 0, .25); color: #fde68a;">Akses Dua Jalur</span>
                        <i class='bx bx-certification fs-2 text-warning'></i>
                    </div>

                    <h2 class="h4 fw-bold mb-2">ASN Unggul &amp; Masyarakat Adaptif</h2>
                    <div class="gold-accent-bar mb-3"></div>
                    <p class="small text-white-75 mb-4">
                        Satu portal untuk pendaftaran webinar &amp; diklat, presensi, evaluasi pembelajaran, penerbitan sertifikat bertanda tangan elektronik (TTE), serta berbagi pengetahuan daerah.
                    </p>

                    <div class="kotak rounded-3 p-3 mb-3">
                        <div class="fw-semibold small text-warning mb-1"><i class='bx bx-id-card me-1'></i> Jalur Akun Kepegawaian</div>
                        <div class="small text-white-75">ASN, Admin OPD, Kepala OPD, dan Superadmin BKPSDM menggunakan NIP atau Email Kepegawaian.</div>
                    </div>
                    <div class="kotak rounded-3 p-3">
                        <div class="fw-semibold small text-warning mb-1"><i class='bx bxl-google me-1'></i> Jalur Peserta Umum</div>
                        <div class="small text-white-75">Peserta eksternal masuk dengan <strong>akun Google (@gmail.com)</strong> aktif untuk mengikuti kelas terbuka.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. WEBINAR & PELATIHAN — satu layar penuh, 4 kartu, geser kiri-kanan bila lebih --}}
<section id="katalog-pelatihan" class="layar">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
            <div>
                <span class="text-uppercase small fw-bold" style="color: var(--kp-gold); letter-spacing: .06em;">Katalog Kompetensi</span>
                <h2 class="h3 fw-bold mb-1 judul-seksi">Webinar &amp; Pelatihan Terbaru</h2>
                <p class="text-muted small mb-0">Pilih program pengembangan kompetensi untuk melihat detail materi, jadwal, dan pendaftaran.</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="small text-muted" id="infoSlider"></span>
                <a href="{{ route('kompetensi.katalog.index') }}" class="btn btn-outline-primary rounded-pill btn-sm px-3 fw-semibold">
                    Lihat Semua Katalog <i class='bx bx-right-arrow-alt ms-1'></i>
                </a>
            </div>
        </div>

        @if ($trainings->isEmpty())
            <div class="p-5 text-center rounded-4 border bg-light">
                <i class='bx bx-calendar-event fs-1 mb-2' style="color: var(--kp-indigo);"></i>
                <div class="fw-semibold" style="color: var(--kp-plum);">Belum ada pelatihan yang ditampilkan.</div>
                <div class="small text-muted">Silakan masuk ke portal untuk melihat jadwal atau mengelola data pelatihan.</div>
            </div>
        @else
            <div class="slider-wrap" id="sliderWrap">
                <button type="button" class="slider-btn kiri" id="sliderKiri" aria-label="Geser ke kiri"><i class='bx bx-chevron-left'></i></button>
                <button type="button" class="slider-btn kanan" id="sliderKanan" aria-label="Geser ke kanan"><i class='bx bx-chevron-right'></i></button>

                <div class="slider" id="slider" tabindex="0" aria-label="Daftar webinar dan pelatihan">
                    @foreach ($trainings as $item)
                        @php
                            $statusText = $item->status ?? 'Aktif';
                            $badgeBg = match (strtolower($statusText)) {
                                'dibuka' => '#16a34a',
                                'berlangsung' => '#2563eb',
                                'selesai' => '#64748b',
                                default => '#d97706',
                            };
                            $posterUrl = !empty($item->poster_url) ? asset($item->poster_url) : asset('images/logo-bkpsdm.jpg');
                            $plainDesc = trim(preg_replace('/\s+/', ' ', strip_tags($item->deskripsi ?? '')));
                            $tgl = !empty($item->tanggal_mulai) ? \Carbon\Carbon::parse($item->tanggal_mulai)->locale('id')->translatedFormat('j F Y') : 'Jadwal tersedia';
                        @endphp
                        <div class="slider-item">
                            <div class="training-card">
                                <div class="training-thumb">
                                    <span class="position-absolute top-0 start-0 m-2 badge" style="background-color: {{ $badgeBg }}; z-index: 2;">{{ $statusText }}</span>
                                    <img src="{{ $posterUrl }}" alt="{{ $item->judul }}" loading="lazy">
                                </div>
                                <div class="p-3 d-flex flex-column flex-grow-1">
                                    <div class="mb-2">
                                        <span class="badge rounded-pill bg-label-primary">{{ $item->jenis_pelatihan ?? 'Online' }}</span>
                                        @if (!empty($item->total_jp))<span class="badge rounded-pill bg-label-warning">{{ $item->total_jp }} JP</span>@endif
                                        @if (($item->kategori_kelas ?? '') === 'Khusus')<span class="badge rounded-pill bg-label-dark">Khusus</span>@endif
                                    </div>
                                    <h3 class="h6 fw-bold mb-2 clamp-2" style="color: #1e1b4b; line-height: 1.38;">{{ $item->judul }}</h3>
                                    <p class="small text-muted mb-3 clamp-2">{{ $plainDesc }}</p>
                                    <div class="mt-auto pt-2 border-top">
                                        <div class="small text-muted mb-2" style="font-size: .76rem;"><i class='bx bx-calendar me-1'></i>{{ $tgl }}</div>
                                        <a href="{{ route('kompetensi.katalog.show', $item->id) }}" class="btn btn-sm w-100 fw-semibold text-white rounded-3" style="background-color: var(--kp-gold);">
                                            <i class='bx bx-detail me-1'></i> Lihat Detail
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

{{-- 3. PUSTAKA & KRENOVA — satu layar penuh --}}
<section id="pustaka-krenova" class="layar" style="background-color: var(--kp-soft);">
    <div class="container">
        <div class="text-center mb-4">
            <span class="text-uppercase small fw-bold" style="color: var(--kp-gold); letter-spacing: .06em;">Ekosistem Pembelajaran</span>
            <h2 class="h3 fw-bold judul-seksi">Pustaka &amp; Inovasi KRENOVA</h2>
            <p class="text-muted small mb-0">Layanan terpadu SIDIK: belajar, berbagi pengetahuan, dan mengembangkan inovasi daerah.</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="panel-layanan">
                    <div class="pillar-icon mb-3"><i class='bx bx-laptop'></i></div>
                    <h3 class="h5 fw-bold judul-seksi">Ruang Belajar &amp; Webinar</h3>
                    <p class="small text-muted mb-3">Akses materi, tautan Zoom/Meet dan live streaming, absen otomatis pada jam acara, pretest-posttest, evaluasi, hingga unduh sertifikat.</p>
                    <ul class="daftar-mini text-muted">
                        <li><i class='bx bx-check-circle text-success me-1'></i> Presensi digital terbuka sesuai jadwal</li>
                        <li><i class='bx bx-check-circle text-success me-1'></i> Tes pilihan ganda &amp; evaluasi penyelenggaraan</li>
                        <li><i class='bx bx-check-circle text-success me-1'></i> Sertifikat dengan QR verifikasi</li>
                    </ul>
                    <a href="{{ route('kompetensi.ruang-belajar.index') }}" class="small fw-semibold text-decoration-none mt-auto" style="color: var(--kp-indigo);">
                        Masuk Ruang Belajar <i class='bx bx-right-arrow-alt'></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="panel-layanan">
                    <div class="pillar-icon mb-3"><i class='bx bx-library'></i></div>
                    <h3 class="h5 fw-bold judul-seksi">Pustaka Pengetahuan</h3>
                    <p class="small text-muted mb-2">Arsip hasil pelatihan, modul ajar, regulasi, dan praktik baik perangkat daerah.</p>
                    <ul class="daftar-mini">
                        @forelse ($pustakaPublik as $p)
                            <li>
                                <a href="{{ route('pustaka.show', $p->id) }}" class="fw-semibold text-decoration-none" style="color: #1e1b4b;">{{ \Illuminate\Support\Str::limit($p->judul, 70) }}</a>
                                <div class="small text-muted">{{ $p->kategori_pustaka }} · {{ $p->tahun_terbit }}</div>
                            </li>
                        @empty
                            <li class="text-muted">Koleksi pustaka lengkap tersedia setelah login.</li>
                        @endforelse
                    </ul>
                    <a href="{{ route('pustaka.index') }}" class="small fw-semibold text-decoration-none mt-auto" style="color: var(--kp-indigo);">
                        Jelajahi Pustaka <i class='bx bx-right-arrow-alt'></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="panel-layanan">
                    <div class="pillar-icon mb-3" style="color: var(--kp-gold);"><i class='bx bx-bulb'></i></div>
                    <h3 class="h5 fw-bold judul-seksi">Galeri Inovasi KRENOVA</h3>
                    <p class="small text-muted mb-2">Gagasan kreativitas dan inovasi ASN yang telah dikurasi bersama BAPPERIDA.</p>
                    <ul class="daftar-mini">
                        @forelse ($ideKrenova as $i)
                            <li>
                                <span class="fw-semibold" style="color: #1e1b4b;">{{ \Illuminate\Support\Str::limit($i->judul_ide, 70) }}</span>
                                @if ($i->opd)<div class="small text-muted">{{ $i->opd }}</div>@endif
                            </li>
                        @empty
                            <li class="text-muted">Ide inovasi yang lolos kurasi akan tampil di sini.</li>
                        @endforelse
                    </ul>
                    <a href="https://inovasiku.mgsilabs.com/public/ZnJvbnQ6Mw==#" target="_blank" rel="noopener noreferrer" class="small fw-semibold text-decoration-none mt-auto" style="color: var(--kp-indigo);">
                        Lihat Inovasi KRENOVA <i class='bx bx-link-external'></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Panduan akses (CTA) --}}
<section id="alur-akses" class="py-5" style="scroll-margin-top: var(--nav-h);">
    <div class="container">
        <div class="cta-kp p-4 p-lg-5 d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
            <div>
                <h2 class="h4 fw-bold mb-2">Siap Meningkatkan Kompetensi Bersama SIDIK?</h2>
                <p class="small text-white-75 mb-0">Gunakan akun kepegawaian Anda atau masuk dengan akun Google (Gmail) untuk mendaftar pelatihan dan mengunduh sertifikat.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('login') }}" class="btn btn-kp-gold px-4"><i class='bx bx-log-in me-1'></i> Masuk Sekarang</a>
            </div>
        </div>
    </div>
</section>

<footer class="footer-kp py-4">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small">
        <div><strong>SIDIK</strong> &mdash; Badan Kepegawaian dan Pengembangan Sumber Daya Manusia Kabupaten Kulon Progo</div>
        <div class="text-white-50">&copy; {{ date('Y') }} Pemerintah Kabupaten Kulon Progo</div>
    </div>
</footer>

<script src="{{ asset('sneat/assets/vendor/libs/popper/popper.js') }}"></script>
<script src="{{ asset('sneat/assets/vendor/js/bootstrap.js') }}"></script>
<script>
    // Tinggi navbar -> variabel CSS agar tiap section pas satu layar penuh
    const nav = document.getElementById('navPublik');
    const aturTinggi = () => document.documentElement.style.setProperty('--nav-h', nav.offsetHeight + 'px');
    aturTinggi();
    window.addEventListener('resize', aturTinggi);

    // Menu aktif mengikuti section yang terlihat
    const spy = document.querySelectorAll('[data-spy]');
    const io = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (!e.isIntersecting) return;
            spy.forEach(a => a.classList.toggle('active', a.dataset.spy === e.target.id));
        });
    }, { threshold: 0.45 });
    ['beranda', 'katalog-pelatihan', 'pustaka-krenova', 'alur-akses'].forEach(id => { const el = document.getElementById(id); if (el) io.observe(el); });

    // Slider geser kiri-kanan (tampil 4 kartu; tombol muncul bila kartu lebih banyak)
    (function () {
        const slider = document.getElementById('slider');
        if (!slider) return;
        const wrap = document.getElementById('sliderWrap');
        const kiri = document.getElementById('sliderKiri');
        const kanan = document.getElementById('sliderKanan');
        const info = document.getElementById('infoSlider');
        const total = slider.children.length;

        const langkah = () => slider.clientWidth + parseFloat(getComputedStyle(slider).columnGap || 24);
        const perbarui = () => {
            const bisa = slider.scrollWidth > slider.clientWidth + 4;
            wrap.classList.toggle('bisa-geser', bisa);
            kiri.disabled = slider.scrollLeft <= 4;
            kanan.disabled = slider.scrollLeft + slider.clientWidth >= slider.scrollWidth - 4;
            if (bisa) {
                const lebarKartu = slider.children[0].getBoundingClientRect().width + parseFloat(getComputedStyle(slider).columnGap || 24);
                const awal = Math.round(slider.scrollLeft / lebarKartu) + 1;
                const tampil = Math.max(1, Math.round(slider.clientWidth / lebarKartu));
                info.textContent = 'Menampilkan ' + awal + '–' + Math.min(total, awal + tampil - 1) + ' dari ' + total;
            } else {
                info.textContent = '';
            }
        };

        kiri.addEventListener('click', () => slider.scrollBy({ left: -langkah(), behavior: 'smooth' }));
        kanan.addEventListener('click', () => slider.scrollBy({ left: langkah(), behavior: 'smooth' }));
        slider.addEventListener('scroll', () => requestAnimationFrame(perbarui), { passive: true });
        slider.addEventListener('keydown', e => {
            if (e.key === 'ArrowRight') { e.preventDefault(); kanan.click(); }
            if (e.key === 'ArrowLeft') { e.preventDefault(); kiri.click(); }
        });
        window.addEventListener('resize', perbarui);
        perbarui();
    })();
</script>
</body>
</html>
