@php
    $user = auth()->user();
    $role = $user->role ?? 'asn';
    $labelPeran = ['asn' => 'ASN', 'umum' => 'Peserta Umum', 'admin_opd' => 'Admin OPD', 'superadmin' => 'Superadmin', 'kepala_opd' => 'Kepala OPD'][$role] ?? ucfirst($role);
    $inisial = collect(preg_split('/\s+/', trim((string) $user->name)))->filter()->take(2)->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->join('');

    $pengelola = in_array($role, ['superadmin', 'admin_opd'], true);
    $pegawai = $user->isPegawai();
    $entitas = request()->route('entitas');

    // Menu kiri (teks saja, tanpa ikon). 'sub' = submenu.
    $menu = [
        ['label' => 'Dashboard', 'url' => route('dashboard'), 'aktif' => request()->routeIs('dashboard')],

        ['header' => 'Pembelajaran'],
        ['label' => 'Katalog Pelatihan', 'url' => route('kompetensi.katalog.index'),
            'aktif' => request()->routeIs('kompetensi.katalog.*') && ! request()->routeIs('kompetensi.katalog.create', 'kompetensi.katalog.store', 'kompetensi.katalog.edit', 'kompetensi.katalog.update')],
        ['label' => 'Ruang Belajar', 'url' => route('kompetensi.ruang-belajar.index'),
            'aktif' => request()->routeIs('kompetensi.ruang-belajar.*', 'kompetensi.materi.*', 'kompetensi.tes.*')],
        ['label' => 'Sertifikat Saya', 'url' => route('kompetensi.sertifikat.index'), 'aktif' => request()->routeIs('kompetensi.sertifikat.*')],

        ['header' => 'Pustaka & Inovasi'],
        ['label' => 'Pustaka Arsip', 'url' => route('pustaka.index'),
            'aktif' => request()->routeIs('pustaka.*') && ! request()->routeIs('pustaka.krenova.*', 'pustaka.create', 'pustaka.store')],
    ];
    if ($pegawai) {
        $menu[] = ['label' => 'Ide KRENOVA', 'url' => route('pustaka.krenova.index'), 'aktif' => request()->routeIs('pustaka.krenova.*')];
    }

    if ($pengelola) {
        $menu[] = ['header' => 'Penyelenggaraan'];
        $menu[] = ['label' => 'Tambah Pelatihan', 'url' => route('kompetensi.katalog.create'),
            'aktif' => request()->routeIs('kompetensi.katalog.create', 'kompetensi.katalog.store', 'kompetensi.katalog.edit', 'kompetensi.katalog.update')];
        $menu[] = ['label' => 'Unggah Arsip Pustaka', 'url' => route('pustaka.create'), 'aktif' => request()->routeIs('pustaka.create', 'pustaka.store')];
    }

    if ($role === 'kepala_opd') {
        $menu[] = ['header' => 'Persetujuan'];
        $menu[] = ['label' => 'ACC TTE Sertifikat', 'url' => route('kepala-opd.tte.index'), 'aktif' => request()->routeIs('kepala-opd.tte.*')];
    }

    if ($role === 'superadmin') {
        $menu[] = ['header' => 'Administrasi'];
        $sub = [];
        foreach (['kategori' => 'Kategori Materi', 'tujuan-nasional' => 'Tujuan Nasional', 'visi-misi' => 'Visi-Misi Daerah', 'opd' => 'Perangkat Daerah (OPD)'] as $kode => $nama) {
            $sub[] = ['label' => $nama, 'url' => route('superadmin.master.list', $kode), 'aktif' => request()->routeIs('superadmin.master.*') && $entitas === $kode];
        }
        $menu[] = ['label' => 'Master Data', 'sub' => $sub, 'aktif' => request()->routeIs('superadmin.master.*')];
    }
