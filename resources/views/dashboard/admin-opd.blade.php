@extends('layouts.app')
@section('title', 'Dashboard Admin OPD')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Dashboard Admin OPD</h4>
    <p class="text-muted mb-0">{{ $user->opd->nama_opd ?? 'Unit Kerja OPD' }}</p>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <small class="text-muted d-block">Pegawai ASN di OPD</small>
                <h3 class="fw-bold mb-0 mt-1">{{ $jumlahPegawai }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <small class="text-muted d-block">Menunggu Verifikasi Tugas Belajar OPD</small>
                <h3 class="fw-bold mb-0 mt-1">{{ $menungguVerifikasiTubel }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body d-flex flex-wrap gap-2">
        <a href="{{ route('kompetensi.kelola.index') }}" class="btn btn-primary">Kelola Pelatihan OPD</a>
        <a href="{{ route('kompetensi.peserta.index') }}" class="btn btn-outline-primary">Verifikasi Peserta</a>
        <a href="{{ route('tubel.verifikasi.index') }}" class="btn btn-outline-secondary">Verifikasi Tugas Belajar</a>
    </div>
</div>
@endsection