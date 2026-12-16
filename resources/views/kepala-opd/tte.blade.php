@extends('layouts.app')
@section('title', 'ACC TTE Sertifikat')

@section('content')
@php
    $badge = ['Menunggu TTE' => 'bg-warning text-dark', 'Ditandatangani' => 'bg-success', 'Ditolak' => 'bg-danger'];
@endphp
<div>
    <h1 class="h4 fw-bold mb-1">ACC TTE Sertifikat</h1>
    <p class="text-muted small mb-3">Persetujuan elektronik sertifikat pelatihan penyelenggaraan {{ auth()->user()->opd?->nama_opd ?? 'OPD Anda' }}.</p>

    <ul class="nav nav-pills mb-3">
        @foreach ($statusList as $st)
            <li class="nav-item"><a class="nav-link {{ $status === $st ? 'active' : '' }}" href="{{ route('kepala-opd.tte.index', ['status' => $st]) }}">
                {{ $st }} <span class="badge bg-light text-dark">{{ $ringkasan[$st] ?? 0 }}</span></a></li>
        @endforeach
    </ul>

    <div class="card border-0 shadow-sm rounded-4"><div class="card-body">
        @if ($status === 'Menunggu TTE' && $antrean->isNotEmpty())
            <form id="massal" method="POST" action="{{ route('kepala-opd.tte.setujui') }}" class="mb-3 d-flex gap-2 align-items-center"
                  onsubmit="return confirm('Setujui (ACC TTE) sertifikat yang dipilih?')">
                @csrf
                <button class="btn btn-success btn-sm"><i class='bx bx-check-shield me-1'></i> Setujui yang dipilih</button>
                <span class="small text-muted">Pastikan daftar peserta sudah Anda periksa.</span>
            </form>
        @endif

        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light"><tr>
                    @if ($status === 'Menunggu TTE')<th style="width:32px"><input type="checkbox" class="form-check-input" id="cekSemua"></th>@endif
                    <th>Peserta</th><th>Pelatihan</th><th>JP</th><th>Status</th>
                    @if ($status === 'Menunggu TTE')<th style="min-width:260px">Tolak</th>@endif
                    @if ($status === 'Ditandatangani')<th>Nomor</th><th></th>@endif
                </tr></thead>
                <tbody>
                @forelse ($antrean as $p)
                    @php $c = $p->certificate; @endphp
                    <tr>
                        @if ($status === 'Menunggu TTE')<td><input type="checkbox" class="form-check-input cek" name="ids[]" value="{{ $p->id }}" form="massal"></td>@endif
                        <td><div class="fw-semibold">{{ $p->user->name }}</div><div class="small text-muted">{{ $p->user->nip ?: $p->user->email }}</div></td>
                        <td class="small">{{ $p->training->judul }}</td>
                        <td>{{ $p->training->total_jp }}</td>
                        <td><span class="badge {{ $badge[$p->status_tte] ?? 'bg-secondary' }}">{{ $p->status_tte }}</span>
                            @if ($p->catatan_tte)<div class="small text-muted">{{ $p->catatan_tte }}</div>@endif</td>
                        @if ($status === 'Menunggu TTE')
                            <td>
                                <form method="POST" action="{{ route('kepala-opd.tte.tolak', $p->id) }}" class="d-flex gap-1">
                                    @csrf
                                    <input type="text" name="catatan_tte" class="form-control form-control-sm" maxlength="500" placeholder="Alasan penolakan" required>
                                    <button class="btn btn-sm btn-outline-danger" title="Tolak"><i class='bx bx-x'></i></button>
                                </form>
                            </td>
                        @endif
                        @if ($status === 'Ditandatangani')
                            <td class="small">{{ $c?->nomor_sertifikat }}</td>
                            <td>@if ($c)<a href="{{ route('kompetensi.sertifikat.unduh', $c->id) }}" target="_blank" class="btn btn-sm btn-outline-primary">Lihat</a>@endif</td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $antrean->links() }}
    </div></div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('cekSemua')?.addEventListener('change', e =>
        document.querySelectorAll('.cek').forEach(c => c.checked = e.target.checked));
</script>
@endpush
