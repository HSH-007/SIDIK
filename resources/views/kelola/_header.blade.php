<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <a href="{{ route('kompetensi.katalog.show', $training->id) }}" class="small text-decoration-none">&larr; {{ $training->judul }}</a>
        <h1 class="h4 fw-bold mb-0 mt-1">{{ $judulHalaman }}</h1>
        <div class="small text-muted">
            {{ $training->jenis_pelatihan }} · Kelas {{ $training->kategori_kelas }} · {{ $training->tanggal_mulai->format('d/m/Y') }} – {{ $training->tanggal_selesai->format('d/m/Y') }}
        </div>
    </div>
    <ul class="nav nav-pills">
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('kelola.peserta.*') ? 'active' : '' }}" href="{{ route('kelola.peserta.index', $training->id) }}">Peserta</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('kelola.materi.*') ? 'active' : '' }}" href="{{ route('kelola.materi.index', $training->id) }}">Materi</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('kelola.presensi.*') ? 'active' : '' }}" href="{{ route('kelola.presensi.index', $training->id) }}">Presensi</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('kelola.soal.*') ? 'active' : '' }}" href="{{ route('kelola.soal.index', $training->id) }}">Soal &amp; Tes</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('kelola.hasil.*') ? 'active' : '' }}" href="{{ route('kelola.hasil.index', $training->id) }}">Hasil</a></li>
    </ul>
</div>
@if ($errors->any())
    <div class="alert alert-danger small"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif
