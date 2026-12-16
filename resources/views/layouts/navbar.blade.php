<nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)"><i class="bx bx-menu bx-sm"></i></a>
    </div>
    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
        <div class="navbar-nav align-items-center">
            <div class="nav-item d-flex align-items-center gap-2">
                <span class="fw-semibold" style="color:#29234F">SIDIK</span>
                <span class="text-muted d-none d-md-inline">Sistem Informasi Diklat BKPSDM Kulon Progo</span>
            </div>
        </div>
        <ul class="navbar-nav flex-row align-items-center ms-auto">
            <li class="nav-item me-3 d-none d-sm-block"><span class="badge bg-label-primary text-uppercase">{{ str_replace('_', ' ', auth()->user()->role ?? 'asn') }}</span></li>
            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar avatar-online"><img src="{{ auth()->user()->avatar ?? asset('sneat/assets/img/avatars/1.png') }}" alt="Avatar pengguna" class="w-px-40 h-auto rounded-circle"></div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="javascript:void(0);"><div class="d-flex"><div class="flex-grow-1"><span class="fw-semibold d-block">{{ auth()->user()->name ?? 'Pengguna SIDIK' }}</span><small class="text-muted">{{ auth()->user()->nip ?? auth()->user()->email }}</small></div></div></a></li>
                    <li><div class="dropdown-divider"></div></li>
                    <li><form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" class="dropdown-item text-danger"><i class="bx bx-power-off me-2"></i><span class="align-middle">Keluar</span></button></form></li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
