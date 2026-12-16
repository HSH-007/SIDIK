@extends('layouts.app')
@section('title', 'Sertifikat Saya')

@section('content')
<div>
    <h1 class="h4 fw-bold mb-3">Sertifikat Saya</h1>

    @forelse ($peserta as $e)
        @php $c = $e->certificate; @endphp
        <div class="card border-0 shadow-sm rounded-4 mb-3"><div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="fw-semibold">{{ $e->training->judul }}</div>
                <div class="small text-muted">{{ $e->training->jenis_pelatihan }} · {{ $e->training->total_jp }} JP</div>
                @if ($c && $c->ditandatangani())
                    <div class="small mt-1">No. <strong>{{ $c->nomor_sertifikat }}</strong> · terbit {{ $c->tanggal_terbit->format('d/m/Y') }}</div>
                @endif
            </div>
            <div class="text-end">
                @if ($c && $c->ditandatangani())
                    <span class="badge bg-success mb-2">Sudah ditandatangani</span><br>
                    <a href="{{ route('kompetensi.sertifikat.unduh', $c->id) }}" target="_blank" class="btn btn-sm btn-primary"><i class='bx bx-show me-1'></i> Lihat</a>
                    <a href="{{ route('kompetensi.sertifikat.unduh', [$c->id, 'unduh' => 1]) }}" class="btn btn-sm btn-outline-primary"><i class='bx bx-download me-1'></i> Unduh PDF</a>
                @elseif ($c && $c->status_tte === 'Ditolak')
                    <span class="badge bg-danger">Perlu perbaikan</span>
                    <div class="small text-muted mt-1">Penyelenggara akan mengajukan ulang.</div>
                @elseif ($c)
                    <span class="badge bg-warning text-dark">Menunggu persetujuan Kepala OPD</span>
                @else
                    <span class="badge bg-secondary">Menunggu pengajuan penyelenggara</span>
                @endif
            </div>
        </div></div>
    @empty
        <div class="card border-0 shadow-sm rounded-4"><div class="card-body text-center py-5 text-muted">
            Belum ada sertifikat. Sertifikat tersedia setelah Anda dinyatakan <strong>Lulus</strong> dan disahkan Kepala OPD.
            <div class="mt-3"><a href="{{ route('kompetensi.ruang-belajar.index') }}" class="btn btn-outline-primary btn-sm">Ke Ruang Belajar</a></div>
        </div></div>
    @endforelse
</div>
@endsection
