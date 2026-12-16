@extends('layouts.app')
@section('title', 'Status Pengajuan Tugas Belajar')

@section('content')
@php $items = $studyLeaves ?? ($pengajuanList ?? collect()); @endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Status Pengajuan Tugas Belajar</h4>
        <p class="text-muted mb-0">Pantau tahap verifikasi dan perbarui dokumen jika diminta perbaikan.</p>
    </div>
    <a href="{{ route('tubel.pengajuan.create') }}" class="btn btn-kp">
        <i class="bx bx-plus me-1"></i> Pengajuan Baru
    </a>
</div>

@forelse($items as $item)
    <div class="card mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                <div>
                    <h5 class="fw-bold mb-1">{{ $item->perguruan_tinggi ?? 'Perguruan Tinggi' }} — {{ $item->program_studi ?? 'Program Studi' }}</h5>
                    <small class="text-muted">Jenjang: {{ $item->jenjang ?? '-' }} • Diajukan: {{ $item->created_at?->translatedFormat('d M Y') ?? '-' }}</small>
                </div>
                <span class="badge bg-soft-plum fs-6">{{ $item->status_pengajuan ?? 'Diproses' }}</span>
            </div>

            @if(!empty($item->catatan_verifikator))
                <div class="alert alert-warning py-2 small mb-3">
                    <strong>Catatan Verifikator:</strong> {{ $item->catatan_verifikator }}
                </div>
            @endif

            @if(!empty($item->documents) && count($item->documents) > 0)
                <h6 class="fw-bold small text-uppercase text-muted mb-2">Daftar Dokumen & Re-upload</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Jenis Dokumen</th>
                                <th>Status</th>
                                <th style="width: 340px;">Unggah Ulang (PDF)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($item->documents as $doc)
                                <tr>
                                    <td>{{ $doc->jenis_dokumen ?? ($doc->nama_dokumen ?? 'Dokumen PDF') }}</td>
                                    <td><span class="badge bg-secondary bg-opacity-10 text-dark">{{ $doc->status ?? 'Terunggah' }}</span></td>
                                    <td>
                                        <form action="{{ route('tubel.dokumen.reupload', $doc->id) }}" method="POST" enctype="multipart/form-data" class="d-flex gap-2">
                                            @csrf
                                            <input type="file" name="file_dokumen" accept="application/pdf" class="form-control form-control-sm" required>
                                            <button type="submit" class="btn btn-sm btn-outline-primary text-nowrap">Upload</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@empty
    <div class="card">
        <div class="card-body text-center py-5 text-muted">
            Belum ada pengajuan Tugas Belajar yang tercatat.
            <div class="mt-3">
                <a href="{{ route('tubel.pengajuan.create') }}" class="btn btn-kp">Ajukan Sekarang</a>
            </div>
        </div>
    </div>
@endforelse
@endsection