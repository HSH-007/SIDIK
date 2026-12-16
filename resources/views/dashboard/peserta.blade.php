@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div>
    <a href="{{ route('kompetensi.katalog.index') }}" class="card mb-4 overflow-hidden d-block border-0 shadow-sm">
        <img src="{{ asset('images/banner-kp-corpu.gif') }}" alt="Kulon Progo Corporate University" class="img-fluid w-100 d-block">
    </a>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Halo, {{ $user->name }}</h1>
            <p class="text-muted mb-0 small">
                @if ($user->role === 'umum') Peserta Umum · {{ $user->email }}
                @else NIP {{ $user->nip ?: '-' }} · {{ $user->jabatan ?: 'ASN' }} · {{ $user->opd?->nama_opd ?? 'Kabupaten Kulon Progo' }} @endif
            </p>
        </div>
        <a href="{{ route('kompetensi.katalog.index') }}" class="btn btn-primary"><i class='bx bx-search-alt me-1'></i> Cari Pelatihan</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">@include('dashboard._kartu', ['label' => 'Pelatihan diikuti', 'nilai' => $jumlahIkut, 'ikon' => 'bx-book-open', 'tautan' => route('kompetensi.ruang-belajar.index')])</div>
        <div class="col-6 col-lg-3">@include('dashboard._kartu', ['label' => 'Dinyatakan lulus', 'nilai' => $jumlahLulus, 'ikon' => 'bx-medal', 'warna' => 'success'])</div>
        <div class="col-6 col-lg-3">@include('dashboard._kartu', ['label' => 'Total JP bersertifikat', 'nilai' => $totalJp, 'ikon' => 'bx-time-five', 'warna' => 'warning'])</div>
        <div class="col-6 col-lg-3">@include('dashboard._kartu', ['label' => 'Sertifikat terbit', 'nilai' => $sertifikat->count(), 'ikon' => 'bx-certification', 'warna' => 'info', 'tautan' => route('kompetensi.sertifikat.index')])</div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100"><div class="card-body">
                <h2 class="h6 fw-bold mb-3">Lanjutkan Belajar</h2>
                @forelse ($berjalan as $e)
                    <a href="{{ route('kompetensi.ruang-belajar.index', ['katalog' => $e->training_id]) }}" class="d-block text-decoration-none text-reset mb-3">
                        <div class="d-flex justify-content-between"><span class="fw-semibold small">{{ $e->training->judul }}</span>
                            <span class="small text-muted">{{ $e->status_pendaftaran === 'Menunggu Verifikasi' ? 'Menunggu verifikasi' : (int) $e->progres_persen . '%' }}</span></div>
                        <div class="progress" style="height:6px"><div class="progress-bar bg-success" style="width: {{ (int) $e->progres_persen }}%"></div></div>
                    </a>
                @empty
                    <p class="text-muted small mb-0">Belum ada pelatihan berjalan. Pilih pelatihan dari katalog.</p>
                @endforelse
            </div></div>
        </div>
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 h-100"><div class="card-body">
                <h2 class="h6 fw-bold mb-3">Jadwal Terdekat</h2>
                @forelse ($jadwal as $s)
                    <div class="d-flex gap-3 mb-2">
                        <div class="text-center" style="min-width:48px"><div class="fw-bold">{{ $s->tanggal->format('d') }}</div><div class="small text-muted">{{ $s->tanggal->locale('id')->translatedFormat('M') }}</div></div>
                        <div class="small"><div class="fw-semibold">{{ $s->judul }}</div>
                            <div class="text-muted">{{ \Illuminate\Support\Str::limit($s->training->judul, 40) }}{{ $s->jam_mulai ? ' · ' . substr($s->jam_mulai, 0, 5) : '' }}</div></div>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Tidak ada sesi terjadwal.</p>
                @endforelse
            </div></div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4"><div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h6 fw-bold mb-0">Pelatihan Dibuka untuk Anda</h2>
            <a href="{{ route('kompetensi.katalog.index') }}" class="small text-decoration-none">Semua pelatihan &rarr;</a>
        </div>
        <div class="row g-3">
            @forelse ($terbuka as $t)
                @php $sisa = $t->kuota > 0 ? max(0, $t->kuota - $t->terisi_count) : null; @endphp
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('kompetensi.katalog.show', $t->id) }}" class="card h-100 border text-decoration-none text-reset">
                        <div class="card-body">
                            <div class="mb-1">
                                <span class="badge bg-primary-subtle text-primary-emphasis">{{ $t->jenis_pelatihan }}</span>
                                <span class="badge {{ $t->isKhusus() ? 'bg-warning text-dark' : 'bg-success-subtle text-success-emphasis' }}">{{ $t->kategori_kelas }}</span>
                            </div>
                            <div class="fw-semibold small">{{ $t->judul }}</div>
                            <div class="small text-muted mt-1">{{ $t->tanggal_mulai->format('d/m/Y') }} · {{ $t->total_jp }} JP{{ $sisa !== null ? ' · sisa ' . $sisa . ' kursi' : '' }}</div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12 text-muted small">Belum ada pelatihan baru yang dibuka untuk Anda.</div>
            @endforelse
        </div>
    </div></div>

    @if ($sertifikat->isNotEmpty())
        <div class="card border-0 shadow-sm rounded-4 mb-4"><div class="card-body">
            <h2 class="h6 fw-bold mb-3">Sertifikat Terbaru</h2>
            @foreach ($sertifikat->take(3) as $c)
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom small">
                    <div><div class="fw-semibold">{{ $c->enrollment->training->judul }}</div><div class="text-muted">{{ $c->nomor_sertifikat }} · {{ $c->jumlah_jp }} JP</div></div>
                    <a href="{{ route('kompetensi.sertifikat.unduh', $c->id) }}" target="_blank" class="btn btn-sm btn-outline-primary">Lihat</a>
                </div>
            @endforeach
        </div></div>
    @endif
</div>
@endsection
