@extends('layouts.app')

@section('title', 'Ruang Belajar')

@section('content')
@php
    $badge = ['Menunggu Verifikasi' => 'bg-warning text-dark', 'Diterima' => 'bg-info text-dark', 'Lulus' => 'bg-success', 'Tidak Lulus' => 'bg-danger'];
    $cek = fn ($ok) => $ok ? "<span class='text-success'>✔</span>" : "<span class='text-muted'>○</span>";
@endphp

<div>
    <h1 class="h4 fw-bold mb-3">Ruang Belajar</h1>

    @if ($enrollments->isEmpty())
        <div class="card border-0 shadow-sm rounded-4"><div class="card-body text-center py-5">
            <p class="mb-3 text-muted">Anda belum terdaftar pada pelatihan apa pun.</p>
            <a href="{{ route('kompetensi.katalog.index') }}" class="btn btn-primary">Jelajahi Katalog</a>
        </div></div>
    @else
    <div class="row g-3">
        {{-- Daftar pelatihan saya --}}
        <div class="col-lg-3">
            <div class="list-group shadow-sm rounded-4">
                @foreach ($enrollments as $e)
                    <a href="{{ route('kompetensi.ruang-belajar.index', ['katalog' => $e->training_id]) }}"
                       class="list-group-item list-group-item-action {{ $aktif && $aktif->id === $e->id ? 'active' : '' }}">
                        <div class="fw-semibold small">{{ $e->training->judul }}</div>
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <span class="badge {{ $badge[$e->status_pendaftaran] ?? 'bg-secondary' }}">{{ $e->status_pendaftaran }}</span>
                            <span class="small">{{ (int) $e->progres_persen }}%</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Detail pelatihan aktif --}}
        <div class="col-lg-9">
            @php $t = $aktif->training; @endphp
            <div class="card border-0 shadow-sm rounded-4 mb-3"><div class="card-body">
                <div class="d-flex flex-wrap justify-content-between gap-2">
                    <div>
                        <h2 class="h5 fw-bold mb-1">{{ $t->judul }}</h2>
                        <div class="small text-muted">{{ $t->jenis_pelatihan }} · {{ $t->tanggal_mulai->format('d/m/Y') }} – {{ $t->tanggal_selesai->format('d/m/Y') }}
                            @if ($t->lokasi_atau_link) · {{ $t->lokasi_atau_link }} @endif</div>
                    </div>
                    <span class="badge align-self-start {{ $badge[$aktif->status_pendaftaran] ?? 'bg-secondary' }}">{{ $aktif->status_pendaftaran }}</span>
                </div>
                <div class="progress mt-3" style="height:10px"><div class="progress-bar bg-success" style="width: {{ (int) $aktif->progres_persen }}%"></div></div>
                <div class="small text-muted mt-1">Progres {{ (int) $aktif->progres_persen }}%</div>
                @if ($aktif->status_pendaftaran === 'Menunggu Verifikasi')
                    <div class="alert alert-warning small mt-3 mb-0">Pendaftaran Anda menunggu verifikasi admin penyelenggara.</div>
                @elseif ($aktif->catatan_verifikator && $aktif->status_pendaftaran === 'Ditolak')
                    <div class="alert alert-danger small mt-3 mb-0">{{ $aktif->catatan_verifikator }}</div>
                @endif
            </div></div>

            @if ($diterima)
                {{-- Syarat kelulusan --}}
                <div class="card border-0 shadow-sm rounded-4 mb-3"><div class="card-body">
                    <h3 class="h6 fw-bold mb-3">Syarat Kelulusan</h3>
                    <ul class="list-unstyled mb-0 small">
                        @if ($ringkasan['ada_pretest'])
                            <li class="mb-1">{!! $cek($ringkasan['pretest_selesai']) !!} Pre-test {{ $ringkasan['pretest_selesai'] ? '— nilai ' . $ringkasan['pretest_nilai'] : '' }}</li>
                        @endif
                        @if ($ringkasan['sesi_total'] > 0)
                            <li class="mb-1">{!! $cek($ringkasan['memenuhi_hadir']) !!} Kehadiran {{ $ringkasan['hadir'] }}/{{ $ringkasan['sesi_total'] }} sesi ({{ $ringkasan['hadir_persen'] }}%, minimum {{ $ringkasan['min_hadir'] }}%)</li>
                        @endif
                        @if ($ringkasan['ada_posttest'])
                            <li class="mb-1">{!! $cek($ringkasan['memenuhi_nilai']) !!} Post-test — nilai terbaik {{ $ringkasan['posttest_nilai'] ?? '-' }} (KKM {{ $ringkasan['kkm'] }}), percobaan {{ $ringkasan['percobaan_posttest'] }}/{{ $ringkasan['maks_percobaan'] }}</li>
                        @endif
                        <li>{!! $cek($ringkasan['evaluasi']) !!} Evaluasi penyelenggaraan</li>
                    </ul>
                    @if ($aktif->status_pendaftaran === 'Lulus')
                        <div class="alert alert-success small mt-3 mb-0">Selamat, Anda dinyatakan <strong>Lulus</strong>.
                            <a href="{{ route('kompetensi.sertifikat.index') }}">Lihat sertifikat</a></div>
                    @elseif ($aktif->status_pendaftaran === 'Tidak Lulus')
                        <div class="alert alert-danger small mt-3 mb-0">Kesempatan Post-test habis dan nilai belum mencapai KKM.</div>
                    @endif
                </div></div>

                {{-- Materi --}}
                @if ($modules->isNotEmpty())
                    <div class="card border-0 shadow-sm rounded-4 mb-3"><div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="h6 fw-bold mb-0">Materi</h3>
                            <span class="small text-muted">{{ count($materiSelesai) }}/{{ $modules->count() }} selesai</span>
                        </div>
                        @foreach ($modules as $m)
                            @php $done = in_array($m->id, $materiSelesai, true); @endphp
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <div>
                                    <span class="{{ $done ? 'text-success' : 'text-muted' }} me-1">{{ $done ? '✔' : '○' }}</span>
                                    <span class="badge bg-light text-dark border me-1">{{ $m->tipe_konten }}</span>{{ $m->judul_materi }}
                                    <span class="small text-muted">· {{ $m->durasi_menit }} mnt</span>
                                </div>
                                <a class="btn btn-sm {{ $done ? 'btn-outline-secondary' : 'btn-outline-primary' }}" href="{{ route('kompetensi.materi.show', [$t->id, $m->id]) }}">{{ $done ? 'Buka lagi' : 'Pelajari' }}</a>
                            </div>
                        @endforeach
                        @if ($t->materi_wajib_sebelum_posttest)
                            <div class="small text-muted mt-2">Post-test terbuka setelah seluruh materi selesai.</div>
                        @endif
                    </div></div>
                @endif

                {{-- Presensi --}}
                @if ($sessions->isNotEmpty())
                    <div class="card border-0 shadow-sm rounded-4 mb-3"><div class="card-body">
                        <h3 class="h6 fw-bold mb-3">Presensi</h3>
                        @foreach ($sessions as $s)
                            @php $saya = $kehadiran[$s->id] ?? null; $sudah = $saya && $saya->status_kehadiran !== 'Alpha'; $tutup = $s->alasanTutup(); @endphp
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 py-2 border-bottom">
                                <div><div class="fw-semibold">{{ $s->judul }}</div><div class="small text-muted">{{ $s->tanggal->format('d/m/Y') }}</div></div>
                                @if ($sudah)
                                    <span class="badge {{ $saya->status_kehadiran === 'Hadir' ? 'bg-success' : 'bg-info text-dark' }}">{{ $saya->status_kehadiran }}</span>
                                @elseif (! $tutup)
                                    <form method="POST" action="{{ route('kompetensi.katalog.presensi', $t->id) }}" class="d-flex gap-2">
                                        @csrf
                                        <input type="hidden" name="sesi_id" value="{{ $s->id }}">
                                        <input type="text" name="kode" class="form-control form-control-sm text-uppercase" maxlength="8" placeholder="Kode presensi" required style="width:150px" autocomplete="off">
                                        <button class="btn btn-sm btn-success">Hadir</button>
                                    </form>
                                @else
                                    <span class="small text-muted">{{ $tutup }}</span>
                                @endif
                            </div>
                        @endforeach
                    </div></div>
                @endif

                {{-- Tes --}}
                <div class="row g-3 mb-3">
                    @foreach ([['Pretest', 'pretest', 'Pre-test', $alasanPre, $ringkasan['ada_pretest']], ['Posttest', 'posttest', 'Post-test', $alasanPost, $ringkasan['ada_posttest']]] as [$tipe, $slug, $label, $alasan, $ada])
                        @continue(! $ada)
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm rounded-4 h-100"><div class="card-body">
                                <h3 class="h6 fw-bold">{{ $label }}</h3>
                                @if ($tipe === 'Pretest')
                                    <p class="small text-muted">Tes awal (1 kali), tidak menentukan kelulusan.</p>
                                    <div class="mb-2">Nilai: <strong>{{ $ringkasan['pretest_nilai'] ?? '-' }}</strong></div>
                                @else
                                    <p class="small text-muted">KKM {{ $ringkasan['kkm'] }} · maks. {{ $ringkasan['maks_percobaan'] }} percobaan @if ($t->durasi_tes_menit) · {{ $t->durasi_tes_menit }} menit @endif</p>
                                    <div class="mb-2">Nilai terbaik: <strong>{{ $ringkasan['posttest_nilai'] ?? '-' }}</strong> · percobaan {{ $ringkasan['percobaan_posttest'] }}/{{ $ringkasan['maks_percobaan'] }}</div>
                                @endif
                                @if (! $alasan)
                                    <a href="{{ route('kompetensi.tes.mulai', [$t->id, $slug]) }}" class="btn btn-sm btn-primary">Mulai / Lanjutkan</a>
                                @else
                                    <div class="small text-muted">{{ $alasan }}</div>
                                @endif
                            </div></div>
                        </div>
                    @endforeach
                </div>

                {{-- Evaluasi --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4"><div class="card-body">
                    <h3 class="h6 fw-bold mb-3">Evaluasi Penyelenggaraan</h3>
                    @if (! $evaluasiBuka)
                        <p class="small text-muted mb-0">Evaluasi dibuka mulai {{ $t->tanggal_mulai->format('d/m/Y') }}.</p>
                    @else
                        @if ($evaluasi) <div class="alert alert-success small py-2">Evaluasi sudah terisi; Anda dapat memperbaruinya.</div> @endif
                        <form method="POST" action="{{ route('kompetensi.evaluasi.store', $t->id) }}" class="row g-3">
                            @csrf
                            @foreach (['rating_materi' => 'Materi', 'rating_narasumber' => 'Narasumber / Fasilitator', 'rating_penyelenggaraan' => 'Penyelenggaraan'] as $f => $label)
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">{{ $label }}</label>
                                    <select name="{{ $f }}" class="form-select form-select-sm" required>
                                        <option value="">Pilih nilai</option>
                                        @foreach ([5 => '5 — Sangat baik', 4 => '4 — Baik', 3 => '3 — Cukup', 2 => '2 — Kurang', 1 => '1 — Sangat kurang'] as $n => $teks)
                                            <option value="{{ $n }}" @selected((int) old($f, $evaluasi->{$f} ?? 0) === $n)>{{ $teks }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endforeach
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Saran &amp; masukan</label>
                                <textarea name="saran_masukan" rows="3" maxlength="1000" class="form-control form-control-sm">{{ old('saran_masukan', $evaluasi->saran_masukan ?? '') }}</textarea>
                            </div>
                            <div class="col-12"><button class="btn btn-sm btn-primary">Simpan Evaluasi</button></div>
                        </form>
                    @endif
                </div></div>
            @endif
        </div>
    </div>
    @endif
</div>
@endsection
