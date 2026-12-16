@extends('layouts.app')
@section('title', 'Katalog Pembelajaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Katalog Pembelajaran</h4>
        <p class="text-muted mb-0">Temukan program diklat, webinar, dan pengembangan kompetensi ASN & Umum.</p>
    </div>
    @if(in_array(auth()->user()->role, ['admin_opd', 'superadmin']))
        <a href="{{ route('kompetensi.kelola.index') }}" class="btn btn-primary">
            <i class="bx bx-plus me-1"></i> Kelola Pelatihan
        </a>
    @endif
</div>

<!-- Filter Pencarian -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('kompetensi.katalog.index') }}" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul atau topik pelatihan...">
            </div>
            <div class="col-md-3">
                <select name="kategori" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('kategori') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="jenis" class="form-select">
                    <option value="">Semua Jenis</option>
                    @foreach(['Mandiri', 'Webinar', 'Pelatihan Teknis', 'Klasikal', 'Blended'] as $jenis)
                        <option value="{{ $jenis }}" {{ request('jenis') === $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-outline-primary"><i class="bx bx-search me-1"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

<!-- Daftar Pelatihan -->
<div class="row g-4">
    @forelse($trainings as $training)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-label-primary">{{ $training->jenis_pelatihan }}</span>
                        <span class="badge bg-label-info">{{ $training->total_jp }} JP</span>
                    </div>
                    <h5 class="card-title mb-2">{{ $training->judul }}</h5>
                    <p class="card-text text-muted small flex-grow-1">
                        {{ Str::limit($training->deskripsi, 120) }}
                    </p>
                    <div class="border-top pt-3 mt-3 small text-muted">
                        <div class="mb-1"><i class="bx bx-calendar me-1"></i> {{ $training->tanggal_mulai->format('d M Y') }} – {{ $training->tanggal_selesai->format('d M Y') }}</div>
                        <div><i class="bx bx-building me-1"></i> {{ $training->opd->singkatan ?? 'BKPSDM' }} • Target: {{ $training->target_peserta }}</div>
                    </div>
                    <a href="{{ route('kompetensi.katalog.detail', $training->slug) }}" class="btn btn-primary mt-3 w-100">
                        Lihat Detail & Daftar
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5 text-muted">
                    Belum ada pelatihan yang sesuai dengan filter saat ini.
                </div>
            </div>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $trainings->links() }}
</div>
@endsection