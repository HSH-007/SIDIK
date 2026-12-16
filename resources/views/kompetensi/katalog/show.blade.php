@extends('layouts.app')

@section('title', $training->judul)

@push('styles')
<style>
    .ig-detail-4x5 { aspect-ratio: 4 / 5; width: 100%; border-radius: .9rem; overflow: hidden; background: #fff; border: 1px solid #e2dcf2; }
    .ig-detail-4x5 img { width: 100%; height: 100%; object-fit: cover; object-position: top center; }
    .tinymce-body img { max-width: 100%; height: auto; }
</style>
@endpush

@section('content')
@php
    $poster = !empty($training->poster_url) ? asset($training->poster_url) : asset('images/logo-bkpsdm.jpg');
    $fmt = fn ($d) => $d?->locale('id')->translatedFormat('j F Y');
@endphp

<div class="container" style="max-width: 1000px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('kompetensi.katalog.index') }}" class="btn btn-outline-secondary btn-sm">Kembali ke Katalog</a>
        @if ($bisaKelola)
            <div class="d-flex gap-2">
                <a href="{{ route('kelola.peserta.index', $training->id) }}" class="btn btn-primary btn-sm"><i class='bx bx-group me-1'></i> Kelola Peserta</a>
                <a href="{{ route('kelola.presensi.index', $training->id) }}" class="btn btn-outline-primary btn-sm"><i class='bx bx-list-check me-1'></i> Presensi</a>
                <a href="{{ route('kompetensi.katalog.edit', $training->id) }}" class="btn btn-outline-secondary btn-sm"><i class='bx bx-edit me-1'></i> Edit</a>
            </div>
        @endif
    </div>

    @if ($errors->any())
        <div class="alert alert-danger small">{{ $errors->first() }}</div>
    @endif

    <div class="card border-0 shadow-sm rounded-4"><div class="card-body p-4"><div class="row g-4">
        <div class="col-md-5"><div class="ig-detail-4x5"><img src="{{ $poster }}" alt="{{ $training->judul }}"></div></div>

        <div class="col-md-7">
            <div class="mb-2 d-flex flex-wrap gap-1">
                <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis">{{ $training->jenis_pelatihan }}</span>
                <span class="badge rounded-pill {{ $training->isKhusus() ? 'bg-warning text-dark' : 'bg-success-subtle text-success-emphasis' }}">
                    Kelas {{ $training->kategori_kelas }}
                </span>
                <span class="badge rounded-pill bg-light text-dark border">Untuk {{ $training->target_peserta }}</span>
                @if ($training->total_jp)<span class="badge rounded-pill bg-warning-subtle text-warning-emphasis">{{ $training->total_jp }} JP</span>@endif
                <span class="badge rounded-pill bg-secondary">{{ $training->status }}</span>
            </div>

            <h1 class="h3 fw-bold mb-2">{{ $training->judul }}</h1>
            <div class="small text-muted mb-1"><i class='bx bx-calendar me-1'></i>{{ $fmt($training->tanggal_mulai) }} – {{ $fmt($training->tanggal_selesai) }}</div>
            @if ($training->lokasi_atau_link)
                <div class="small text-muted mb-1"><i class='bx bx-map me-1'></i>{{ $training->lokasi_atau_link }}</div>
            @endif
            <div class="small text-muted mb-3"><i class='bx bx-buildings me-1'></i>{{ $training->opd?->nama_opd ?? '-' }}</div>

            <div class="small mb-3">
                <i class='bx bx-group me-1'></i>
                @if (is_null($sisaKuota))
                    {{ $terisi }} peserta terdaftar (kuota tidak terbatas)
                @else
                    {{ $terisi }} / {{ $training->kuota }} peserta · sisa <strong>{{ $sisaKuota }}</strong>
                @endif
            </div>

            @if ($training->category || $training->tujuanNasional->isNotEmpty() || $training->visiMisi->isNotEmpty() || $training->perangkatDaerah->isNotEmpty())
                <div class="small mb-3">
                    @if ($training->category)<div><strong>Kategori:</strong> {{ $training->category->nama_kategori }}</div>@endif
                    @if ($training->tujuanNasional->isNotEmpty())<div><strong>Tujuan Nasional:</strong> {{ $training->tujuanNasional->pluck('nama')->join('; ') }}</div>@endif
                    @if ($training->visiMisi->isNotEmpty())<div><strong>Visi-Misi Daerah:</strong> {{ $training->visiMisi->pluck('kode')->join(', ') }}</div>@endif
                    @if ($training->perangkatDaerah->isNotEmpty())<div><strong>Perangkat Daerah:</strong> {{ $training->perangkatDaerah->map(fn ($o) => $o->singkatan ?: $o->nama_opd)->join(', ') }}</div>@endif
                </div>
            @endif

            @if ($bisaKelola && $training->isKhusus())
                <div class="alert alert-warning py-2 small">
                    <i class='bx bx-key me-1'></i> Passcode kelas: <code class="fs-6">{{ $training->passcode }}</code>
                    <span class="text-muted">(hanya terlihat oleh pengelola)</span>
                </div>
            @endif

            <div class="tinymce-body mb-4">{!! $training->deskripsi !!}</div>

            {{-- Pendaftaran --}}
            @if ($enrollment)
                <button type="button" class="btn btn-success disabled">
                    <i class='bx bx-check-circle me-1'></i> {{ $enrollment->status_pendaftaran }}
                </button>
            @elseif ($alasanTidakBisa)
                <div class="alert alert-secondary small mb-0">{{ $alasanTidakBisa }}</div>
            @else
                <form method="POST" action="{{ route('kompetensi.katalog.enroll', $training->id) }}" class="row g-2 align-items-end">
                    @csrf
                    @if ($training->isKhusus())
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold mb-1">Passcode kelas khusus</label>
                            <input type="text" name="passcode" class="form-control" maxlength="50" autocomplete="off" required>
                        </div>
                    @endif
                    <div class="col-auto">
                        <button class="btn btn-primary text-white fw-semibold px-4">
                            <i class='bx bx-user-plus me-1'></i> Daftar Pelatihan
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div></div></div>

    {{-- Presensi peserta --}}
    @if ($enrollment && $enrollment->status_pendaftaran === 'Diterima' && $sessions->isNotEmpty())
        <div class="card border-0 shadow-sm rounded-4 mt-3"><div class="card-body p-4">
            <h2 class="h6 fw-bold mb-3"><i class='bx bx-list-check me-1'></i> Presensi Saya</h2>
            @foreach ($sessions as $s)
                @php
                    $saya = $kehadiranSaya[$s->id] ?? null;
                    $sudah = $saya && $saya->status_kehadiran !== 'Alpha';
                    $tutup = $s->alasanTutup();
                @endphp
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 py-2 border-bottom">
                    <div>
                        <div class="fw-semibold">{{ $s->judul }}</div>
                        <div class="small text-muted">{{ $s->tanggal->format('d/m/Y') }}{{ $s->jam_mulai ? ' · ' . substr($s->jam_mulai, 0, 5) . '–' . ($s->jam_selesai ? substr($s->jam_selesai, 0, 5) : '') : '' }}</div>
                    </div>
                    @if ($sudah)
                        <span class="badge {{ $saya->status_kehadiran === 'Hadir' ? 'bg-success' : 'bg-info text-dark' }}">{{ $saya->status_kehadiran }}</span>
                    @elseif (! $tutup)
                        <form method="POST" action="{{ route('kompetensi.katalog.presensi', $training->id) }}" class="d-flex gap-2">
                            @csrf
                            <input type="hidden" name="sesi_id" value="{{ $s->id }}">
                            <input type="text" name="kode" class="form-control form-control-sm text-uppercase" maxlength="8" placeholder="Kode presensi" autocomplete="off" required style="width:150px">
                            <button class="btn btn-sm btn-success">Hadir</button>
                        </form>
                    @else
                        <span class="small text-muted">{{ $saya ? 'Alpha · ' : '' }}{{ $tutup }}</span>
                    @endif
                </div>
            @endforeach
        </div></div>
    @endif
</div>
@endsection
