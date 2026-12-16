@extends('layouts.app')
@section('title', 'Sertifikat & Akumulasi JP')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Sertifikat Digital & Akumulasi JP</h4>
    <p class="text-muted mb-0">
        Total JP Terverifikasi TTE Anda: <strong class="text-primary">{{ auth()->user()->totalJpTerkumpul() }} Jam Pelajaran</strong>
    </p>
</div>

<div class="card">
    <div class="table-responsive text-nowrap">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>No. Sertifikat</th>
                    <th>Program Pelatihan</th>
                    <th>JP</th>
                    <th>Tanggal Terbit</th>
                    <th>Status TTE</th>
                    <th>Token Verifikasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($certificates as $cert)
                    <tr>
                        <td class="fw-semibold">{{ $cert->nomor_sertifikat }}</td>
                        <td>{{ $cert->enrollment->training->judul }}</td>
                        <td><span class="badge bg-label-info">{{ $cert->jumlah_jp }} JP</span></td>
                        <td>{{ \Carbon\Carbon::parse($cert->tanggal_terbit)->format('d M Y') }}</td>
                        <td>
                            @if($cert->status_tte === 'Ditandatangani')
                                <span class="badge bg-success">Ditandatangani (TTE)</span>
                            @elseif($cert->status_tte === 'Ditolak')
                                <span class="badge bg-danger">Ditolak</span>
                            @else
                                <span class="badge bg-warning text-dark">Menunggu TTE</span>
                            @endif
                        </td>
                        <td><code>{{ Str::limit($cert->tte_hash_token, 16) }}</code></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada sertifikat pelatihan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection