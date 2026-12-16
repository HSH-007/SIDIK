@extends('layouts.app')
@section('title', 'Data OPD & Sinkronisasi API')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data OPD & Sinkronisasi API</h4>
        <p class="text-muted mb-0">Kelola URL API endpoint tiap OPD dan tarik data pegawai eksternal secara berkala.</p>
    </div>
    <form action="{{ route('master.opd.sync-all') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary">
            <i class="bx bx-refresh me-1"></i> Sinkronkan Semua OPD
        </button>
    </form>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('master.opd.index') }}" class="row g-2">
            <div class="col-md-10">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama OPD, Kapanewon, RSUD, atau singkatan...">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-outline-primary">Cari</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>OPD / Unit Kerja</th>
                    <th>Pegawai Terdaftar</th>
                    <th style="width: 380px;">API Endpoint</th>
                    <th class="text-end">Aksi Sync</th>
                </tr>
            </thead>
            <tbody>
                @forelse($opds as $opd)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $opd->nama_opd }}</div>
                            <small class="text-muted">{{ $opd->singkatan }}</small>
                        </td>
                        <td><span class="badge bg-label-info">{{ $opd->users_count }} Pegawai</span></td>
                        <td>
                            <form action="{{ route('master.opd.endpoint', $opd->id) }}" method="POST" class="d-flex gap-1">
                                @csrf
                                @method('PATCH')
                                <input type="url" name="api_endpoint" value="{{ $opd->api_endpoint }}" class="form-control form-control-sm" placeholder="https://.../api/pegawai">
                                <button type="submit" class="btn btn-sm btn-outline-secondary">Simpan</button>
                            </form>
                        </td>
                        <td class="text-end">
                            <form action="{{ route('master.opd.sync', $opd->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-primary" {{ empty($opd->api_endpoint) ? 'disabled' : '' }}>
                                    <i class="bx bx-sync me-1"></i> Sync
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">Data OPD tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $opds->links() }}
    </div>
</div>
@endsection