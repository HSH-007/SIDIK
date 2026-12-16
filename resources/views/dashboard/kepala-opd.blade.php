@extends('layouts.app')
@section('title', 'Dashboard Kepala OPD')

@section('content')
<div>
    <div class="mb-4">
        <h1 class="h4 fw-bold mb-1">Dashboard Kepala OPD</h1>
        <p class="text-muted mb-0 small">{{ $user->name }} · {{ $user->opd?->nama_opd ?? '-' }}</p>
    </div>

    @if (! $opdId)
        <div class="alert alert-warning">Akun Anda belum terhubung ke OPD, sehingga antrean ACC TTE tidak dapat ditampilkan. Hubungi Superadmin.</div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">@include('dashboard._kartu', ['label' => 'Menunggu ACC TTE', 'nilai' => $stat['menunggu'], 'ikon' => 'bx-pen', 'warna' => 'warning', 'tautan' => route('kepala-opd.tte.index')])</div>
        <div class="col-6 col-lg-3">@include('dashboard._kartu', ['label' => 'Sudah ditandatangani', 'nilai' => $stat['ditandatangani'], 'ikon' => 'bx-check-shield', 'warna' => 'success', 'tautan' => route('kepala-opd.tte.index', ['status' => 'Ditandatangani'])])</div>
        <div class="col-6 col-lg-3">@include('dashboard._kartu', ['label' => 'Pelatihan berjalan', 'nilai' => $stat['pelatihan_berjalan'], 'ikon' => 'bx-chalkboard'])</div>
        <div class="col-6 col-lg-3">@include('dashboard._kartu', ['label' => 'Peserta lulus / aktif', 'nilai' => $stat['lulus'] . ' / ' . $stat['peserta_aktif'], 'ikon' => 'bx-medal', 'warna' => 'info'])</div>
    </div>

    <div class="row g-3">
        <div class="col-lg-6"><div class="card border-0 shadow-sm rounded-4 h-100"><div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">Antrean per Pelatihan</h2>
                @if ($stat['menunggu'] > 0)<a href="{{ route('kepala-opd.tte.index') }}" class="btn btn-sm btn-primary">Tinjau &amp; ACC</a>@endif
            </div>
            @forelse ($antrean as $a)
                <div class="d-flex justify-content-between small py-1 border-bottom">
                    <span>{{ \Illuminate\Support\Str::limit($a->training->judul, 50) }} <span class="text-muted">· {{ $a->training->total_jp }} JP</span></span>
                    <span class="badge bg-warning text-dark">{{ $a->n }} sertifikat</span>
                </div>
            @empty <p class="small text-muted mb-0">Tidak ada sertifikat yang menunggu persetujuan.</p> @endforelse
        </div></div></div>

        <div class="col-lg-6"><div class="card border-0 shadow-sm rounded-4 h-100"><div class="card-body">
            <h2 class="h6 fw-bold mb-3">Terakhir Anda Tandatangani</h2>
            @forelse ($terbaru as $p)
                <div class="d-flex justify-content-between small py-1 border-bottom">
                    <span><strong>{{ $p->user->name }}</strong> <span class="text-muted">· {{ \Illuminate\Support\Str::limit($p->training->judul, 34) }}</span></span>
                    <span class="text-muted">{{ $p->tte_signed_at?->format('d/m/Y') }}</span>
                </div>
            @empty <p class="small text-muted mb-0">Belum ada sertifikat yang ditandatangani.</p> @endforelse
        </div></div></div>
    </div>
</div>
@endsection
