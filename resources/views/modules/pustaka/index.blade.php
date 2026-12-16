@extends('layouts.app')

@section('title', 'Pustaka Arsip Pelatihan — SIDIK Kulon Progo Corporate University')

@section('content')
@php
    $arsipList = $arsipList ?? collect([
        (object) [
            'id' => 1,
            'judul' => 'Optimalisasi Layanan Administrasi Kependudukan & Data Terpadu Kelurahan',
            'jenis_pelatihan' => 'Pelatihan Kepemimpinan (PKA / PKP)',
            'tahun' => '2026',
            'kategori' => 'Pemerintahan Digital',
            'opd' => 'Dinas Kependudukan & Pencatatan Sipil',
            'ringkasan' => 'Rancangan aksi perubahan berbasis digitalisasi antrean dan validasi data terpadu untuk mempercepat pelayanan warga.',
            'potensi_krenova' => true,
            'ide_krenova' => 'Sistem Layanan Dokumen Terintegrasi Berbasis Notifikasi Warga',
        ],
        (object) [
            'id' => 2,
            'judul' => 'Edukasi Sanitasi & Pemantauan Ibu Hamil Berbasis Komunitas Kader',
            'jenis_pelatihan' => 'Pelatihan Prajabatan / Latsar CPNS',
            'tahun' => '2026',
            'kategori' => 'Kesehatan',
            'opd' => 'Dinas Kesehatan',
            'ringkasan' => 'Aktualisasi nilai dasar ASN melalui pendampingan kader kesehatan dan pemantauan berkala berbasis warga.',
            'potensi_krenova' => true,
            'ide_krenova' => 'Kartu Kendali Digital Kolaborasi Kader & Puskesmas',
        ],
        (object) [
            'id' => 3,
            'judul' => 'Standarisasi Modul Pengenalan Tugas & Etika Jabatan Pegawai Baru',
            'jenis_pelatihan' => 'Pelatihan Lainnya',
            'tahun' => '2025',
            'kategori' => 'Kepegawaian',
            'opd' => 'BKPSDM',
            'ringkasan' => 'Dokumentasi panduan orientasi pegawai agar adaptasi tugas pokok dan budaya kerja lebih terarah.',
            'potensi_krenova' => false,
            'ide_krenova' => null,
        ],
    ]);
@endphp

<style>
    .kp-pustaka {
        --kp-plum: #3b1c71;
        --kp-indigo: #5b21b6;
        --kp-soft: #f6f3fc;
    }
    .kp-pustaka .btn-kp {
        background-color: var(--kp-indigo);
        border-color: var(--kp-indigo);
        color: #fff;
        font-weight: 600;
    }
    .kp-pustaka .btn-kp:hover {
        background-color: var(--kp-plum);
        border-color: var(--kp-plum);
        color: #fff;
    }
</style>

<div class="kp-pustaka container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1" style="color: var(--kp-plum);">Pustaka Arsip Pelatihan</h1>
            <p class="text-muted small mb-0">
                Repositori hasil pelatihan prajabatan, kepemimpinan, dan pelatihan lainnya sebagai rujukan pembelajaran serta sumber ide <strong>KRENOVA</strong> (BAPPERIDA).
            </p>
        </div>

        <a href="{{ Route::has('pustaka.krenova.index') ? route('pustaka.krenova.index') : '#' }}"
           class="btn btn-kp rounded-3">
            <i class='bx bx-bulb me-1'></i> Ruang Ide KRENOVA
        </a>
    </div>

    {{-- Filter Arsip Pustaka --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3 p-md-4">
            <form method="GET" action="{{ Route::has('pustaka.index') ? route('pustaka.index') : url()->current() }}" class="row g-3">
                <div class="col-md-4">
                    <label for="pustaka_q" class="form-label small fw-semibold">Cari Arsip / Topik</label>
                    <input type="text" id="pustaka_q" name="q" value="{{ request('q') }}" class="form-control"
                           placeholder="Judul proyek perubahan, prajabatan, kepemimpinan...">
                </div>
                <div class="col-md-3">
                    <label for="pustaka_jenis" class="form-label small fw-semibold">Jenis Pelatihan</label>
                    <select id="pustaka_jenis" name="jenis_pelatihan" class="form-select">
                        <option value="">Semua Jenis</option>
                        <option value="Pelatihan Prajabatan / Latsar CPNS" {{ request('jenis_pelatihan') === 'Pelatihan Prajabatan / Latsar CPNS' ? 'selected' : '' }}>Prajabatan / Latsar</option>
                        <option value="Pelatihan Kepemimpinan (PKA / PKP)" {{ request('jenis_pelatihan') === 'Pelatihan Kepemimpinan (PKA / PKP)' ? 'selected' : '' }}>Kepemimpinan</option>
                        <option value="Pelatihan Lainnya" {{ request('jenis_pelatihan') === 'Pelatihan Lainnya' ? 'selected' : '' }}>Pelatihan Lainnya</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="pustaka_tahun" class="form-label small fw-semibold">Tahun</label>
                    <select id="pustaka_tahun" name="tahun" class="form-select">
                        <option value="">Semua</option>
                        <option value="2026" {{ request('tahun') === '2026' ? 'selected' : '' }}>2026</option>
                        <option value="2025" {{ request('tahun') === '2025' ? 'selected' : '' }}>2025</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-kp w-100 rounded-3">Filter</button>
                    <a href="{{ Route::has('pustaka.index') ? route('pustaka.index') : url()->current() }}" class="btn btn-light border rounded-3">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Daftar Arsip Pustaka --}}
    <div class="row g-4">
        @foreach ($arsipList as $arsip)
            <div class="col-md-6 col-xl-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                            <span class="badge rounded-pill px-3 py-2" style="background-color: var(--kp-soft); color: var(--kp-plum);">
                                {{ $arsip->jenis_pelatihan }}
                            </span>
                            <span class="badge bg-light text-dark border">{{ $arsip->tahun }}</span>
                        </div>

                        <h2 class="h6 fw-bold mb-2" style="color: var(--kp-plum);">{{ $arsip->judul }}</h2>
                        <p class="text-muted small mb-3">{{ $arsip->ringkasan }}</p>

                        <div class="small text-muted mb-3">
                            <div><strong>Kategori:</strong> {{ $arsip->kategori }}</div>
                            <div><strong>OPD:</strong> {{ $arsip->opd }}</div>
                        </div>

                        @if ($arsip->potensi_krenova)
                            <div class="alert alert-warning py-2 px-3 small rounded-3 mb-3">
                                <i class='bx bx-bulb me-1'></i> <strong>Potensi Ide KRENOVA:</strong>
                                <div class="mt-1">{{ $arsip->ide_krenova }}</div>
                            </div>
                        @endif

                        <div class="mt-auto pt-2 d-flex gap-2">
                            <a href="{{ Route::has('pustaka.krenova.index') ? route('pustaka.krenova.index', ['arsip' => $arsip->id]) : '#' }}"
                               class="btn btn-sm btn-outline-primary w-100 rounded-3">
                                <i class='bx bx-bulb me-1'></i> Kembangkan ke Ide KRENOVA
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection