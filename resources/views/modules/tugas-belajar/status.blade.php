@extends('layouts.app')
@section('title', 'Status Pengajuan Tugas Belajar')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Status Pengajuan Tugas Belajar</h4>
    <p class="text-muted mb-0">Pantau progres verifikasi berkas, catatan perbaikan, dan penerbitan SK Tugas Belajar.</p>
</div>

@if(!$studyLeave)
    <div class="card">
        <div class="card-body text-center py-5">
            <p class="text-muted mb-3">Anda belum memiliki pengajuan Tugas Belajar.</p>
            <a href="{{ route('tubel.pengajuan.create') }}" class="btn btn-primary">Buat Pengajuan Baru</a>
        </div>
    </div>
@else
    <!-- Ringkasan Pengajuan -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                <div>
                    <span class="text-muted small">Nomor Registrasi</span>
                    <h5 class="fw-bold text-primary mb-0">{{ $studyLeave->nomor_registrasi }}</h5>
                </div>
                <span class="badge bg-label-primary fs-6">{{ $studyLeave->status_pengajuan }}</span>
            </div>

            <div class="row g-3 small">
                <div class="col-md-4"><strong>Jenjang & Pendanaan:</strong> {{ $studyLeave->jenjang_studi }} ({{ $studyLeave->jenis_pendanaan }})</div>
                <div class="col-md-4"><strong>Perguruan Tinggi:</strong> {{ $studyLeave->universitas_tujuan }}</div>
                <div class="col-md-4"><strong>Program Studi:</strong> {{ $studyLeave->program_studi }} ({{ $studyLeave->akreditasi_prodi }})</div>
            </div>

            @if($studyLeave->catatan_verifikasi)
                <div class="alert alert-warning mt-3 mb-0">
                    <strong>Catatan Verifikator:</strong> {{ $studyLeave->catatan_verifikasi }}
                </div>
            @endif
        </div>
    </div>

    <div class="row g-4">
        <!-- Tabel Status Dokumen -->
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header"><h5 class="mb-0">Status Verifikasi Dokumen</h5></div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Dokumen</th>
                                <th>Status</th>
                                <th>Aksi / Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($studyLeave->documents as $doc)
                                <tr>
                                    <td>
                                        <div class="fw-medium">{{ $doc->jenis_dokumen }}</div>
                                        @if($doc->catatan)
                                            <small class="text-danger">{{ $doc->catatan }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($doc->status_verifikasi === 'Lolos Verifikasi')
                                            <span class="badge bg-label-success">Lolos</span>
                                        @elseif($doc->status_verifikasi === 'Perlu Diperbaiki')
                                            <span class="badge bg-label-danger">Perlu Diperbaiki</span>
                                        @else
                                            <span class="badge bg-label-secondary">Menunggu</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="btn btn-xs btn-outline-primary mb-1">Lihat</a>
                                        @if($doc->status_verifikasi === 'Perlu Diperbaiki')
                                            <form action="{{ route('tubel.dokumen.reupload', $doc->id) }}" method="POST" enctype="multipart/form-data" class="mt-1">
                                                @csrf
                                                <div class="input-group input-group-sm">
                                                    <input type="file" name="file_revisi" accept="application/pdf" class="form-control" required>
                                                    <button class="btn btn-warning" type="submit">Unggah</button>
                                                </div>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Log Aktivitas -->
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header"><h5 class="mb-0">Log Aktivitas Pengajuan</h5></div>
                <div class="card-body">
                    <ul class="timeline mb-0">
                        @foreach($studyLeave->logs as $log)
                            <li class="timeline-item timeline-item-transparent mb-3">
                                <span class="timeline-point timeline-point-primary"></span>
                                <div class="timeline-event">
                                    <div class="d-flex justify-content-between">
                                        <h6 class="mb-1">{{ $log->aktivitas }}</h6>
                                        <small class="text-muted">{{ $log->created_at->format('d M Y, H:i') }}</small>
                                    </div>
                                    <p class="mb-1 small text-muted">Oleh: {{ $log->actor->name ?? 'Sistem' }}</p>
                                    @if($log->keterangan)
                                        <p class="mb-0 small">{{ $log->keterangan }}</p>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection