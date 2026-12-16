<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Pelatihan &amp; Webinar — SIDIK BKPSDM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        :root {
            --kp-plum: #3b1c71;
            --kp-indigo: #5b21b6;
            --kp-gold: #d98218;
            --kp-gold-light: #fef3c7;
            --kp-soft: #f6f3fc;
        }
        body {
            background-color: var(--kp-soft);
            font-family: "Public Sans", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        .ig-thumb-4x5 {
            aspect-ratio: 4 / 5;
            width: 100%;
            overflow: hidden;
            background: #ede9f7;
        }
        .ig-thumb-4x5 img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
        }
    </style>
</head>
<body class="py-4">
<div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-0" style="color: var(--kp-plum);">Katalog Pelatihan &amp; Webinar</h1>
            <small class="text-muted">Poster kegiatan ditampilkan dalam ukuran seragam IG (4:5)</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('beranda') }}" class="btn btn-outline-secondary btn-sm">Beranda</a>
            @if (auth()->user()->isPengelolaPelatihan())
            <a href="{{ route('kompetensi.katalog.create') }}" class="btn btn-sm text-white fw-semibold">
                <i class='bx bx-plus me-1'></i> Tambah Pelatihan
            </a>
            @endif
        </div>
    </div>

    <form method="GET" action="{{ route('kompetensi.katalog.index') }}" class="row g-2 mb-4">
        <div class="col-md-4">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul atau deskripsi...">
        </div>
        <div class="col-md-2">
            <select name="category_id" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="jenis_pelatihan" class="form-select">
                <option value="">Semua Jenis</option>
                @foreach (\App\Models\Training::JENIS as $j)
                    <option @selected(request('jenis_pelatihan') === $j)>{{ $j }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="kategori_kelas" class="form-select">
                <option value="">Umum &amp; Khusus</option>
                @foreach (\App\Models\Training::KELAS as $k)
                    <option @selected(request('kategori_kelas') === $k)>{{ $k }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-primary text-white fw-semibold">Filter</button>
        </div>
        <div class="col-md-4">
            <select name="tujuan_nasional_id" class="form-select form-select-sm">
                <option value="">Semua Tujuan Nasional</option>
                @foreach ($tujuanNasional as $x)
                    <option value="{{ $x->id }}" @selected(request('tujuan_nasional_id') == $x->id)>{{ \Illuminate\Support\Str::limit($x->nama, 60) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <select name="visi_misi_id" class="form-select form-select-sm">
                <option value="">Semua Visi-Misi Daerah</option>
                @foreach ($visiMisi as $x)
                    <option value="{{ $x->id }}" @selected(request('visi_misi_id') == $x->id)>{{ $x->kode }} — {{ \Illuminate\Support\Str::limit($x->uraian, 50) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <select name="opd_id" class="form-select form-select-sm">
                <option value="">Semua Perangkat Daerah</option>
                @foreach ($opds as $x)
                    <option value="{{ $x->id }}" @selected(request('opd_id') == $x->id)>{{ $x->singkatan ?: $x->nama_opd }}</option>
                @endforeach
            </select>
        </div>
    </form>

    <div class="row g-4">
        @forelse ($trainings as $item)
            @php
                $posterUrl = !empty($item->poster_url)
                    ? asset($item->poster_url)
                    : asset('images/logo-bkpsdm.jpg');
                $plainDesc = trim(preg_replace('/\s+/', ' ', strip_tags($item->deskripsi ?? '')));
            @endphp
            <div class="col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                    <div class="ig-thumb-4x5">
                        <img src="{{ $posterUrl }}" alt="{{ $item->judul }}">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <div class="mb-2">
                            <span class="badge rounded-pill" style="background: #efe9fb; color: var(--kp-plum);">
                                {{ $item->jenis_pelatihan }}
                            </span>
                            <span class="badge rounded-pill {{ $item->kategori_kelas === 'Khusus' ? 'bg-warning text-dark' : 'bg-success-subtle text-success-emphasis' }}">{{ $item->kategori_kelas }}</span>
                            @if ($item->status === 'Draft')<span class="badge bg-secondary">Draft</span>@endif
                            @if (!empty($item->total_jp))
                                <span class="badge rounded-pill" style="background: var(--kp-gold-light); color: #92400e;">
                                    {{ $item->total_jp }} JP
                                </span>
                            @endif
                        </div>
                        <h2 class="h6 fw-bold mb-2">{{ $item->judul }}</h2>
                        <p class="small text-muted mb-3"
                           style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            {{ $plainDesc }}
                        </p>
                        <div class="mt-auto d-flex gap-2">
                            <a href="{{ route('kompetensi.katalog.show', $item->id) }}"
                               class="btn btn-sm btn-primary flex-grow-1">
                                Detail
                            </a>
                            @if (auth()->user()->bisaKelola($item))
                            <a href="{{ route('kompetensi.katalog.edit', $item->id) }}"
                               class="btn btn-sm btn-outline-secondary">
                                Edit
                            </a>
                            <a href="{{ route('kelola.peserta.index', $item->id) }}" class="btn btn-sm btn-outline-primary" title="Kelola peserta">
                                <i class='bx bx-group'></i>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light border text-center">Belum ada data pelatihan.</div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $trainings->links() }}
    </div>
</div>
</body>
</html>