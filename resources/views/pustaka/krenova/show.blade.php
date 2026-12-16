@extends('layouts.app')
@section('title', $ide->judul_ide)

@section('content')
@php $badge = ['Diusulkan' => 'bg-secondary', 'Dikurasi' => 'bg-info text-dark', 'Dikembangkan' => 'bg-primary', 'Masuk KRENOVA' => 'bg-success', 'Ditolak' => 'bg-danger']; @endphp
<div class="container" style="max-width: 980px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('pustaka.krenova.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Ide KRENOVA</a>
        @if ($bisaUbah)
            <div class="d-flex gap-2">
                <a href="{{ route('pustaka.krenova.edit', $ide->id) }}" class="btn btn-sm btn-outline-secondary"><i class='bx bx-edit me-1'></i> Ubah</a>
                <form method="POST" action="{{ route('pustaka.krenova.destroy', $ide->id) }}" onsubmit="return confirm('Hapus ide ini?')">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger"><i class='bx bx-trash'></i></button></form>
            </div>
        @endif
    </div>

    <div class="row g-3 mb-5">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4"><div class="card-body p-4">
                <span class="badge {{ $badge[$ide->status_kurasi] ?? 'bg-secondary' }} mb-2">{{ $ide->status_kurasi }}</span>
                <h1 class="h4 fw-bold">{{ $ide->judul_ide }}</h1>
                <div class="small text-muted mb-3">
                    {{ $ide->pengusul?->name }} · {{ $ide->opd?->nama_opd ?? '-' }} · {{ $ide->created_at->format('d/m/Y') }}<br>
                    Sumber: @if ($ide->pustaka)<a href="{{ route('pustaka.show', $ide->pustaka_id) }}">{{ $ide->pustaka->judul }}</a>@else {{ $ide->sumber_arsip }} @endif
                </div>
                <h2 class="h6 fw-bold">Masalah / kebutuhan</h2>
                <p style="white-space: pre-line;">{{ $ide->masalah }}</p>
                <h2 class="h6 fw-bold">Gagasan inovasi</h2>
                <p class="mb-0" style="white-space: pre-line;">{{ $ide->gagasan }}</p>
                @if ($ide->catatan_kurasi)
                    <div class="alert alert-light border mt-3 mb-0 small"><strong>Catatan kurator:</strong> {{ $ide->catatan_kurasi }}</div>
                @endif
            </div></div>
        </div>

        <div class="col-lg-4">
            @if ($bisaKurasi)
                <div class="card border-0 shadow-sm rounded-4 mb-3"><div class="card-body">
                    <h2 class="h6 fw-bold mb-3"><i class='bx bx-check-shield me-1'></i> Kurasi</h2>
                    @if ($errors->any())<div class="alert alert-danger small py-2">{{ $errors->first() }}</div>@endif
                    <form method="POST" action="{{ route('pustaka.krenova.kurasi', $ide->id) }}">
                        @csrf
                        <select name="status_kurasi" class="form-select form-select-sm mb-2">
                            @foreach ($statusList as $st)<option @selected(old('status_kurasi', $ide->status_kurasi) === $st)>{{ $st }}</option>@endforeach
                        </select>
                        <textarea name="catatan" rows="3" class="form-control form-control-sm mb-2" maxlength="2000" placeholder="Catatan (wajib untuk Ditolak / Masuk KRENOVA)">{{ old('catatan') }}</textarea>
                        <button class="btn btn-sm btn-primary w-100">Simpan Status</button>
                    </form>
                </div></div>
            @endif

            <div class="card border-0 shadow-sm rounded-4"><div class="card-body">
                <h2 class="h6 fw-bold mb-3">Riwayat</h2>
                @foreach ($ide->riwayat as $r)
                    <div class="small mb-2 pb-2 border-bottom">
                        <span class="badge {{ $badge[$r->status_kurasi] ?? 'bg-secondary' }}">{{ $r->status_kurasi }}</span>
                        <span class="text-muted">{{ $r->created_at->format('d/m/Y H:i') }} · {{ $r->pelaku?->name }}</span>
                        @if ($r->catatan)<div class="mt-1">{{ $r->catatan }}</div>@endif
                    </div>
                @endforeach
            </div></div>
        </div>
    </div>
</div>
@endsection
