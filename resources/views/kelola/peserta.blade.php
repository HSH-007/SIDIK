@extends('layouts.app')
@section('title', 'Kelola Peserta — ' . $training->judul)

@section('content')
@php
    $judulHalaman = 'Kelola Peserta';
    $badge = [
        'Menunggu Verifikasi' => 'bg-warning text-dark', 'Diterima' => 'bg-success', 'Ditolak' => 'bg-danger',
        'Lulus' => 'bg-primary', 'Tidak Lulus' => 'bg-secondary',
    ];
@endphp
<div>
    @include('kelola._header')

    <div class="row g-2 mb-3">
        @foreach ($statusList as $st)
            <div class="col-6 col-md">
                <a href="{{ route('kelola.peserta.index', [$training->id, 'status' => $st]) }}" class="text-decoration-none">
                    <div class="card border-0 shadow-sm"><div class="card-body py-2 px-3">
                        <div class="small text-muted">{{ $st }}</div>
                        <div class="h5 mb-0">{{ $ringkasan[$st] ?? 0 }}</div>
                    </div></div>
                </a>
            </div>
        @endforeach
        <div class="col-6 col-md">
            <div class="card border-0 shadow-sm"><div class="card-body py-2 px-3">
                <div class="small text-muted">Kuota</div>
                <div class="h5 mb-0">{{ $training->kuota > 0 ? $training->terisi() . '/' . $training->kuota : '∞' }}</div>
            </div></div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4"><div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-5"><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / NIP / email"></div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua status</option>
                    @foreach ($statusList as $st)<option @selected(request('status') === $st)>{{ $st }}</option>@endforeach
                </select>
            </div>
            <div class="col-auto"><button class="btn btn-outline-primary">Filter</button></div>
            <div class="col text-end">
                <a class="btn btn-outline-success" href="{{ route('kelola.peserta.export', array_merge(['id' => $training->id], request()->only('status', 'q'))) }}">
                    <i class='bx bx-download me-1'></i> Unduh CSV
                </a>
            </div>
        </form>

        {{-- Aksi massal: checkbox di tabel tersambung lewat atribut form="bulkForm" --}}
        <form id="bulkForm" method="POST" action="{{ route('kelola.peserta.verifikasi', $training->id) }}" class="row g-2 align-items-center mb-3 p-2 bg-light rounded-3">
            @csrf
            <div class="col-md-5"><input type="text" name="catatan" class="form-control form-control-sm" maxlength="500" placeholder="Catatan (wajib bila menolak)"></div>
            <div class="col-auto">
                <button name="aksi" value="Diterima" class="btn btn-sm btn-success">Terima terpilih</button>
                <button name="aksi" value="Ditolak" class="btn btn-sm btn-danger">Tolak terpilih</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width:32px"><input type="checkbox" id="cekSemua" class="form-check-input"></th>
                        <th>Peserta</th><th>Perangkat Daerah</th><th class="text-center">Hadir</th><th>Status</th><th style="min-width:260px">Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($peserta as $e)
                    <tr>
                        <td><input type="checkbox" class="form-check-input cek" name="ids[]" value="{{ $e->id }}" form="bulkForm"></td>
                        <td>
                            <div class="fw-semibold">{{ $e->user->name }}</div>
                            <div class="small text-muted">{{ $e->user->nip ?: $e->user->email }} @if ($e->user->role === 'umum')<span class="badge bg-light text-dark border">Umum</span>@endif</div>
                        </td>
                        <td class="small">{{ $e->user->opd?->singkatan ?? '-' }}</td>
                        <td class="text-center small">{{ $e->hadir_count }}/{{ $totalSesi }}</td>
                        <td>
                            <span class="badge {{ $badge[$e->status_pendaftaran] ?? 'bg-light text-dark' }}">{{ $e->status_pendaftaran }}</span>
                            @if ($e->catatan_verifikator)<div class="small text-muted">{{ $e->catatan_verifikator }}</div>@endif
                        </td>
                        <td>
                            @if (in_array($e->status_pendaftaran, ['Lulus', 'Tidak Lulus'], true))
                                <span class="small text-muted">Status akhir</span>
                            @else
                                <form method="POST" action="{{ route('kelola.peserta.verifikasi', $training->id) }}" class="d-flex gap-1">
                                    @csrf
                                    <input type="hidden" name="ids[]" value="{{ $e->id }}">
                                    <input type="text" name="catatan" class="form-control form-control-sm" maxlength="500" placeholder="Catatan">
                                    <button name="aksi" value="Diterima" class="btn btn-sm btn-outline-success" title="Terima"><i class='bx bx-check'></i></button>
                                    <button name="aksi" value="Ditolak" class="btn btn-sm btn-outline-danger" title="Tolak"><i class='bx bx-x'></i></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada peserta.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $peserta->links() }}
    </div></div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('cekSemua')?.addEventListener('change', e =>
        document.querySelectorAll('.cek').forEach(c => c.checked = e.target.checked));
</script>
@endpush
