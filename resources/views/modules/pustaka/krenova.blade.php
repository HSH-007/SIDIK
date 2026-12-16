@extends('layouts.app')

@section('title', 'Ide KRENOVA dari Pustaka — SIDIK Kulon Progo Corporate University')

@section('content')
@php
    $ideList = $ideList ?? collect([
        (object) [
            'id' => 1,
            'judul_ide' => 'Sistem Layanan Dokumen Terintegrasi Berbasis Notifikasi Warga',
            'sumber_arsip' => 'Pelatihan Kepemimpinan (PKA / PKP) • 2026',
            'opd' => 'Dinas Kependudukan & Pencatatan Sipil',
            'masalah' => 'Warga masih harus memantau proses dokumen secara manual dan berulang.',
            'gagasan' => 'Notifikasi status layanan otomatis serta integrasi antrean untuk memangkas waktu tunggu.',
            'status_kurasi' => 'Direkomendasikan untuk KRENOVA (BAPPERIDA)',
        ],
        (object) [
            'id' => 2,
            'judul_ide' => 'Kartu Kendali Digital Kolaborasi Kader & Puskesmas',
            'sumber_arsip' => 'Pelatihan Prajabatan / Latsar CPNS • 2026',
            'opd' => 'Dinas Kesehatan',
            'masalah' => 'Pencatatan pemantauan kesehatan ibu hamil dan sanitasi masih tersebar di beberapa catatan terpisah.',
            'gagasan' => 'Pencatatan terstruktur yang memudahkan tindak lanjut kader dan tenaga kesehatan.',
            'status_kurasi' => 'Tahap Kurasi / Pengembangan',
        ],
    ]);
@endphp

<style>
    .kp-krenova {
        --kp-plum: #3b1c71;
        --kp-indigo: #5b21b6;
        --kp-soft: #f6f3fc;
    }
    .kp-krenova .btn-kp {
        background-color: var(--kp-indigo);
        border-color: var(--kp-indigo);
        color: #fff;
        font-weight: 600;
    }
    .kp-krenova .btn-kp:hover {
        background-color: var(--kp-plum);
        border-color: var(--kp-plum);
        color: #fff;
    }
</style>

<div class="kp-krenova container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1" style="color: var(--kp-plum);">
                <i class='bx bx-bulb me-1'></i> Ide KRENOVA (Kreativitas, Inovasi, dan Masa Depan)
            </h1>
            <p class="text-muted small mb-0">
                Penggalian dan kurasi gagasan inovatif dari arsip Pustaka pelatihan untuk diarahkan menjadi potensi inovasi daerah bersama <strong>BAPPERIDA</strong>.
            </p>
        </div>

        <a href="{{ Route::has('pustaka.index') ? route('pustaka.index') : '#' }}" class="btn btn-outline-secondary rounded-3">
            <i class='bx bx-library me-1'></i> Kembali ke Pustaka Arsip
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            <i class='bx bx-check-circle me-1'></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="row g-4">
        {{-- Form Usulan / Catatan Ide KRENOVA dari Pustaka --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold mb-3" style="color: var(--kp-plum);">Catat / Usulkan Ide KRENOVA</h2>
                    <form method="POST" action="{{ Route::has('pustaka.krenova.store') ? route('pustaka.krenova.store') : '#' }}">
                        @csrf
                        <div class="mb-3">
                            <label for="judul_ide" class="form-label small fw-semibold">Judul Gagasan / Inovasi</label>
                            <input type="text" id="judul_ide" name="judul_ide" class="form-control"
                                   placeholder="Contoh: Layanan Mandiri Terintegrasi..." required>
                        </div>

                        <div class="mb-3">
                            <label for="sumber_arsip" class="form-label small fw-semibold">Rujukan Arsip Pustaka</label>
                            <input type="text" id="sumber_arsip" name="sumber_arsip" class="form-control"
                                   placeholder="Contoh: Pelatihan Kepemimpinan / Prajabatan 2026" required>
                        </div>

                        <div class="mb-3">
                            <label for="masalah_ide" class="form-label small fw-semibold">Permasalahan yang Diangkat</label>
                            <textarea id="masalah_ide" name="masalah" rows="2" class="form-control"
                                      placeholder="Jelaskan masalah layanan atau proses kerja..." required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="gagasan_ide" class="form-label small fw-semibold">Gagasan Solusi &amp; Potensi Dampak</label>
                            <textarea id="gagasan_ide" name="gagasan" rows="3" class="form-control"
                                      placeholder="Jelaskan inovasi yang diusulkan dan manfaatnya bagi daerah..." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-kp w-100 rounded-3">
                            <i class='bx bx-send me-1'></i> Simpan Ide KRENOVA
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Daftar Ide KRENOVA Terkumpul --}}
        <div class="col-lg-7">
            <div class="row g-3">
                @foreach ($ideList as $ide)
                    <div class="col-12">
                        <div class="card border-0 shadow-sm rounded-4">
                            <div class="card-body p-4">
                                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                                    <span class="badge rounded-pill px-3 py-2" style="background-color: var(--kp-soft); color: var(--kp-plum);">
                                        {{ $ide->sumber_arsip }}
                                    </span>
                                    <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">
                                        {{ $ide->status_kurasi }}
                                    </span>
                                </div>

                                <h3 class="h6 fw-bold mb-2" style="color: var(--kp-plum);">{{ $ide->judul_ide }}</h3>
                                <div class="small text-muted mb-2"><strong>OPD:</strong> {{ $ide->opd }}</div>
                                <p class="small mb-2"><strong>Masalah:</strong> {{ $ide->masalah }}</p>
                                <p class="small mb-0"><strong>Gagasan Inovasi:</strong> {{ $ide->gagasan }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection