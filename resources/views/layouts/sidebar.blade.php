@php
    $user = auth()->user();
    $role = strtolower((string) ($user->role ?? 'asn'));
    $dashboardRoute = match ($role) {
        'superadmin' => 'dashboard.superadmin',
        'kepala-opd', 'kepala_opd' => 'dashboard.kepala-opd',
        'admin-opd', 'admin_opd' => 'dashboard.admin-opd',
        'umum' => 'dashboard.umum',
        default => 'dashboard.asn',
    };
    $isActive = fn ($patterns) => request()->routeIs(...(array) $patterns) ? 'active' : '';
@endphp

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ Route::has($dashboardRoute) ? route($dashboardRoute) : url('/dashboard') }}" class="app-brand-link">
            <span class="app-brand-logo demo">
                <img src="{{ asset('images/logo-bkpsdm.jpg') }}" alt="Logo BKPSDM" style="width:38px;height:38px;object-fit:contain;border-radius:8px;">
            </span>
            <span class="app-brand-text demo menu-text fw-bold ms-2" style="color:#29234F">SIDIK</span>
        </a>
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="bx bx-chevron-left d-block d-xl-none align-middle"></i>
        </a>
    </div>
    <div class="menu-divider mt-0"></div>
    <div class="menu-inner-shadow"></div>
    <ul class="menu-inner py-1">
        <li class="menu-header small text-uppercase"><span class="menu-header-text">Menu Utama</span></li>
        <li class="menu-item {{ request()->routeIs('dashboard.*') ? 'active' : '' }}">
            <a href="{{ Route::has($dashboardRoute) ? route($dashboardRoute) : url('/dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i><div>Dashboard</div>
            </a>
        </li>

        @if ($role === 'superadmin')
            <li class="menu-header small text-uppercase"><span class="menu-header-text">Administrasi BKPSDM</span></li>
            @foreach ([['superadmin.pembelajaran.index','superadmin.pembelajaran.*','Kelola Pembelajaran','bx-layer'],['superadmin.master.index','superadmin.master.*','Kategori, Visi-Misi & OPD','bx-category'],['superadmin.peserta-kuota.index','superadmin.peserta-kuota.*','Peserta, Kuota & Passcode','bx-key'],['superadmin.asesmen-evaluasi.index','superadmin.asesmen-evaluasi.*','Presensi, Tes & Evaluasi','bx-list-check'],['superadmin.sertifikat.index','superadmin.sertifikat.*','Generate Sertifikat','bx-award']] as [$routeName,$pattern,$label,$icon])
                <li class="menu-item {{ $isActive($pattern) }}"><a href="{{ Route::has($routeName) ? route($routeName) : '#' }}" class="menu-link"><i class="menu-icon tf-icons bx {{ $icon }}"></i><div>{{ $label }}</div></a></li>
            @endforeach
        @endif

        @if (in_array($role, ['admin-opd','admin_opd'], true))
            <li class="menu-header small text-uppercase"><span class="menu-header-text">Manajemen OPD</span></li>
            <li class="menu-item {{ $isActive('admin-opd.peserta.*') }}"><a href="{{ Route::has('admin-opd.peserta.index') ? route('admin-opd.peserta.index') : '#' }}" class="menu-link"><i class="menu-icon tf-icons bx bx-group"></i><div>Data Peserta & Kuota OPD</div></a></li>
            <li class="menu-item {{ $isActive('admin-opd.progres.*') }}"><a href="{{ Route::has('admin-opd.progres.index') ? route('admin-opd.progres.index') : '#' }}" class="menu-link"><i class="menu-icon tf-icons bx bx-bar-chart-alt-2"></i><div>Progres & Presensi OPD</div></a></li>
        @endif

        @if (in_array($role, ['kepala-opd','kepala_opd'], true))
            <li class="menu-header small text-uppercase"><span class="menu-header-text">Persetujuan Pimpinan</span></li>
            <li class="menu-item {{ $isActive('kepala-opd.tte.*') }}"><a href="{{ Route::has('kepala-opd.tte.index') ? route('kepala-opd.tte.index') : '#' }}" class="menu-link"><i class="menu-icon tf-icons bx bx-check-shield"></i><div>ACC TTE</div></a></li>
            <li class="menu-item {{ $isActive('kepala-opd.kompetensi.*') }}"><a href="{{ Route::has('kepala-opd.kompetensi.index') ? route('kepala-opd.kompetensi.index') : '#' }}" class="menu-link"><i class="menu-icon tf-icons bx bx-line-chart"></i><div>Kompetensi Pegawai OPD</div></a></li>
        @endif

        <li class="menu-header small text-uppercase"><span class="menu-header-text">Pengembangan Kompetensi</span></li>
        <li class="menu-item {{ $isActive('kompetensi.katalog.*') }}"><a href="{{ Route::has('kompetensi.katalog.index') ? route('kompetensi.katalog.index') : '#' }}" class="menu-link"><i class="menu-icon tf-icons bx bx-book-open"></i><div>Katalog Pembelajaran</div></a></li>
        @if (in_array($role, ['asn','umum','superadmin'], true))
            <li class="menu-item {{ $isActive('kompetensi.ruang-belajar.*') }}"><a href="{{ Route::has('kompetensi.ruang-belajar.index') ? route('kompetensi.ruang-belajar.index') : '#' }}" class="menu-link"><i class="menu-icon tf-icons bx bx-laptop"></i><div>Ruang Belajar</div></a></li>
            <li class="menu-item {{ $isActive('kompetensi.sertifikat.*') }}"><a href="{{ Route::has('kompetensi.sertifikat.index') ? route('kompetensi.sertifikat.index') : '#' }}" class="menu-link"><i class="menu-icon tf-icons bx bx-certification"></i><div>Sertifikat</div></a></li>
        @endif

        <li class="menu-header small text-uppercase"><span class="menu-header-text">Pengetahuan & Inovasi</span></li>
        <li class="menu-item {{ $isActive('pustaka.index') }}"><a href="{{ Route::has('pustaka.index') ? route('pustaka.index') : '#' }}" class="menu-link"><i class="menu-icon tf-icons bx bx-library"></i><div>Pustaka Arsip</div></a></li>
        <li class="menu-item {{ $isActive('pustaka.krenova.*') }}"><a href="{{ Route::has('pustaka.krenova.index') ? route('pustaka.krenova.index') : '#' }}" class="menu-link"><i class="menu-icon tf-icons bx bx-bulb"></i><div>Ide KRENOVA</div></a></li>

        @if ($role !== 'umum')
            <li class="menu-header small text-uppercase"><span class="menu-header-text">Layanan Tugas Belajar</span></li>
            <li class="menu-item {{ $isActive('tubel.info') }}"><a href="{{ Route::has('tubel.info') ? route('tubel.info') : '#' }}" class="menu-link"><i class="menu-icon tf-icons bx bx-info-circle"></i><div>Informasi Tugas Belajar</div></a></li>
            <li class="menu-item {{ $isActive('tubel.status') }}"><a href="{{ Route::has('tubel.status') ? route('tubel.status') : '#' }}" class="menu-link"><i class="menu-icon tf-icons bx bx-time-five"></i><div>Status Pengajuan</div></a></li>
        @endif
    </ul>
</aside>
