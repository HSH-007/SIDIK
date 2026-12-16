@extends('layouts.app')
@section('title', $p->judul)

@section('content')
<div class="container" style="max-width: 980px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('pustaka.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Pustaka</a>
        <div class="d-flex gap-2">
            @if ($bisaKelola || $bisaKurasi)
                <form method="POST" action="{{ route('pustaka.potensi', $p->id) }}">@csrf
                    <button class="btn btn-sm {{ $p->potensi_krenova ? 'btn-warning' : 'btn-outline-warning' }}"><i class='bx bx-bulb me-1'></i>{{ $p->potensi_krenova ? 'Cabut tanda potensi KRENOVA' : 'Tandai potensi KRENOVA' }}</button></form>
            @endif
            @if ($bisaKelola)
                <a href="{{ route('pustaka.edit', $p->id) }}" class="btn btn-sm btn-outline-secondary"><i class='bx bx-edit me-1'></i> Edit</a>
                <form method="POST" action="{{ route('pustaka.destroy', $p->id) }}" onsubmit="return confirm('Hapus arsip ini? Ide KRENOVA terkait tetap tersimpan.')">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger"><i class='bx bx-trash'></i></button></form>
            @endif
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-3"><div class="card-body p-4">
        <div class="mb-2 d-flex flex-wrap gap-1">
            <span class="badge bg-primary-subtle text-primary-emphasis">{{ $p->kategori_pustaka }}</span>
            @if ($p->jenis_arsip)<span class="badge bg-light text-dark border">{{ ucfirst($p->jenis_arsip) }}</span>@endif
            @if ($p->potensi_krenova)<span class="badge bg-warning text-dark"><i class='bx bx-bulb'></i> Potensi KRENOVA</span>@endif
            @if ($p->terbuka_umum)<span class="badge bg-success-subtle text-success-emphasis">Terbuka untuk umum</span>@endif
        </div>
        <h1 class="h4 fw-bold">{{ $p->judul }}</h1>
        <div class="small text-muted mb-3">{{ $p->penulis_atau_inovator }} · {{ $p->tahun_terbit }} · {{ $p->opd?->nama_opd ?? '-' }}</div>
        @if ($p->ringkasan)<p style="white-space: pre-line;">{{ $p->ringkasan }}</p>@endif

        <dl class="row small mb-3">
            @if ($p->category)<dt class="col-sm-3">Kategori materi</dt><dd class="col-sm-9">{{ $p->category->nama_kategori }}</dd>@endif
            @if ($p->training)<dt class="col-sm-3">Pelatihan sumber</dt><dd class="col-sm-9"><a href="{{ route('kompetensi.katalog.show', $p->training->id) }}">{{ $p->training->judul }}</a></dd>@endif
            @if ($p->tujuanNasional->isNotEmpty())<dt class="col-sm-3">Tujuan nasional</dt><dd class="col-sm-9">{{ $p->tujuanNasional->pluck('nama')->join('; ') }}</dd>@endif
            @if ($p->visiMisi->isNotEmpty())<dt class="col-sm-3">Visi-misi daerah</dt><dd class="col-sm-9">{{ $p->visiMisi->map(fn ($v) => $v->kode . ' — ' . \Illuminate\Support\Str::limit($v->uraian, 80))->join('; ') }}</dd>@endif
            @if ($p->perangkatDaerah->isNotEmpty())<dt class="col-sm-3">Perangkat daerah terkait</dt><dd class="col-sm-9">{{ $p->perangkatDaerah->map(fn ($o) => $o->singkatan ?: $o->nama_opd)->join(', ') }}</dd>@endif
            <dt class="col-sm-3">Diunggah</dt><dd class="col-sm-9">{{ $p->uploader?->name ?? '-' }} · {{ $p->created_at->format('d/m/Y') }} · {{ $p->jumlah_unduhan }}× diunduh</dd>
        </dl>

        <a href="{{ route('pustaka.unduh', $p->id) }}" class="btn btn-primary"><i class='bx bx-download me-1'></i> {{ $p->file_dokumen ? 'Unduh Dokumen' : 'Buka Tautan' }}</a>
    </div></div>

    <div class="card border-0 shadow-sm rounded-4 mb-5"><div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h6 fw-bold mb-0"><i class='bx bx-bulb me-1'></i> Ide KRENOVA dari arsip ini ({{ $p->ideKrenova->count() }})</h2>
            @if ($bisaAjukanIde)<a href="{{ route('pustaka.krenova.create', ['pustaka' => $p->id]) }}" class="btn btn-sm btn-outline-primary">Ajukan ide</a>@endif
        </div>
        @forelse ($p->ideKrenova as $i)
            <div class="d-flex justify-content-between small py-2 border-bottom">
                <a href="{{ route('pustaka.krenova.show', $i->id) }}" class="text-decoration-none">{{ $i->judul_ide }} <span class="text-muted">· {{ $i->pengusul?->name }}</span></a>
                <span class="badge bg-secondary">{{ $i->status_kurasi }}</span>
            </div>
        @empty
            <p class="small text-muted mb-0">Belum ada ide. Dari arsip ini, apa inovasi yang dapat dikembangkan?</p>
        @endforelse
    </div></div>
</div>
@endsection
