@extends('layouts.app')

@section('title', 'Katalog Webinar & Pelatihan')

@push('styles')
<style>
    .quick-pill {
        border: 1px solid #d8d4e8;
        background-color: #fff;
        color: #2d1b4e;
        font-weight: 600;
        font-size: 0.85rem;
        border-radius: 0.45rem;
        padding: 0.45rem 0.85rem;
    }
    .quick-pill.active,
    .quick-pill:hover {
        background-color: #3b1c71;
        border-color: #3b1c71;
        color: #fff;
    }
    .event-card {
        border: 1px solid #e7e5f0;
        border-radius: 0.65rem;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 6px 18px rgba(59, 28, 113, 0.05);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .event-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(59, 28, 113, 0.1);
    }
    .event-poster-wrap {
        position: relative;
        aspect-ratio: 4 / 3;
        background-color: #f3effb;
        overflow: hidden;
    }
    .event-poster-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .status-badge {
        position: absolute;
        top: 0.65rem;
        left: 0.65rem;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 0.25rem 0.6rem;
        border-radius: 0.35rem;
        color: #fff;
    }
    .mode-pill {
        display: inline-block;
        background-color: #27a399;
        color: #fff;
        font-size: 0.7rem;
        font-weight: 700;
        padding: 0.12rem 0.55rem;
        border-radius: 0.3rem;
        margin-bottom: 0.4rem;
    }
    .btn-detail-kp {
        background-color: #f39c12;
        border: none;
        color: #fff;
        font-weight: 600;
        font-size: 0.82rem;
        padding: 0.45rem 0.75rem;
        border-radius: 0.35rem;
    }
    .btn-detail-kp:hover {
        background-color: #d98218;
        color: #fff;
    }
</style>
@endpush

@section('content')
<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="{{ route('kompetensi.katalog.index') }}"
       class="quick-pill text-decoration-none {{ request('tab') !== 'saya' ? 'active' : '' }}">
        <i class='bx bx-grid-alt me-1'></i> Semua Webinar &amp; Pelatihan
    </a>
    <a href="{{ route('kompetensi.katalog.index', ['tab' => 'saya']) }}"
       class="quick-pill text-decoration-none {{ request('tab') === 'saya' ? 'active' : '' }}">
        <i class='bx bx-user-check me-1'></i> Pelatihan Saya
    </a>
    <a href="{{ route('kompetensi.sertifikat.index') }}"
       class="quick-pill text-decoration-none">
        <i class='bx bx-download me-1'></i> Download Sertifikat
    </a>
</div>

<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('kompetensi.katalog.index') }}" class="row g-3 align-items-end">
            @if (request('tab'))
                <input type="hidden" name="tab" value="{{ request('tab') }}">
            @endif

            <div class="col-md-3">
                <label for="tanggal_awal" class="form-label small text-muted mb-1">Tanggal Awal</label>
                <input type="date"
                       id="tanggal_awal"
                       name="tanggal_awal"
                       value="{{ request('tanggal_awal') }}"
                       class="form-control">
            </div>

            <div class="col-md-3">
                <label for="tanggal_akhir" class="form-label small text-muted mb-1">Tanggal Akhir</label>
                <input type="date"
                       id="tanggal_akhir"
                       name="tanggal_akhir"
                       value="{{ request('tanggal_akhir') }}"
                       class="form-control">
            </div>

            <div class="col-md-4">
                <label for="judul" class="form-label small text-muted mb-1">Judul</label>
                <input type="text"
                       id="judul"
                       name="judul"
                       value="{{ request('judul') }}"
                       class="form-control"
                       placeholder="Cari judul webinar / pelatihan...">
            </div>

            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary" style="background-color: var(--kp-indigo); border-color: var(--kp-indigo);">
                    <i class='bx bx-search me-1'></i> Cari Data
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row g-4">
    @forelse ($trainings as $item)
        @php
            $statusText = $item->status ?? 'Selesai';
            $badgeColor = match (strtolower($statusText)) {
                'belum dimulai', 'upcoming', 'draft' => '#e11d48',
                'berjalan', 'aktif', 'ongoing' => '#2563eb',
                default => '#16a34a',
            };
            $posterUrl = !empty($item->poster_url)
                ? asset($item->poster_url)
                : asset('images/logo-bkpsdm.jpg');
        @endphp

        <div class="col-sm-6 col-lg-3">
            <div class="event-card h-100 d-flex flex-column">
                <div class="event-poster-wrap">
                    <span class="status-badge" style="background-color: {{ $badgeColor }};">
                        {{ $statusText }}
                    </span>
                    <img src="{{ $posterUrl }}" alt="{{ $item->judul }}">
                </div>

                <div class="p-3 d-flex flex-column flex-grow-1">
                    <div>
                        <span class="mode-pill">{{ $item->jenis_pelatihan ?? 'Online' }}</span>
                    </div>

                    <h2 class="h6 fw-bold text-uppercase mb-1" style="color: #1e1b4b; line-height: 1.35;">
                        {{ $item->judul }}
                    </h2>

                    @if (!empty($item->total_jp))
                        <div class="small fw-semibold text-muted mb-1">
                            ({{ $item->total_jp }} JP) {{ $item->penyelenggara ?? 'BKPSDM Kab. Kulon Progo' }}
                        </div>
                    @endif

                    <p class="small text-muted mb-3" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                        {{ $item->deskripsi }}
                    </p>

                    <div class="mt-auto pt-2 border-top">
                        <div class="text-muted mb-2" style="font-size: 0.72rem;">
                            <i class='bx bx-calendar me-1'></i>
                            {{ $item->jadwal_label ?? ($item->tanggal_mulai ?? 'Jadwal Tersedia') }}
                        </div>

                        <a href="{{ route('kompetensi.katalog.show', $item->id) }}"
                           class="btn btn-detail-kp w-100 text-center text-decoration-none">
                            <i class='bx bx-check-circle me-1'></i> Detail Webinar &amp; Pelatihan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-3 p-5 text-center text-muted">
                <i class='bx bx-folder-open fs-1 mb-2'></i>
                <div class="fw-semibold">Belum ada webinar atau pelatihan yang cocok dengan filter.</div>
            </div>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $trainings->links() }}
</div>
@endsection