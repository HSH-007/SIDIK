@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">{{ $semua ? 'Dashboard Superadmin' : 'Dashboard Admin OPD' }}</h1>
            <p class="text-muted mb-0 small">{{ $user->name }} · {{ $semua ? 'BKPSDM (PIC SiDiK)' : ($user->opd?->nama_opd ?? '-') }}</p>
        </div>
        <a href="{{ route('kompetensi.katalog.create') }}" class="btn btn-primary"><i class='bx bx-plus me-1'></i> Tambah Pelatihan</a>
    </div>

    @if ($tanpaOpd)
        <div class="alert alert-warning">Akun Anda belum terhubung ke OPD. Hubungi Superadmin untuk melengkapi data OPD.</div>
    @endif

    @unless ($tanpaOpd)

    @if (! empty($peringatan))
        <div class="alert alert-warning small">
            <strong>Perlu dilengkapi:</strong>
            <ul class="mb-0">@foreach ($peringatan as [$teks, $url])<li>{{ $teks }} <a href="{{ $url }}">Buka</a></li>@endforeach</ul>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">@include('dashboard._kartu', ['label' => 'Pelatihan aktif', 'nilai' => $stat['pelatihan_aktif'] . ' / ' . $stat['pelatihan_total'], 'ikon' => 'bx-chalkboard', 'tautan' => route('kompetensi.katalog.index')])</div>
        <div class="col-6 col-lg-3">@include('dashboard._kartu', ['label' => 'Peserta aktif', 'nilai' => $stat['peserta_aktif'], 'ikon' => 'bx-group', 'warna' => 'info'])</div>
        <div class="col-6 col-lg-3">@include('dashboard._kartu', ['label' => 'Menunggu verifikasi', 'nilai' => $stat['menunggu_verifikasi'], 'ikon' => 'bx-user-check', 'warna' => 'warning'])</div>
        <div class="col-6 col-lg-3">@include('dashboard._kartu', ['label' => 'Lulus', 'nilai' => $stat['lulus'], 'ikon' => 'bx-medal', 'warna' => 'success'])</div>
        <div class="col-6 col-lg-3">@include('dashboard._kartu', ['label' => 'Perlu diajukan TTE', 'nilai' => $stat['perlu_diajukan'], 'ikon' => 'bx-send', 'warna' => 'danger'])</div>
        <div class="col-6 col-lg-3">@include('dashboard._kartu', ['label' => 'Menunggu ACC Kepala OPD', 'nilai' => $stat['menunggu_tte'], 'ikon' => 'bx-time', 'warna' => 'warning'])</div>
        <div class="col-6 col-lg-3">@include('dashboard._kartu', ['label' => 'Sertifikat terbit', 'nilai' => $stat['sertifikat_terbit'], 'ikon' => 'bx-certification', 'warna' => 'success'])</div>
        @if ($semua)
            <div class="col-6 col-lg-3">@include('dashboard._kartu', ['label' => 'OPD aktif', 'nilai' => $opdAktif, 'ikon' => 'bx-buildings', 'tautan' => route('superadmin.master.list', 'opd')])</div>
        @endif
    </div>

    {{-- Tindakan --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-4"><div class="card border-0 shadow-sm rounded-4 h-100"><div class="card-body">
            <h2 class="h6 fw-bold mb-3">Verifikasi pendaftar</h2>
            @forelse ($antreanVerifikasi as $a)
                <a href="{{ route('kelola.peserta.index', [$a->training_id, 'status' => 'Menunggu Verifikasi']) }}" class="d-flex justify-content-between small text-decoration-none py-1">
                    <span>{{ \Illuminate\Support\Str::limit($a->training->judul, 40) }}</span><span class="badge bg-warning text-dark">{{ $a->n }}</span></a>
            @empty <p class="small text-muted mb-0">Tidak ada antrean.</p> @endforelse
        </div></div></div>
        <div class="col-lg-4"><div class="card border-0 shadow-sm rounded-4 h-100"><div class="card-body">
            <h2 class="h6 fw-bold mb-3">Sertifikat siap diajukan</h2>
            @forelse ($antreanSertifikat as $a)
                <a href="{{ route('kelola.hasil.index', $a->training_id) }}" class="d-flex justify-content-between small text-decoration-none py-1">
                    <span>{{ \Illuminate\Support\Str::limit($a->training->judul, 40) }}</span><span class="badge bg-danger">{{ $a->n }}</span></a>
            @empty <p class="small text-muted mb-0">Semua peserta lulus sudah diajukan.</p> @endforelse
        </div></div></div>
        <div class="col-lg-4"><div class="card border-0 shadow-sm rounded-4 h-100"><div class="card-body">
            <h2 class="h6 fw-bold mb-3">Sesi hari ini</h2>
            @forelse ($sesiHariIni as $s)
                <a href="{{ route('kelola.presensi.rekap', [$s->training_id, $s->id]) }}" class="d-block small text-decoration-none py-1">
                    <strong>{{ $s->judul }}</strong> <span class="text-muted">· {{ \Illuminate\Support\Str::limit($s->training->judul, 30) }}</span>
                    <span class="badge {{ $s->presensi_dibuka ? 'bg-success' : 'bg-secondary' }}">{{ $s->presensi_dibuka ? 'dibuka' : 'ditutup' }}</span></a>
            @empty <p class="small text-muted mb-0">Tidak ada sesi hari ini.</p> @endforelse
        </div></div></div>
    </div>

    {{-- Analitik klasifikasi (Superadmin) --}}
    @if ($semua)
        <h2 class="h5 fw-bold mb-3">Sebaran Materi</h2>
        <div class="row g-3 mb-4">
            <div class="col-lg-6">@include('dashboard._bar', ['judul' => 'Per Kategori Materi', 'rows' => $perKategori])</div>
            <div class="col-lg-6">@include('dashboard._bar', ['judul' => 'Per Tujuan Nasional', 'rows' => $perTujuan, 'info' => 'Satu pelatihan dapat terhubung ke beberapa tujuan.'])</div>
            <div class="col-lg-6">@include('dashboard._bar', ['judul' => 'Per Visi-Misi Daerah', 'rows' => $perVisi])</div>
            <div class="col-lg-6">@include('dashboard._bar', ['judul' => 'Per OPD Penyelenggara', 'rows' => $perOpd])</div>
            <div class="col-lg-6">@include('dashboard._bar', ['judul' => 'Pendaftaran 6 Bulan Terakhir', 'rows' => $tren])</div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 h-100"><div class="card-body">
                    <h3 class="h6 fw-bold mb-3">Evaluasi Penyelenggaraan <span class="small fw-normal text-muted">({{ $eval->n }} responden, skala 1–5)</span></h3>
                    @foreach (['materi' => 'Materi', 'narasumber' => 'Narasumber', 'penyelenggaraan' => 'Penyelenggaraan'] as $k => $label)
                        <div class="d-flex justify-content-between small mb-1"><span>{{ $label }}</span><strong>{{ $eval->{$k} !== null ? number_format($eval->{$k}, 2, ',', '.') : '-' }}</strong></div>
                    @endforeach
                    <hr>
                    <h3 class="h6 fw-bold mb-2">Pustaka & KRENOVA</h3>
                    <div class="small d-flex justify-content-between"><span>Dokumen pustaka</span><strong>{{ $ringkasPustaka['pustaka'] }}</strong></div>
                    <div class="small d-flex justify-content-between"><span>Berpotensi KRENOVA</span><strong>{{ $ringkasPustaka['potensi'] }}</strong></div>
                    <div class="small d-flex justify-content-between"><span>Ide menunggu kurasi</span><strong>{{ $ringkasPustaka['ide_baru'] }}</strong></div>
                </div></div>
            </div>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 mb-4"><div class="card-body">
        <h2 class="h6 fw-bold mb-3">Pelatihan Terbaru</h2>
        <div class="table-responsive"><table class="table table-sm align-middle mb-0">
            <thead class="table-light"><tr><th>Pelatihan</th><th>Jenis</th><th>Kelas</th><th>Tanggal</th><th>Peserta</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($terbaru as $t)
                <tr>
                    <td class="small fw-semibold">{{ \Illuminate\Support\Str::limit($t->judul, 55) }}</td>
                    <td class="small">{{ $t->jenis_pelatihan }}</td>
                    <td><span class="badge {{ $t->isKhusus() ? 'bg-warning text-dark' : 'bg-success-subtle text-success-emphasis' }}">{{ $t->kategori_kelas }}</span></td>
                    <td class="small">{{ $t->tanggal_mulai->format('d/m/Y') }}</td>
                    <td class="small">{{ $t->terisi_count }}{{ $t->kuota > 0 ? '/' . $t->kuota : '' }}</td>
                    <td><span class="badge bg-secondary">{{ $t->status }}</span></td>
                    <td class="text-end"><a class="btn btn-sm btn-outline-primary py-0" href="{{ route('kelola.peserta.index', $t->id) }}">Kelola</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-3">Belum ada pelatihan.</td></tr>
            @endforelse
            </tbody>
        </table></div>
    </div></div>
    @endunless
</div>
@endsection
