@extends('layouts.app')

@section('title', $training->judul)

@section('content')
<div class="mb-3">
    <a href="{{ route('kompetensi.katalog.index') }}" class="btn btn-sm btn-outline-secondary rounded-3">
        <i class='bx bx-arrow-back me-1'></i> Kembali ke Katalog
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
            <img src="{{ !empty($training->poster_url) ? asset($training->poster_url) : asset('images/logo-bkpsdm.jpg') }}"
                 alt="{{ $training->judul }}"
                 class="w-100"
                 style="max-height: 440px; object-fit: cover;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-primary">{{ $training->jenis_pelatihan ?? 'Online' }}</span>
                    <span class="badge bg-success">{{ $training->status ?? 'Aktif' }}</span>
                </div>
                <div class="small text-muted">
                    <div><i class='bx bx-time-five me-1'></i> <strong>Bobot:</strong> {{ $training->total_jp ?? 0 }} JP</div>
                    @if (!empty($training->jadwal_label))
                        <div class="mt-1"><i class='bx bx-calendar me-1'></i> <strong>Jadwal:</strong> {{ $training->jadwal_label }}</div>
                    @endif
                    @if (!empty($training->lokasi_atau_link))
                        <div class="mt-1"><i class='bx bx-map-pin me-1'></i> <strong>Tempat / Akses:</strong> {{ $training->lokasi_atau_link }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3 p-4 mb-4">
            <div class="text-uppercase small fw-bold mb-1" style="color: var(--kp-indigo);">
                {{ $training->kategori ?? 'Pengembangan Kompetensi' }}
            </div>
            <h1 class="h4 fw-bold mb-3">{{ $training->judul }}</h1>
            <p class="text-secondary">{{ $training->deskripsi }}</p>

            @if (!empty($training->narasumber))
                <div class="border-top pt-3 mt-3">
                    <div class="fw-semibold small text-muted mb-1">Narasumber / Moderator</div>
                    <div class="small">{{ $training->narasumber }}</div>
                </div>
            @endif

            <div class="border-top pt-3 mt-4 d-flex flex-wrap gap-2">
                @if ($isEnrolled)
                    <a href="{{ route('kompetensi.ruang-belajar.index', ['training_id' => $training->id]) }}"
                       class="btn btn-primary rounded-3"
                       style="background-color: var(--kp-indigo); border-color: var(--kp-indigo);">
                        <i class='bx bx-play-circle me-1'></i> Masuk Ruang Belajar
                    </a>
                @else
                    <form method="POST" action="{{ route('kompetensi.katalog.enroll', $training->id) }}">
                        @csrf
                        <button type="submit"
                                class="btn btn-primary rounded-3"
                                style="background-color: var(--kp-indigo); border-color: var(--kp-indigo);">
                            <i class='bx bx-user-plus me-1'></i> Daftar Pelatihan / Webinar
                        </button>
                    </form>
                @endif

                @if (!empty($training->tautan_eksternal))
                    <a href="{{ $training->tautan_eksternal }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn btn-outline-primary rounded-3">
                        <i class='bx bx-link-external me-1'></i> Buka Tautan Program
                    </a>
                @endif
            </div>
        </div>

        @if ($modules->isNotEmpty())
            <div class="card border-0 shadow-sm rounded-3 p-4">
                <h2 class="h6 fw-bold mb-3">Materi &amp; Tahapan Pembelajaran</h2>
                <div class="list-group list-group-flush">
                    @foreach ($modules as $index => $mod)
                        <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <div>
                                <span class="badge bg-light text-dark me-2">{{ $index + 1 }}</span>
                                <span class="fw-semibold">{{ $mod->judul ?? $mod->nama_modul ?? 'Modul' }}</span>
                            </div>
                            <span class="small text-muted">{{ $mod->durasi ?? '' }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection