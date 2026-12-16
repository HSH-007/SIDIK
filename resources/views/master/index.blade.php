@extends('layouts.app')
@section('title', 'Master Data — ' . $def['judul'])

@section('content')
<div>
    <h1 class="h4 fw-bold mb-1">Master Data</h1>
    <p class="text-muted small mb-3">Referensi yang dipakai untuk klasifikasi pelatihan, pustaka, dan penyelenggaraan.</p>

    <ul class="nav nav-pills mb-3">
        @foreach ($daftarEntitas as $kode => $judul)
            <li class="nav-item"><a class="nav-link {{ $entitas === $kode ? 'active' : '' }}" href="{{ route('superadmin.master.list', $kode) }}">{{ $judul }}</a></li>
        @endforeach
    </ul>

    @if ($errors->any())
        <div class="alert alert-danger small"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 mb-3"><div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="h6 fw-bold mb-0">{{ $def['judul'] }}</h2>
                <div class="small text-muted">{{ $def['info'] }}</div>
            </div>
            <div class="d-flex gap-2">
                @if ($entitas === 'opd')
                    <form method="POST" action="{{ route('superadmin.master.opd.sync-all') }}" onsubmit="return confirm('Sinkronkan pegawai dari semua OPD yang memiliki endpoint?')">
                        @csrf <button class="btn btn-sm btn-outline-secondary"><i class='bx bx-refresh me-1'></i> Sinkron semua pegawai</button>
                    </form>
                @endif
                <button class="btn btn-sm btn-primary" data-bs-toggle="collapse" data-bs-target="#tambah"><i class='bx bx-plus me-1'></i> Tambah</button>
            </div>
        </div>

        <div class="collapse {{ $errors->any() && ! old('_ubah') ? 'show' : '' }} mt-3" id="tambah">
            <div class="border rounded-3 p-3 bg-light">
                @include('master._form', ['action' => route('superadmin.master.store', $entitas), 'method' => 'POST', 'row' => null, 'uid' => 'baru'])
            </div>
        </div>
    </div></div>

    <div class="card border-0 shadow-sm rounded-4"><div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-5"><input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari…"></div>
            <div class="col-auto"><button class="btn btn-sm btn-outline-primary">Cari</button></div>
        </form>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light"><tr>
                    @foreach ($def['kolom'] as $k)<th>{{ $k[0] }}</th>@endforeach
                    <th class="text-center">Dipakai</th><th></th>
                </tr></thead>
                <tbody>
                @forelse ($baris as $r)
                    <tr>
                        @foreach ($def['kolom'] as $k)
                            <td class="small">
                                @if (($k[2] ?? null) === 'status')
                                    <span class="badge {{ $r->{$k[1]} ? 'bg-success' : 'bg-secondary' }}">{{ $r->{$k[1]} ? 'Aktif' : 'Nonaktif' }}</span>
                                @elseif (($k[2] ?? null) === 'periode')
                                    {{ $r->periode_mulai }}–{{ $r->periode_akhir }}
                                @elseif ($k[1] === 'icon')
                                    <i class='bx {{ $r->icon }}'></i> <code>{{ $r->icon }}</code>
                                @else
                                    {{ \Illuminate\Support\Str::limit((string) data_get($r, $k[1]), 90) }}
                                @endif
                            </td>
                        @endforeach
                        <td class="text-center">{{ $pakai[$r->id] ?? 0 }}</td>
                        <td class="text-end text-nowrap">
                            <button class="btn btn-sm btn-outline-secondary py-0" data-bs-toggle="collapse" data-bs-target="#e{{ $r->id }}"><i class='bx bx-edit'></i></button>
                            @if ($entitas === 'opd' && $r->api_endpoint)
                                <form method="POST" action="{{ route('superadmin.master.opd.sync', $r->id) }}" class="d-inline">@csrf
                                    <button class="btn btn-sm btn-outline-info py-0" title="Sinkron pegawai OPD ini"><i class='bx bx-refresh'></i></button></form>
                            @endif
                            <form method="POST" action="{{ route('superadmin.master.destroy', [$entitas, $r->id]) }}" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                @csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger py-0"><i class='bx bx-trash'></i></button>
                            </form>
                        </td>
                    </tr>
                    <tr class="collapse" id="e{{ $r->id }}"><td colspan="{{ count($def['kolom']) + 2 }}" class="bg-light">
                        @include('master._form', ['action' => route('superadmin.master.update', [$entitas, $r->id]), 'method' => 'PUT', 'row' => $r, 'uid' => 'e' . $r->id])
                    </td></tr>
                @empty
                    <tr><td colspan="{{ count($def['kolom']) + 2 }}" class="text-center text-muted py-4">
                        Belum ada data{{ $entitas === 'visi-misi' ? '. Isi Visi-Misi sesuai RPJMD agar dapat dipilih pada form pelatihan.' : '.' }}
                    </td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $baris->links() }}
    </div></div>
</div>
@endsection
