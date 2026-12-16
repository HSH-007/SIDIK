@extends('layouts.app')
@section('title', 'Hasil — ' . $training->judul)

@section('content')
@php
    $judulHalaman = 'Hasil Peserta & Evaluasi';
    $badge = ['Diterima' => 'bg-info text-dark', 'Lulus' => 'bg-success', 'Tidak Lulus' => 'bg-danger'];
    $bintang = fn ($v) => $v === null ? '-' : number_format($v, 2, ',', '.');
@endphp
<div>
    @include('kelola._header')

    <div class="row g-2 mb-3">
        <div class="col-6 col-md-3"><div class="card border-0 shadow-sm"><div class="card-body py-2 px-3"><div class="small text-muted">Peserta aktif</div><div class="h5 mb-0">{{ $peserta->count() }}</div></div></div></div>
        <div class="col-6 col-md-3"><div class="card border-0 shadow-sm"><div class="card-body py-2 px-3"><div class="small text-muted">Lulus</div><div class="h5 mb-0">{{ $lulus }}</div></div></div></div>
        <div class="col-6 col-md-2"><div class="card border-0 shadow-sm"><div class="card-body py-2 px-3"><div class="small text-muted">Materi</div><div class="h5 mb-0">{{ $bintang($rata->materi) }}</div></div></div></div>
        <div class="col-6 col-md-2"><div class="card border-0 shadow-sm"><div class="card-body py-2 px-3"><div class="small text-muted">Narasumber</div><div class="h5 mb-0">{{ $bintang($rata->narasumber) }}</div></div></div></div>
        <div class="col-12 col-md-2"><div class="card border-0 shadow-sm"><div class="card-body py-2 px-3"><div class="small text-muted">Penyelenggaraan</div><div class="h5 mb-0">{{ $bintang($rata->penyelenggaraan) }}</div></div></div></div>
    </div>
    <div class="small text-muted mb-3">Rata-rata evaluasi skala 1–5 dari {{ $rata->n }} responden.</div>

    <div class="card border-0 shadow-sm rounded-4 mb-3"><div class="card-body">
        <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
            <h2 class="h6 fw-bold mb-0">Nilai &amp; Kelulusan (KKM {{ (float) $training->kkm_posttest }})</h2>
            <div class="d-flex gap-2">
                <a class="btn btn-sm btn-outline-secondary" href="{{ route('pustaka.create', ['training' => $training->id]) }}"><i class='bx bx-archive-in me-1'></i> Arsipkan ke Pustaka</a>
                <form method="POST" action="{{ route('kelola.hasil.ajukan', $training->id) }}" onsubmit="return confirm('Ajukan sertifikat peserta Lulus ke Kepala OPD untuk ACC TTE?')">@csrf
                    <button class="btn btn-sm btn-primary" @disabled($bisaDiajukan === 0)><i class='bx bx-send me-1'></i> Ajukan Sertifikat ke Kepala OPD ({{ $bisaDiajukan }})</button></form>
                <form method="POST" action="{{ route('kelola.hasil.sinkron', $training->id) }}">@csrf
                    <button class="btn btn-sm btn-outline-secondary" title="Hitung ulang status Lulus/Tidak Lulus">Hitung ulang kelulusan</button></form>
                <a class="btn btn-sm btn-outline-success" href="{{ route('kelola.hasil.export', $training->id) }}"><i class='bx bx-download me-1'></i> Unduh CSV</a>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-sm align-middle">
                <thead class="table-light"><tr><th>Peserta</th><th class="text-center">Pre</th><th class="text-center">Post (terbaik)</th><th class="text-center">Percobaan</th><th class="text-center">Hadir</th><th class="text-center">Evaluasi</th><th>Status</th><th>Progres</th><th>Sertifikat</th></tr></thead>
                <tbody>
                @forelse ($peserta as $e)
                    <tr>
                        <td><div class="fw-semibold">{{ $e->user->name }}</div><div class="small text-muted">{{ $e->user->opd?->singkatan ?? '-' }}</div></td>
                        <td class="text-center">{{ $e->nilai_pretest ?? '-' }}</td>
                        <td class="text-center">{{ $e->nilai_posttest ?? '-' }}</td>
                        <td class="text-center">{{ $e->percobaan_posttest }}/{{ $training->maks_percobaan_posttest }}</td>
                        <td class="text-center">{{ $totalSesi > 0 ? round($e->hadir_count / $totalSesi * 100) . '%' : '-' }}</td>
                        <td class="text-center">{!! $e->sudah_evaluasi ? '✔' : '<span class="text-muted">–</span>' !!}</td>
                        <td><span class="badge {{ $badge[$e->status_pendaftaran] ?? 'bg-light text-dark' }}">{{ $e->status_pendaftaran }}</span></td>
                        <td style="min-width:110px"><div class="progress" style="height:8px"><div class="progress-bar" style="width:{{ (int) $e->progres_persen }}%"></div></div><span class="small text-muted">{{ (int) $e->progres_persen }}%</span></td>
                        <td class="small">
                            @php $c = $e->certificate; @endphp
                            @if (! $c) <span class="text-muted">{{ $e->status_pendaftaran === 'Lulus' ? 'Belum diajukan' : '-' }}</span>
                            @elseif ($c->ditandatangani())
                                <a href="{{ route('kompetensi.sertifikat.unduh', $c->id) }}" target="_blank" class="badge bg-success text-decoration-none">PDF ✔</a>
                            @elseif ($c->status_tte === 'Ditolak')
                                <span class="badge bg-danger" title="{{ $c->catatan_tte }}">Ditolak</span>
                            @else <span class="badge bg-warning text-dark">Menunggu TTE</span> @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-muted py-4">Belum ada peserta aktif.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div></div>

    <div class="card border-0 shadow-sm rounded-4"><div class="card-body">
        <h2 class="h6 fw-bold mb-3">Saran &amp; Masukan Peserta</h2>
        @forelse ($saran as $s)
            <div class="border-start border-3 ps-3 mb-2 small">{{ $s }}</div>
        @empty
            <p class="text-muted small mb-0">Belum ada saran.</p>
        @endforelse
    </div></div>
</div>
@endsection
