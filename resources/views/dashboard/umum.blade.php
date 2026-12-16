@extends('layouts.app')
@section('title', 'Dashboard Pengguna Umum')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Selamat Datang, {{ $user->name }}</h4>
    <p class="text-muted mb-0">Portal pembelajaran dan pengembangan kompetensi terbuka SIDIK BKPSDM Kulon Progo.</p>
</div>

<div class="card mb-4">
    <div class="card-header"><h5 class="mb-0">Pelatihan Terbuka untuk Umum</h5></div>
    <div class="card-body">
        <div class="row g-3">
            @forelse($pelatihanTerbuka as $pelatihan)
                <div class="col-md-6 col-lg-4">
                    <div class="border rounded p-3 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge bg-label-info mb-2">{{ $pelatihan->total_jp }} JP</span>
                            <h6 class="fw-semibold">{{ $pelatihan->judul }}</h6>
                            <p class="text-muted small mb-3">{{ \Illuminate\Support\Str::limit($pelatihan->deskripsi, 90) }}</p>
                        </div>
                        <a href="{{ route('kompetensi.katalog.detail', $pelatihan->slug) }}" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
                    </div>
                </div>
            @empty
                <div class="col-12 text-muted small">Belum ada pelatihan terbuka untuk umum saat ini.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection