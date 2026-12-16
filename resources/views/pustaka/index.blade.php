@extends('layouts.app')
@section('title', 'Pustaka Arsip Pelatihan')

@section('content')
@php $u = auth()->user(); @endphp
<div>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h4 fw-bold mb-0">Pustaka</h1>
            <div class="small text-muted">Arsip hasil pelatihan (prajabatan, kepemimpinan, teknis), modul, regulasi, dan kajian.</div>
        </div>
        <div class="d-flex gap-2">
            @if ($u->isPegawai())<a href="{{ route('pustaka.krenova.index') }}" class="btn btn-outline-primary"><i class='bx bx-bulb me-1'></i> Ide KRENOVA</a>@endif
            @if ($u->isPengelolaPelatihan())<a href="{{ route('pustaka.create') }}" class="btn btn-primary"><i class='bx bx-upload me-1'></i> Unggah Arsip</a>@endif
        </div>
    </div>

    <form method="GET" class="card border-0 shadow-sm rounded-4 mb-3"><div class="card-body row g-2">
        <div class="col-md-4"><input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari judul, penulis, ringkasan…"></div>
        <div class="col-md-2"><select name="kategori" class="form-select form-select-sm"><option value="">Semua jenis pustaka</option>
            @foreach (\App\Models\Pustaka::KATEGORI as $k)<option @selected(request('kategori') === $k)>{{ $k }}</option>@endforeach</select></div>
        <div class="col-md-2"><select name="jenis_arsip" class="form-select form-select-sm"><option value="">Semua jenis arsip</option>
            @foreach (\App\Models\Pustaka::JENIS_ARSIP as $j)<option value="{{ $j }}" @selected(request('jenis_arsip') === $j)>{{ ucfirst($j) }}</option>@endforeach</select></div>
        <div class="col-md-2"><select name="tahun" class="form-select form-select-sm"><option value="">Semua tahun</option>
            @foreach ($tahunList as $t)<option @selected(request('tahun') == $t)>{{ $t }}</option>@endforeach</select></div>
        <div class="col-md-2 d-grid"><button class="btn btn-sm btn-primary">Cari</button></div>
        <div class="col-md-3"><select name="category_id" class="form-select form-select-sm"><option value="">Semua kategori materi</option>
            @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(request('category_id') == $c->id)>{{ $c->nama_kategori }}</option>@endforeach</select></div>
        <div class="col-md-3"><select name="tujuan_nasional_id" class="form-select form-select-sm"><option value="">Semua tujuan nasional</option>
            @foreach ($tujuanNasional as $x)<option value="{{ $x->id }}" @selected(request('tujuan_nasional_id') == $x->id)>{{ \Illuminate\Support\Str::limit($x->nama, 55) }}</option>@endforeach</select></div>
        <div class="col-md-3"><select name="visi_misi_id" class="form-select form-select-sm"><option value="">Semua visi-misi daerah</option>
            @foreach ($visiMisi as $x)<option value="{{ $x->id }}" @selected(request('visi_misi_id') == $x->id)>{{ $x->kode }} — {{ \Illuminate\Support\Str::limit($x->uraian, 40) }}</option>@endforeach</select></div>
        <div class="col-md-3"><select name="opd_id" class="form-select form-select-sm"><option value="">Semua perangkat daerah</option>
            @foreach ($opds as $x)<option value="{{ $x->id }}" @selected(request('opd_id') == $x->id)>{{ $x->singkatan ?: $x->nama_opd }}</option>@endforeach</select></div>
        <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="potensi_krenova" value="1" id="pk" @checked(request()->boolean('potensi_krenova'))>
            <label class="form-check-label small" for="pk">Hanya yang berpotensi KRENOVA</label></div></div>
    </div></form>

    <div class="row g-3 mb-3">
        @forelse ($pustaka as $p)
            <div class="col-md-6 col-xl-4">
                <div class="card border-0 shadow-sm rounded-4 h-100"><div class="card-body d-flex flex-column">
                    <div class="mb-2 d-flex flex-wrap gap-1">
                        <span class="badge bg-primary-subtle text-primary-emphasis">{{ $p->kategori_pustaka }}</span>
                        @if ($p->jenis_arsip)<span class="badge bg-light text-dark border">{{ ucfirst($p->jenis_arsip) }}</span>@endif
                        @if ($p->potensi_krenova)<span class="badge bg-warning text-dark"><i class='bx bx-bulb'></i> Potensi KRENOVA</span>@endif
                    </div>
                    <a href="{{ route('pustaka.show', $p->id) }}" class="fw-semibold text-decoration-none text-reset">{{ $p->judul }}</a>
                    <div class="small text-muted mt-1">{{ $p->penulis_atau_inovator }} · {{ $p->tahun_terbit }} · {{ $p->opd?->singkatan ?? $p->opd?->nama_opd ?? '-' }}</div>
                    @if ($p->ringkasan)<p class="small mt-2 mb-2">{{ \Illuminate\Support\Str::limit($p->ringkasan, 130) }}</p>@endif
                    <div class="mt-auto pt-2 d-flex justify-content-between align-items-center small text-muted">
                        <span>{{ $p->category?->nama_kategori }}</span>
                        <span>{{ $p->ide_krenova_count }} ide · {{ $p->jumlah_unduhan }}× unduh</span>
                    </div>
                </div></div>
            </div>
        @empty
            <div class="col-12"><div class="card border-0 shadow-sm rounded-4"><div class="card-body text-center text-muted py-5">Belum ada arsip yang sesuai.</div></div></div>
        @endforelse
    </div>
    {{ $pustaka->links() }}
</div>
@endsection
