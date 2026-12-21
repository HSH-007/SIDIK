@extends('layouts.app')
@section('title', 'Rekap Presensi — ' . $sesi->judul)

@section('content')
@php $judulHalaman = 'Sesi: ' . $sesi->judul; @endphp
<div>
    @include('kelola._header')

    <div class="row g-3 mb-3">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100"><div class="card-body">
                <h2 class="h6 fw-bold mb-3">Pengaturan Sesi</h2>
                <form method="POST" action="{{ route('kelola.presensi.sesi.update', [$training->id, $sesi->id]) }}" class="row g-2">
                    @csrf @method('PUT')
                    <div class="col-md-6"><label class="form-label small mb-1">Judul</label><input type="text" name="judul" class="form-control" value="{{ old('judul', $sesi->judul) }}" required></div>
                    <div class="col-md-3"><label class="form-label small mb-1">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" min="{{ $training->tanggal_mulai->format('Y-m-d') }}" max="{{ $training->tanggal_selesai->format('Y-m-d') }}" value="{{ old('tanggal', $sesi->tanggal->format('Y-m-d')) }}" required></div>
                    <div class="col-md-3 d-flex align-items-end"><div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" name="presensi_dibuka" value="1" id="buka" @checked(old('presensi_dibuka', $sesi->presensi_dibuka))>
                        <label class="form-check-label" for="buka">Buka manual (abaikan jam)</label></div></div>
                    <div class="col-md-3"><label class="form-label small mb-1">Mulai</label><input type="time" name="jam_mulai" class="form-control" value="{{ old('jam_mulai', $sesi->jam_mulai ? substr($sesi->jam_mulai, 0, 5) : '') }}"></div>
                    <div class="col-md-3"><label class="form-label small mb-1">Selesai</label><input type="time" name="jam_selesai" class="form-control" value="{{ old('jam_selesai', $sesi->jam_selesai ? substr($sesi->jam_selesai, 0, 5) : '') }}"></div>
                    <div class="col-md-3 d-flex align-items-end"><div class="form-check">
                        <input class="form-check-input" type="checkbox" name="kode_baru" value="1" id="kodeBaru">
                        <label class="form-check-label" for="kodeBaru">Buat kode baru</label></div></div>
                    <div class="col-md-3 d-flex align-items-end"><div class="form-check">
                        <input class="form-check-input" type="checkbox" name="wajib_kode" value="1" id="wk" @checked(old('wajib_kode', $sesi->wajib_kode))>
                        <label class="form-check-label" for="wk">Wajib kode presensi</label></div></div>
                    <div class="col-md-3 d-grid align-items-end"><button class="btn btn-primary mt-auto">Simpan Pengaturan</button></div>
                </form>
            </div></div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 text-center"><div class="card-body d-flex flex-column justify-content-center">
                <div class="small text-muted">Kode presensi (tampilkan ke peserta)</div>
                <div class="display-5 fw-bold font-monospace" style="letter-spacing:.15em;">{{ $sesi->kode_presensi }}</div>
                @php $tutupSekarang = $sesi->alasanTutup(); @endphp
                <span class="badge mx-auto {{ $tutupSekarang ? 'bg-secondary' : 'bg-success' }}">{{ $tutupSekarang ? 'Presensi tertutup' : 'Presensi terbuka sekarang' }}</span>
                @if ($tutupSekarang)<div class="small text-muted mt-1">{{ $tutupSekarang }}</div>@endif
                <div class="small text-muted mt-2">{{ $sesi->tanggal->locale('id')->translatedFormat('l, j F Y') }}</div>
            </div></div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4"><div class="card-body">
        <form method="POST" action="{{ route('kelola.presensi.rekap.simpan', [$training->id, $sesi->id]) }}">
            @csrf
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <h2 class="h6 fw-bold mb-0">Rekap Kehadiran ({{ $peserta->count() }} peserta)</h2>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-success" id="semuaHadir">Tandai semua Hadir</button>
                    <button class="btn btn-sm btn-primary"><i class='bx bx-save me-1'></i> Simpan Rekap</button>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light"><tr><th>Peserta</th><th>OPD</th><th>Status Kehadiran</th><th class="small">Tercatat</th></tr></thead>
                    <tbody>
                    @forelse ($peserta as $e)
                        @php $a = $kehadiran[$e->id] ?? null; $cur = old('status.' . $e->id, $a?->status_kehadiran); @endphp
                        <tr>
                            <td><div class="fw-semibold">{{ $e->user->name }}</div><div class="small text-muted">{{ $e->user->nip ?: $e->user->email }}</div></td>
                            <td class="small">{{ $e->user->opd?->singkatan ?? '-' }}</td>
                            <td>
                                @foreach (['' => 'Belum', 'Hadir' => 'Hadir', 'Izin' => 'Izin', 'Alpha' => 'Alpha'] as $val => $label)
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input st-{{ $val ?: 'none' }}" type="radio" name="status[{{ $e->id }}]" id="s{{ $e->id }}{{ $val }}" value="{{ $val }}" @checked(($cur ?? '') === $val)>
                                        <label class="form-check-label small" for="s{{ $e->id }}{{ $val }}">{{ $label }}</label>
                                    </div>
                                @endforeach
                            </td>
                            <td class="small text-muted">
                                @if ($a) {{ $a->metode }}{{ $a->waktu_hadir ? ' · ' . $a->waktu_hadir->format('H:i') : '' }} @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada peserta berstatus Diterima.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </form>
    </div></div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('semuaHadir')?.addEventListener('click', () =>
        document.querySelectorAll('input.st-Hadir').forEach(r => r.checked = true));
</script>
@endpush
