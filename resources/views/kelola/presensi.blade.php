@extends('layouts.app')
@section('title', 'Presensi — ' . $training->judul)

@section('content')
@php $judulHalaman = 'Presensi / Daftar Hadir'; @endphp
<div>
    @include('kelola._header')

    <div class="card border-0 shadow-sm rounded-4 mb-3"><div class="card-body">
        <h2 class="h6 fw-bold mb-3">Tambah Sesi</h2>
        <form method="POST" action="{{ route('kelola.presensi.sesi.store', $training->id) }}" class="row g-2 align-items-end">
            @csrf
            <div class="col-md-4">
                <label class="form-label small mb-1">Judul sesi</label>
                <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" placeholder="mis. Hari 1 — Pembukaan" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" min="{{ $training->tanggal_mulai->format('Y-m-d') }}" max="{{ $training->tanggal_selesai->format('Y-m-d') }}"
                       value="{{ old('tanggal', $training->tanggal_mulai->format('Y-m-d')) }}" required>
            </div>
            <div class="col-md-2"><label class="form-label small mb-1">Mulai</label><input type="time" name="jam_mulai" class="form-control" value="{{ old('jam_mulai') }}"></div>
            <div class="col-md-2"><label class="form-label small mb-1">Selesai</label><input type="time" name="jam_selesai" class="form-control" value="{{ old('jam_selesai') }}"></div>
            <div class="col-md-1 d-grid"><button class="btn btn-primary">Tambah</button></div>
            <div class="col-12"><div class="form-check">
                <input type="checkbox" class="form-check-input" name="wajib_kode" value="1" id="wk-baru" checked>
                <label class="form-check-label small" for="wk-baru">Peserta wajib memasukkan kode presensi (hilangkan centang bila cukup menekan tombol Absen)</label></div></div>
        </form>
        <div class="form-text mt-2">Bila jam diisi, tombol presensi peserta <strong>terbuka otomatis</strong> pada rentang jam tersebut. Tanpa jam, admin membuka manual.</div>
    </div></div>

    <div class="card border-0 shadow-sm rounded-4"><div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h2 class="h6 fw-bold mb-0">Daftar Sesi ({{ $sessions->count() }})</h2>
            @if ($sessions->isNotEmpty())
                <a class="btn btn-sm btn-outline-success" href="{{ route('kelola.presensi.export', $training->id) }}"><i class='bx bx-download me-1'></i> Unduh Daftar Hadir (CSV)</a>
            @endif
        </div>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light"><tr><th>Tanggal</th><th>Sesi</th><th>Jam</th><th>Kode</th><th>Presensi</th><th>Hadir</th><th></th></tr></thead>
                <tbody>
                @forelse ($sessions as $s)
                    <tr>
                        <td>{{ $s->tanggal->format('d/m/Y') }}</td>
                        <td class="fw-semibold">{{ $s->judul }}</td>
                        <td class="small">{{ $s->jam_mulai ? substr($s->jam_mulai, 0, 5) : '—' }} – {{ $s->jam_selesai ? substr($s->jam_selesai, 0, 5) : '—' }}</td>
                        <td><code>{{ $s->kode_presensi }}</code></td>
                        <td><span class="badge {{ $s->presensi_dibuka ? 'bg-success' : 'bg-secondary' }}">{{ $s->presensi_dibuka ? 'Dibuka' : 'Ditutup' }}</span></td>
                        <td>{{ $s->hadir_count }}/{{ $pesertaAktif }}</td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('kelola.presensi.rekap', [$training->id, $s->id]) }}">Rekap &amp; Atur</a>
                            <form method="POST" action="{{ route('kelola.presensi.sesi.destroy', [$training->id, $s->id]) }}" class="d-inline"
                                  onsubmit="return confirm('Hapus sesi beserta catatan kehadirannya?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class='bx bx-trash'></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada sesi. Tambahkan sesi pertama di atas.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div></div>
</div>
@endsection
