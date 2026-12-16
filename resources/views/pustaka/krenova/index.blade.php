@extends('layouts.app')
@section('title', 'Ide KRENOVA')

@section('content')
@php
    $badge = ['Diusulkan' => 'bg-secondary', 'Dikurasi' => 'bg-info text-dark', 'Dikembangkan' => 'bg-primary', 'Masuk KRENOVA' => 'bg-success', 'Ditolak' => 'bg-danger'];
@endphp
<div>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h4 fw-bold mb-0">Ide KRENOVA</h1>
            <div class="small text-muted">Kreativitas, Inovasi, dan Masa Depan — gagasan dari arsip pelatihan, dikurasi bersama BAPPERIDA.</div>
        </div>
        <div class="d-flex gap-2">
            @if ($bisaKurasi)<a href="{{ route('pustaka.krenova.export', request()->query()) }}" class="btn btn-outline-success"><i class='bx bx-download me-1'></i> Unduh CSV</a>@endif
            <a href="{{ route('pustaka.krenova.create') }}" class="btn btn-primary"><i class='bx bx-plus me-1'></i> Ajukan Ide</a>
        </div>
    </div>

    <div class="row g-2 mb-3">
        @foreach ($statusList as $st)
            <div class="col-6 col-md"><a class="text-decoration-none" href="{{ route('pustaka.krenova.index', ['status' => $st]) }}">
                <div class="card border-0 shadow-sm"><div class="card-body py-2 px-3"><div class="small text-muted">{{ $st }}</div><div class="h5 mb-0">{{ $ringkasan[$st] ?? 0 }}</div></div></div></a></div>
        @endforeach
    </div>

    <div class="card border-0 shadow-sm rounded-4"><div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-4"><input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari judul / gagasan / masalah"></div>
            <div class="col-md-3"><select name="status" class="form-select form-select-sm"><option value="">Semua status</option>
                @foreach ($statusList as $st)<option @selected(request('status') === $st)>{{ $st }}</option>@endforeach</select></div>
            <div class="col-md-3"><select name="opd_id" class="form-select form-select-sm"><option value="">Semua OPD pengusul</option>
                @foreach ($opds as $o)<option value="{{ $o->id }}" @selected(request('opd_id') == $o->id)>{{ $o->singkatan ?: $o->nama_opd }}</option>@endforeach</select></div>
            <div class="col-auto d-flex align-items-center"><div class="form-check"><input class="form-check-input" type="checkbox" name="saya" value="1" id="saya" @checked(request()->boolean('saya'))><label class="form-check-label small" for="saya">Ide saya</label></div></div>
            <div class="col-auto"><button class="btn btn-sm btn-outline-primary">Filter</button></div>
        </form>

        <div class="table-responsive"><table class="table align-middle">
            <thead class="table-light"><tr><th>Ide</th><th>Pengusul</th><th>Sumber arsip</th><th>Tanggal</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($ide as $i)
                <tr>
                    <td><a href="{{ route('pustaka.krenova.show', $i->id) }}" class="fw-semibold text-decoration-none">{{ \Illuminate\Support\Str::limit($i->judul_ide, 70) }}</a></td>
                    <td class="small">{{ $i->pengusul?->name }}<div class="text-muted">{{ $i->opd?->singkatan ?? '-' }}</div></td>
                    <td class="small">@if ($i->pustaka)<a href="{{ route('pustaka.show', $i->pustaka_id) }}">{{ \Illuminate\Support\Str::limit($i->pustaka->judul, 45) }}</a>@else {{ $i->sumber_arsip }} @endif</td>
                    <td class="small">{{ $i->created_at->format('d/m/Y') }}</td>
                    <td><span class="badge {{ $badge[$i->status_kurasi] ?? 'bg-secondary' }}">{{ $i->status_kurasi }}</span></td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada ide.</td></tr>
            @endforelse
            </tbody>
        </table></div>
        {{ $ide->links() }}
    </div></div>
</div>
@endsection
