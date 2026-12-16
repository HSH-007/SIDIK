@extends('layouts.app')
@section('title', 'Dashboard ASN')

@section('content')
@php $currentUser = $user ?? auth()->user(); @endphp

<a href="{{ route('kompetensi.katalog.index') }}" class="card mb-4 overflow-hidden d-block text-decoration-none border-0 shadow-sm">
    <img
        src="{{ asset('images/banner-kp-corpu.gif') }}"
        alt="Kulon Progo Corporate University — Tingkatkan Kompetensi, Berbakti untuk Negeri"
        class="img-fluid w-100 d-block"
    />
</a>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Halo, {{ $currentUser->name }}</h4>
        <p class="text-muted mb-0">
            NIP: {{ $currentUser->nip ?? '-' }} • {{ $currentUser->jabatan ?? 'ASN' }} • {{ $currentUser->opd->nama_opd ?? 'Kabupaten Kulon Progo' }}
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('kompetensi.katalog.index') }}" class="btn btn-kp">
            <i class="bx bx-search-alt me-1"></i> Cari Pelatihan
        </a>
        <a href="{{ route('tubel.pengajuan.create') }}" class="btn btn-outline-secondary bg-white">
            <i class="bx bx-file-plus me-1"></i> Ajukan Tubel
        </a>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted d-block">Total JP Sertifikat TTE</small>
                    <h2 class="fw-bold text-kp mb-0 mt-1">{{ $totalJp ?? 0 }} <span class="fs-6 fw-normal text-muted">JP</span></h2>
                </div>
                <a href="{{ route('kompetensi.sertifikat.index') }}" class="btn btn-sm btn-outline-secondary">Lihat Sertifikat</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted d-block">Status Tugas Belajar Terakhir</small>
                    <h5 class="fw-bold mb-0 mt-2">{{ $tubelAktif->status_pengajuan ?? 'Belum Ada Pengajuan' }}</h5>
                </div>
                <a href="{{ route('tubel.status') }}" class="btn btn-sm btn-outline-secondary">Cek Status</a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold">Pelatihan Terakhir Saya</h5>
        <a href="{{ route('kompetensi.pelatihan-saya') }}" class="small text-decoration-none text-kp fw-semibold">Semua Pelatihan →</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Program Pelatihan</th>
                    <th>Status</th>
                    <th style="width: 220px;">Progres</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse(($enrollments ?? collect()) as $enr)
                    @php $progres = (int) ($enr->progres_persen ?? 0); @endphp
                    <tr>
                        <td class="fw-semibold">{{ $enr->training->judul ?? 'Program Diklat' }}</td>
                        <td><span class="badge bg-soft-plum">{{ $enr->status_pendaftaran ?? 'Terdaftar' }}</span></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height: 8px;">
                                    <div class="progress-bar" role="progressbar" style="width: {{ $progres }}%; background-color: #6a1b9a;"></div>
                                </div>
                                <small class="text-muted">{{ $progres }}%</small>
                            </div>
                        </td>
                        <td class="text-end">
                            @if(!empty($enr->training->slug))
                                <a href="{{ route('kompetensi.ruang-belajar', $enr->training->slug) }}" class="btn btn-sm btn-kp">
                                    Masuk Kelas
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">Belum mengikuti pelatihan. Silakan pilih dari Katalog Diklat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection