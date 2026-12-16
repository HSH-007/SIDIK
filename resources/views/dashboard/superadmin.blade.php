@extends('layouts.app')
@section('title', 'Dashboard Superadmin')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Dashboard Superadmin</h4>
        <p class="text-muted mb-0">Ringkasan data master OPD, ASN, diklat, dan antrean Tugas Belajar Kabupaten Kulon Progo.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('master.opd.index') }}" class="btn btn-kp">
            <i class="bx bx-sync me-1"></i> Sync Data OPD
        </a>
    </div>
</div>

<div class="card mb-4 overflow-hidden border-0 shadow-sm" style="background: linear-gradient(120deg, #f8f5ff 0%, #ffffff 65%);">
    <div class="d-flex justify-content-center align-items-center px-3 py-2">
        <img
            src="{{ asset('images/banner-kp-corpu.gif') }}"
            alt="Kulon Progo Corporate University — Tingkatkan Kompetensi, Berbakti untuk Negeri"
            class="img-fluid d-block mx-auto rounded-3"
            style="max-height: 220px; width: auto; max-width: 100%;"
        />
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted d-block">Total OPD / Unit</small>
                    <h3 class="fw-bold mb-0 mt-1">{{ $totalOpd ?? 0 }}</h3>
                </div>
                <span class="badge bg-soft-plum p-3 rounded-3"><i class="bx bx-buildings fs-4"></i></span>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted d-block">Pegawai ASN Terdaftar</small>
                    <h3 class="fw-bold mb-0 mt-1">{{ $totalAsn ?? 0 }}</h3>
                </div>
                <span class="badge bg-primary bg-opacity-10 text-primary p-3 rounded-3"><i class="bx bx-user-check fs-4"></i></span>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted d-block">Program Diklat</small>
                    <h3 class="fw-bold mb-0 mt-1">{{ $totalPelatihan ?? 0 }}</h3>
                </div>
                <span class="badge bg-success bg-opacity-10 text-success p-3 rounded-3"><i class="bx bx-book-open fs-4"></i></span>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted d-block">Antrean Tugas Belajar</small>
                    <h3 class="fw-bold mb-0 mt-1">{{ $antreanTubel ?? 0 }}</h3>
                </div>
                <span class="badge bg-warning bg-opacity-10 text-warning p-3 rounded-3"><i class="bx bx-graduation fs-4"></i></span>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Pintasan Modul Utama</h5>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <a href="{{ route('kompetensi.katalog.index') }}" class="d-block border rounded-3 p-3 text-decoration-none text-dark h-100">
                    <div class="fw-bold text-kp mb-1"><i class="bx bx-book-reader me-1"></i> Katalog Diklat</div>
                    <small class="text-muted">Jelajahi dan pantau pelatihan berjalan.</small>
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('tubel.verifikasi.index') }}" class="d-block border rounded-3 p-3 text-decoration-none text-dark h-100">
                    <div class="fw-bold text-kp mb-1"><i class="bx bx-check-shield me-1"></i> Verifikasi Tubel</div>
                    <small class="text-muted">Periksa berkas dan proses persetujuan SK.</small>
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('kompetensi.tte-sertifikat.index') }}" class="d-block border rounded-3 p-3 text-decoration-none text-dark h-100">
                    <div class="fw-bold text-kp mb-1"><i class="bx bx-certification me-1"></i> TTE Sertifikat</div>
                    <small class="text-muted">Antrean penandatanganan elektronik sertifikat.</small>
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('master.users.index') }}" class="d-block border rounded-3 p-3 text-decoration-none text-dark h-100">
                    <div class="fw-bold text-kp mb-1"><i class="bx bx-group me-1"></i> Data Pengguna</div>
                    <small class="text-muted">Kelola akun dan hak akses pengguna.</small>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection