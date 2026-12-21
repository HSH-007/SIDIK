@extends('layouts.app')

@section('title', 'Ruang Belajar')

@push('styles')
<style>
    .rb-poster { aspect-ratio: 4 / 5; width: 84px; flex: 0 0 84px; overflow: hidden; background: #eceef1; }
    .rb-poster img { width: 100%; height: 100%; object-fit: cover; object-position: top center; }
    .rb-judul { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .rb-kiri { position: sticky; top: 1rem; }
    .rb-item { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: .75rem; padding: .85rem 0; border-bottom: 1px solid var(--bs-border-color, #e7e7ec); }
    .rb-item:last-child { border-bottom: 0; }
</style>
@endpush

@section('content')
@php
    $badge = ['Menunggu Verifikasi' => 'bg-warning text-dark', 'Diterima' => 'bg-info', 'Lulus' => 'bg-success', 'Tidak Lulus' => 'bg-danger'];
    $host = fn ($u) => preg_replace('/^www\./', '', (string) parse_url($u, PHP_URL_HOST));
@endphp

<div>
    <h1 class="h4 fw-bold mb-3">Ruang Belajar</h1>

    @if ($enrollments->isEmpty())
        <div class="card"><div class="card-body text-center py-5">
            <p class="mb-3 text-muted">Anda belum terdaftar pada pelatihan apa pun.</p>
            <a href="{{ route('kompetensi.katalog.index') }}" class="btn btn-primary">Jelajahi Katalog</a>
        </div></div>
    @else
    <div class="row g-4">
        {{-- KIRI: pelatihan yang diikuti (klik untuk membuka menu di sebelah kanan) --}}
        <div class="col-lg-4 col-xl-3">
            <div class="rb-kiri">
                <div class="small text-uppercase text-muted fw-semibold mb-2">Pelatihan yang saya ikuti ({{ $enrollments->count() }})</div>
                @foreach ($enrollments as $e)
                    @php
                        $aktifItem = $aktif && $aktif->id === $e->id;
                        $poster = !empty($e->training->poster_url) ? asset($e->training->poster_url) : asset('images/logo-bkpsdm.jpg');
                    @endphp
                    <a href="{{ route('kompetensi.ruang-belajar.index', ['katalog' => $e->training_id]) }}"
                       class="card mb-3 overflow-hidden text-decoration-none text-reset {{ $aktifItem ? 'border border-primary shadow' : '' }}"
                       @if ($aktifItem) aria-current="true" @endif>
                        <div class="d-flex">
                            <div class="rb-poster"><img src="{{ $poster }}" alt="{{ $e->training->judul }}"></div>
                            <div class="p-3 flex-grow-1" style="min-width:0;">
                                <div class="fw-semibold small rb-judul mb-2">{{ $e->training->judul }}</div>
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="badge {{ $badge[$e->status_pendaftaran] ?? 'bg-secondary' }}">{{ $e->status_pendaftaran }}</span>
                                    <span class="small text-muted">{{ (int) $e->progres_persen }}%</span>
                                </div>
                                <div class="progress" style="height:5px"><div class="progress-bar bg-success" style="width: {{ (int) $e->progres_persen }}%"></div></div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- KANAN --}}
        <div class="col-lg-8 col-xl-9">
            @if (! $aktif)
                <div class="card"><div class="card-body text-center py-5">
                    <i class="bx bx-pointer fs-1 text-primary mb-2"></i>
                    <h2 class="h5 fw-bold mb-1">Pilih pelatihan terlebih dahulu</h2>
                    <p class="text-muted mb-0">Klik salah satu pelatihan di daftar sebelah kiri untuk membuka absen, tautan acara, tes, evaluasi, dan sertifikat.</p>
                </div></div>
            @else
            @php $t = $aktif->training; @endphp

            <div class="card mb-4"><div class="card-body">
                <h2 class="h5 fw-bold mb-1">{{ $t->judul }}</h2>
                <div class="small text-muted">
                    {{ $t->jenis_pelatihan }} · {{ $t->tanggal_mulai->locale('id')->translatedFormat('j F Y') }}{{ $t->tanggal_selesai->isSameDay($t->tanggal_mulai) ? '' : ' – ' . $t->tanggal_selesai->locale('id')->translatedFormat('j F Y') }}
                    @if ($t->lokasi_atau_link) · {{ $t->lokasi_atau_link }} @endif
                </div>
                @if ($aktif->status_pendaftaran === 'Menunggu Verifikasi')
                    <div class="alert alert-warning small mt-3 mb-0">Pendaftaran Anda menunggu verifikasi admin penyelenggara.</div>
                @elseif ($aktif->catatan_verifikator && $aktif->status_pendaftaran === 'Ditolak')
                    <div class="alert alert-danger small mt-3 mb-0">{{ $aktif->catatan_verifikator }}</div>
                @endif
            </div></div>

            @if ($diterima)
                {{-- 1. ABSEN --}}
                <div class="card mb-4"><div class="card-body">
                    <h3 class="h6 fw-bold mb-1">Absen</h3>
                    <div class="small text-muted mb-2">Tombol absen terbuka otomatis pada jam sesi. Kehadiran {{ $ringkasan['hadir'] }}/{{ $ringkasan['sesi_total'] }} sesi.</div>
                    @forelse ($sessions as $s)
                        @php $saya = $kehadiran[$s->id] ?? null; $sudah = $saya && $saya->status_kehadiran !== 'Alpha'; $tutup = $s->alasanTutup(); @endphp
                        <div class="rb-item">
                            <div>
                                <div class="fw-semibold">{{ $s->judul }}</div>
                                <div class="small text-muted">{{ $s->tanggal->locale('id')->translatedFormat('l, j F Y') }}{{ $s->jam_mulai ? ' · ' . substr($s->jam_mulai, 0, 5) . ($s->jam_selesai ? '–' . substr($s->jam_selesai, 0, 5) : '') . ' WIB' : '' }}</div>
                            </div>
                            @if ($sudah)
                                <span class="badge {{ $saya->status_kehadiran === 'Hadir' ? 'bg-success' : 'bg-info' }}">{{ $saya->status_kehadiran }}{{ $saya->waktu_hadir ? ' · ' . $saya->waktu_hadir->format('H:i') : '' }}</span>
                            @elseif (! $tutup)
                                <form method="POST" action="{{ route('kompetensi.katalog.presensi', $t->id) }}" class="d-flex gap-2">
                                    @csrf
                                    <input type="hidden" name="sesi_id" value="{{ $s->id }}">
                                    @if ($s->wajib_kode)
                                        <input type="text" name="kode" class="form-control form-control-sm text-uppercase" maxlength="8" placeholder="Kode presensi" required style="width:150px" autocomplete="off">
                                    @endif
                                    <button class="btn btn-sm btn-success"><i class="bx bx-check-circle me-1"></i> Absen Sekarang</button>
                                </form>
                            @else
                                <span class="small text-muted text-end">{{ $saya ? 'Alpha · ' : '' }}{{ $tutup }}</span>
                            @endif
                        </div>
                    @empty
                        <p class="small text-muted mb-0">Belum ada sesi presensi.</p>
                    @endforelse
                </div></div>

                {{-- 2. TAUTAN ACARA: materi, virtual background, YouTube, Zoom/Meet --}}
                @php $adaTautan = $t->link_materi || $t->link_virtual_background || $t->link_youtube || $t->link_meeting || $modules->isNotEmpty(); @endphp
                @if ($adaTautan)
                    <div class="card mb-4"><div class="card-body">
                        <h3 class="h6 fw-bold mb-1">Tautan Acara</h3>
                        <div class="small text-muted mb-2">Tautan ini hanya untuk peserta terdaftar. Jangan dibagikan.</div>

                        @if ($t->link_materi || $modules->isNotEmpty())
                            <div class="rb-item">
                                <div><div class="fw-semibold">Materi</div>
                                    @if ($t->link_materi)<div class="small text-muted">{{ $host($t->link_materi) }}</div>@endif</div>
                                @if ($t->link_materi)
                                    <a href="{{ $t->link_materi }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary"><i class="bx bx-link-external me-1"></i> Buka Materi</a>
                                @endif
                            </div>
                            @foreach ($modules as $m)
                                @php $done = in_array($m->id, $materiSelesai, true); @endphp
                                <div class="rb-item ps-3">
                                    <div class="small"><span class="{{ $done ? 'text-success' : 'text-muted' }} me-1">{{ $done ? '✔' : '○' }}</span>
                                        <span class="badge bg-label-secondary me-1">{{ $m->tipe_konten }}</span>{{ $m->judul_materi }} <span class="text-muted">· {{ $m->durasi_menit }} mnt</span></div>
                                    <a class="btn btn-sm {{ $done ? 'btn-outline-secondary' : 'btn-outline-primary' }}" href="{{ route('kompetensi.materi.show', [$t->id, $m->id]) }}">{{ $done ? 'Buka lagi' : 'Pelajari' }}</a>
                                </div>
                            @endforeach
                        @endif

                        @if ($t->link_virtual_background)
                            <div class="rb-item">
                                <div><div class="fw-semibold">Virtual Background</div><div class="small text-muted">{{ $host($t->link_virtual_background) }}</div></div>
                                <a href="{{ $t->link_virtual_background }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary"><i class="bx bx-image me-1"></i> Unduh / Buka</a>
                            </div>
                        @endif
                        @if ($t->link_youtube)
                            <div class="rb-item">
                                <div><div class="fw-semibold">Live Streaming YouTube</div><div class="small text-muted">{{ $host($t->link_youtube) }}</div></div>
                                <a href="{{ $t->link_youtube }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-danger"><i class="bx bx-play-circle me-1"></i> Tonton Live</a>
                            </div>
                        @endif
                        @if ($t->link_meeting)
                            <div class="rb-item">
                                <div><div class="fw-semibold">Zoom / Google Meet</div>
                                    <div class="small text-muted">{{ $host($t->link_meeting) }}</div>
                                    @if ($t->meeting_info)<div class="small font-monospace mt-1">{{ $t->meeting_info }}</div>@endif</div>
                                <a href="{{ $t->link_meeting }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary"><i class="bx bx-video me-1"></i> Gabung Rapat</a>
                            </div>
                        @endif
                    </div></div>
                @endif

                {{-- 3. PRETEST - POSTTEST & EVALUASI --}}
                <div class="card mb-4"><div class="card-body">
                    <h3 class="h6 fw-bold mb-1">Pretest, Posttest &amp; Evaluasi</h3>
                    <div class="small text-muted mb-2">
                        @if ($t->tes_setelah_acara) Dibuka setelah acara selesai. @endif
                        Posttest: KKM {{ $ringkasan['kkm'] }}, maksimal {{ $ringkasan['maks_percobaan'] }} percobaan @if ($t->durasi_tes_menit) · {{ $t->durasi_tes_menit }} menit @endif.
                    </div>

                    @if ($ringkasan['ada_pretest'])
                        <div class="rb-item">
                            <div><div class="fw-semibold">Pretest <span class="small fw-normal text-muted">(pilihan ganda)</span></div>
                                @if ($ringkasan['pretest_selesai'])<div class="small text-muted">Nilai Anda: <strong>{{ $ringkasan['pretest_nilai'] }}</strong></div>@endif</div>
                            @if ($ringkasan['pretest_selesai'])
                                <span class="badge bg-success">Sudah dikerjakan</span>
                            @elseif (! $alasanPre)
                                <a href="{{ route('kompetensi.tes.mulai', [$t->id, 'pretest']) }}" class="btn btn-sm btn-primary">Mulai Pretest</a>
                            @else
                                <span class="small text-muted text-end">{{ $alasanPre }}</span>
                            @endif
                        </div>
                    @endif

                    @if ($ringkasan['ada_posttest'])
                        <div class="rb-item">
                            <div><div class="fw-semibold">Posttest <span class="small fw-normal text-muted">(pilihan ganda)</span></div>
                                <div class="small text-muted">Nilai terbaik: <strong>{{ $ringkasan['posttest_nilai'] ?? '-' }}</strong> · percobaan {{ $ringkasan['percobaan_posttest'] }}/{{ $ringkasan['maks_percobaan'] }}</div></div>
                            @if (! $alasanPost)
                                <a href="{{ route('kompetensi.tes.mulai', [$t->id, 'posttest']) }}" class="btn btn-sm btn-primary">Mulai / Lanjutkan Posttest</a>
                            @else
                                <span class="small text-muted text-end">{{ $alasanPost }}</span>
                            @endif
                        </div>
                    @endif

                    <div class="rb-item d-block">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div><div class="fw-semibold">Evaluasi Penyelenggaraan</div>
                                @if ($evaluasi)<div class="small text-muted">Sudah diisi; Anda dapat memperbaruinya.</div>@endif</div>
                            @if ($alasanEvaluasi)
                                <span class="small text-muted text-end">{{ $alasanEvaluasi }}</span>
                            @else
                                <button class="btn btn-sm {{ $evaluasi ? 'btn-outline-primary' : 'btn-primary' }}" data-bs-toggle="collapse" data-bs-target="#formEvaluasi">{{ $evaluasi ? 'Perbarui Evaluasi' : 'Isi Evaluasi' }}</button>
                            @endif
                        </div>
                        @unless ($alasanEvaluasi)
                            <div class="collapse {{ $errors->any() ? 'show' : '' }} mt-3" id="formEvaluasi">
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
                                    <div class="col-12"><label class="form-label small fw-semibold">Saran &amp; masukan</label>
                                        <textarea name="saran_masukan" rows="3" maxlength="1000" class="form-control form-control-sm">{{ old('saran_masukan', $evaluasi->saran_masukan ?? '') }}</textarea></div>
                                    <div class="col-12"><button class="btn btn-sm btn-primary">Simpan Evaluasi</button></div>
                                </form>
                            </div>
                        @endunless
                    </div>
                </div></div>

                {{-- 4. SERTIFIKAT (syarat kelulusan ditampilkan di sini agar tidak berulang) --}}
                <div class="card mb-4"><div class="card-body">
                    <h3 class="h6 fw-bold mb-3">Sertifikat</h3>
                    @if ($sertifikat && $sertifikat->ditandatangani())
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <div class="fw-semibold">Sertifikat tersedia</div>
                                <div class="small text-muted">No. {{ $sertifikat->nomor_sertifikat }} · terbit {{ $sertifikat->tanggal_terbit->format('d/m/Y') }} · {{ $sertifikat->jumlah_jp }} JP</div>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('kompetensi.sertifikat.unduh', $sertifikat->id) }}" target="_blank" class="btn btn-outline-primary"><i class="bx bx-show me-1"></i> Lihat</a>
                                <a href="{{ route('kompetensi.sertifikat.unduh', [$sertifikat->id, 'unduh' => 1]) }}" class="btn btn-primary"><i class="bx bx-download me-1"></i> Unduh Sertifikat (PDF)</a>
                            </div>
                        </div>
                    @elseif ($aktif->status_pendaftaran === 'Lulus')
                        <div class="alert alert-success small mb-0">Selamat, Anda dinyatakan <strong>Lulus</strong>.
                            {{ $sertifikat ? ($sertifikat->status_tte === 'Ditolak' ? 'Sertifikat sedang diperbaiki penyelenggara.' : 'Sertifikat menunggu persetujuan Kepala OPD.') : 'Sertifikat sedang diproses penyelenggara.' }}
                        </div>
                    @else
                        @php $cek = fn ($ok) => $ok ? "<span class='text-success'>✔</span>" : "<span class='text-muted'>○</span>"; @endphp
                        <p class="small text-muted mb-2">Sertifikat dapat diunduh di sini setelah Anda dinyatakan <strong>Lulus</strong> dan disahkan Kepala OPD. Syarat kelulusan:</p>
                        <ul class="list-unstyled mb-0 small">
                            @if ($ringkasan['sesi_total'] > 0)
                                <li class="mb-1">{!! $cek($ringkasan['memenuhi_hadir']) !!} Kehadiran minimal {{ $ringkasan['min_hadir'] }}% ({{ $ringkasan['hadir'] }}/{{ $ringkasan['sesi_total'] }} sesi)</li>
                            @endif
                            @if ($ringkasan['ada_posttest'])
                                <li class="mb-1">{!! $cek($ringkasan['memenuhi_nilai']) !!} Nilai Posttest ≥ {{ $ringkasan['kkm'] }}</li>
                            @endif
                            <li>{!! $cek($ringkasan['evaluasi']) !!} Evaluasi penyelenggaraan diisi</li>
                        </ul>
                        @if ($aktif->status_pendaftaran === 'Tidak Lulus')
                            <div class="alert alert-danger small mt-3 mb-0">Kesempatan Posttest habis dan nilai belum mencapai KKM.</div>
                        @endif
                    @endif
                </div></div>
            @endif
            @endif
        </div>
    </div>
    @endif
</div>
@endsection