@endphp
<!doctype html>
<html lang="id" class="layout-menu-fixed layout-compact" data-assets-path="{{ asset('sneat/assets') }}/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIDIK') — BKPSDM Kulon Progo</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/fonts/iconify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/css/core.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat/assets/css/demo.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}">
    <style>
        /* Kompatibilitas variabel warna lama agar view yang belum dimigrasi tetap serasi dengan tema */
        :root { --kp-plum: #5f61e6; --kp-indigo: #696cff; --kp-gold: #ffab00; --kp-soft: #f5f5f9; }
        .menu-vertical .menu-link { padding-left: 1.5rem; }
        .menu-sub .menu-link { padding-left: 2.75rem !important; }
    </style>
    @stack('styles')

    <script src="{{ asset('sneat/assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('sneat/assets/js/config.js') }}"></script>
</head>
<body>
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">

        {{-- Menu kiri --}}
        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
            <div class="app-brand demo">
                <a href="{{ route('dashboard') }}" class="app-brand-link">
                    <img src="{{ asset('images/logo-bkpsdm.jpg') }}" alt="BKPSDM" style="height:30px;width:30px;object-fit:contain;" class="rounded-1 bg-white">
                    <span class="app-brand-text demo menu-text fw-bold ms-2">SIDIK</span>
                </a>
                <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
                    <i class="bx bx-chevron-left d-block d-xl-none align-middle"></i>
                </a>
            </div>

            <div class="menu-divider mt-0"></div>
            <div class="menu-inner-shadow"></div>

            <ul class="menu-inner py-1">
                @foreach ($menu as $m)
                    @if (isset($m['header']))
                        <li class="menu-header small text-uppercase"><span class="menu-header-text">{{ $m['header'] }}</span></li>
                    @elseif (isset($m['sub']))
                        <li class="menu-item {{ $m['aktif'] ? 'active open' : '' }}">
                            <a href="javascript:void(0);" class="menu-link menu-toggle"><div class="text-truncate">{{ $m['label'] }}</div></a>
                            <ul class="menu-sub">
                                @foreach ($m['sub'] as $s)
                                    <li class="menu-item {{ $s['aktif'] ? 'active' : '' }}">
                                        <a href="{{ $s['url'] }}" class="menu-link"><div class="text-truncate">{{ $s['label'] }}</div></a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @else
                        <li class="menu-item {{ $m['aktif'] ? 'active' : '' }}">
                            <a href="{{ $m['url'] }}" class="menu-link"><div class="text-truncate">{{ $m['label'] }}</div></a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </aside>

        <div class="layout-page">
            {{-- Navbar --}}
            <nav class="layout-navbar container-xxl navbar-detached navbar navbar-expand-xl align-items-center bg-navbar-theme" id="layout-navbar">
                <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
                    <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)"><i class="icon-base bx bx-menu icon-md"></i></a>
                </div>

                <div class="navbar-nav-right d-flex align-items-center justify-content-between w-100" id="navbar-collapse">
                    <div class="navbar-nav align-items-center">
                        <div class="nav-item small text-body-secondary">
                            Kulon Progo Corporate University{{ $user->opd ? ' · ' . ($user->opd->singkatan ?: $user->opd->nama_opd) : '' }}
                        </div>
                    </div>

                    <ul class="navbar-nav flex-row align-items-center ms-auto">
                        <li class="nav-item navbar-dropdown dropdown-user dropdown">
                            <a class="nav-link dropdown-toggle hide-arrow p-0" href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="avatar avatar-online"><span class="avatar-initial rounded-circle bg-label-primary">{{ $inisial }}</span></div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <div class="dropdown-item">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0 me-3"><div class="avatar avatar-online"><span class="avatar-initial rounded-circle bg-label-primary">{{ $inisial }}</span></div></div>
                                            <div class="flex-grow-1">
                                                <h6 class="mb-0">{{ $user->name }}</h6>
                                                <small class="text-body-secondary">{{ $labelPeran }}</small>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li><div class="dropdown-divider my-1"></div></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Keluar</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </nav>

            {{-- Konten --}}
            <div class="content-wrapper">
                <div class="flex-grow-1 container-p-y px-4">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible" role="alert">{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible" role="alert">{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>
                    @endif

                    @yield('content')
                </div>

                <footer class="content-footer footer bg-footer-theme">
                    <div class="px-4 py-3 small text-body-secondary d-flex flex-wrap justify-content-between">
                        <span>© {{ date('Y') }} BKPSDM Kabupaten Kulon Progo — SiDiK</span>
                        <span>Kulon Progo Corporate University</span>
                    </div>
                </footer>
                <div class="content-backdrop fade"></div>
            </div>
        </div>
    </div>

    <div class="layout-overlay layout-menu-toggle"></div>
</div>

<script src="{{ asset('sneat/assets/vendor/libs/jquery/jquery.js') }}"></script>
<script src="{{ asset('sneat/assets/vendor/libs/popper/popper.js') }}"></script>
<script src="{{ asset('sneat/assets/vendor/js/bootstrap.js') }}"></script>
<script src="{{ asset('sneat/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
<script src="{{ asset('sneat/assets/vendor/js/menu.js') }}"></script>
<script src="{{ asset('sneat/assets/js/main.js') }}"></script>
@stack('scripts')
</body>
</html>
