@extends('layouts.app')

@section('title', ($isEdit ? 'Edit' : 'Tambah') . ' Pelatihan')

@push('styles')
<style>
    .ig-frame-4x5 { aspect-ratio: 4 / 5; width: 100%; max-width: 240px; border-radius: .85rem; overflow: hidden; border: 1px solid #dcd4f0; background: #fff; }
    .ig-frame-4x5 img { width: 100%; height: 100%; object-fit: cover; object-position: top center; }
</style>
@endpush

@section('content')
@php
    $t = $training;
    $val = fn ($k, $d = null) => old($k, $t->{$k} ?? $d);
    $selTujuan = collect(old('tujuan_nasional_id', $t?->tujuanNasional->pluck('id')->all() ?? []))->map(fn ($v) => (int) $v)->all();
    $selVisi   = collect(old('visi_misi_id', $t?->visiMisi->pluck('id')->all() ?? []))->map(fn ($v) => (int) $v)->all();
    $selOpd    = collect(old('perangkat_daerah_id', $t?->perangkatDaerah->pluck('id')->all() ?? []))->map(fn ($v) => (int) $v)->all();
    $kelas     = $val('kategori_kelas', 'Umum');
    $poster    = !empty($t?->poster_url) ? asset($t->poster_url) : asset('images/logo-bkpsdm.jpg');
@endphp

<div>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 fw-bold mb-0">{{ $isEdit ? 'Edit' : 'Tambah' }} Pelatihan / Webinar</h1>
        <a href="{{ route('kompetensi.katalog.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger small"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <form method="POST" enctype="multipart/form-data"
          action="{{ $isEdit ? route('kompetensi.katalog.update', $t->id) : route('kompetensi.katalog.store') }}">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        {{-- 1. Informasi dasar --}}
        <div class="card border-0 shadow-sm rounded-4 mb-3"><div class="card-body p-4">
            <h2 class="h6 fw-bold mb-3">Informasi Pelatihan</h2>
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Judul</label>
                    <input type="text" name="judul" class="form-control" value="{{ $val('judul') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kategori Materi</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        @foreach ($categories as $c)
                            <option value="{{ $c->id }}" @selected((string) $val('category_id') === (string) $c->id)>{{ $c->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Jenis Pembelajaran</label>
                    <select name="jenis_pelatihan" class="form-select" required>
                        @foreach (\App\Models\Training::JENIS as $j)
                            <option @selected($val('jenis_pelatihan', 'Webinar') === $j)>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Jumlah JP</label>
                    <input type="number" name="total_jp" min="0" class="form-control" value="{{ $val('total_jp', 0) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">KKM Post-test</label>
                    <input type="number" name="kkm_posttest" min="0" max="100" step="0.01" class="form-control" value="{{ $val('kkm_posttest', 70) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" class="form-control" value="{{ old('tanggal_mulai', optional($t?->tanggal_mulai)->format('Y-m-d')) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" class="form-control" value="{{ old('tanggal_selesai', optional($t?->tanggal_selesai)->format('Y-m-d')) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select" required>
                        @foreach (\App\Models\Training::STATUS as $s)
                            <option @selected($val('status', 'Draft') === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                    <div class="form-text">Pendaftaran hanya terbuka saat status <strong>Dibuka</strong> / <strong>Berlangsung</strong>.</div>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Lokasi / Tautan Pelaksanaan</label>
                    <input type="text" name="lokasi_atau_link" class="form-control" value="{{ $val('lokasi_atau_link') }}" placeholder="Alamat atau tautan Zoom/YouTube">
                </div>
                @if (auth()->user()->role === 'superadmin')
                    <div class="col-12">
                        <label class="form-label fw-semibold">Penyelenggara (OPD)</label>
                        <select name="opd_id" class="form-select">
                            @foreach ($opds as $o)
                                <option value="{{ $o->id }}" @selected((int) $val('opd_id', auth()->user()->opd_id) === $o->id)>{{ $o->nama_opd }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </div>
        </div></div>

        {{-- 2. Peserta --}}
        <div class="card border-0 shadow-sm rounded-4 mb-3"><div class="card-body p-4">
            <h2 class="h6 fw-bold mb-3">Kategori Peserta, Kuota &amp; Passcode</h2>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kelas</label>
                    <select name="kategori_kelas" id="kelas" class="form-select" required>
                        @foreach (\App\Models\Training::KELAS as $k)
                            <option @selected($kelas === $k)>{{ $k }}</option>
                        @endforeach
                    </select>
                    <div class="form-text"><strong>Umum</strong>: terbuka. <strong>Khusus</strong>: wajib passcode &amp; kuota.</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Target Peserta</label>
                    <select name="target_peserta" class="form-select" required>
                        @foreach (\App\Models\Training::TARGET as $tp)
                            <option @selected($val('target_peserta', 'Semua') === $tp)>{{ $tp }}</option>
                        @endforeach
                    </select>
                    <div class="form-text">ASN = akun kepegawaian; Umum = akun Gmail.</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kuota</label>
                    <input type="number" name="kuota" min="0" class="form-control" value="{{ $val('kuota', 0) }}">
                    <div class="form-text">0 = tidak terbatas (kelas Umum).</div>
                </div>
                <div class="col-md-6" id="boxPasscode">
                    <label class="form-label fw-semibold">Passcode Kelas Khusus</label>
                    <input type="text" name="passcode" class="form-control" maxlength="50" autocomplete="off"
                           placeholder="{{ $isEdit ? 'Kosongkan untuk mempertahankan passcode saat ini' : 'Kosongkan untuk dibuat otomatis (6 karakter)' }}"
                           value="{{ old('passcode') }}">
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="perlu_verifikasi" value="1" id="perluVerif" @checked((bool) $val('perlu_verifikasi', false))>
                        <label class="form-check-label" for="perluVerif">Pendaftar perlu diverifikasi admin terlebih dahulu</label>
                    </div>
                </div>
            </div>
        </div></div>

        {{-- 3. Klasifikasi --}}
        <div class="card border-0 shadow-sm rounded-4 mb-3"><div class="card-body p-4">
            <h2 class="h6 fw-bold mb-1">Klasifikasi Materi</h2>
            <p class="small text-muted mb-3">Untuk pencarian &amp; pelaporan (mis. Pemerintahan Digital). Boleh pilih lebih dari satu; tahan Ctrl/Cmd.</p>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tujuan Nasional</label>
                    <select name="tujuan_nasional_id[]" class="form-select" multiple size="6">
                        @foreach ($tujuanNasional as $x)
                            <option value="{{ $x->id }}" @selected(in_array($x->id, $selTujuan, true))>{{ $x->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Visi-Misi Daerah</label>
                    <select name="visi_misi_id[]" class="form-select" multiple size="6">
                        @forelse ($visiMisi as $x)
                            <option value="{{ $x->id }}" @selected(in_array($x->id, $selVisi, true))>{{ $x->kode }} — {{ \Illuminate\Support\Str::limit($x->uraian, 70) }}</option>
                        @empty
                            <option disabled>Belum diisi Superadmin</option>
                        @endforelse
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Perangkat Daerah Terkait</label>
                    <select name="perangkat_daerah_id[]" class="form-select" multiple size="6">
                        @foreach ($opds as $x)
                            <option value="{{ $x->id }}" @selected(in_array($x->id, $selOpd, true))>{{ $x->singkatan ?: $x->nama_opd }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div></div>

        {{-- Tautan acara & jadwal tes --}}
        <div class="card mb-3"><div class="card-body p-4">
            <h2 class="h6 fw-bold mb-1">Tautan Acara</h2>
            <p class="small text-muted">Hanya terlihat oleh peserta yang sudah diterima, di halaman Ruang Belajar. Kosongkan bila tidak ada.</p>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label fw-semibold">Tautan materi (mis. Google Drive)</label>
                    <input type="url" name="link_materi" class="form-control" maxlength="500" value="{{ $val('link_materi') }}" placeholder="https://"></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Tautan virtual background (mis. Google Drive)</label>
                    <input type="url" name="link_virtual_background" class="form-control" maxlength="500" value="{{ $val('link_virtual_background') }}" placeholder="https://"></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Tautan live streaming YouTube</label>
                    <input type="url" name="link_youtube" class="form-control" maxlength="500" value="{{ $val('link_youtube') }}" placeholder="https://www.youtube.com/live/…"></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Tautan Zoom / Google Meet</label>
                    <input type="url" name="link_meeting" class="form-control" maxlength="500" value="{{ $val('link_meeting') }}" placeholder="https://"></div>
                <div class="col-12"><label class="form-label fw-semibold">Info rapat (ID &amp; sandi)</label>
                    <input type="text" name="meeting_info" class="form-control" maxlength="255" value="{{ $val('meeting_info') }}" placeholder="mis. ID Rapat 989 1219 2983 · Sandi LEVEL2311"></div>
                <div class="col-12">
                    <div class="form-check">
                        <input type="hidden" name="tes_setelah_acara" value="0">
                        <input class="form-check-input" type="checkbox" name="tes_setelah_acara" value="1" id="tesSetelah" @checked((bool) $val('tes_setelah_acara', false))>
                        <label class="form-check-label" for="tesSetelah"><strong>Pretest, Posttest &amp; Evaluasi dibuka setelah acara selesai</strong>
                            <span class="d-block small text-muted">Acara dianggap selesai pada akhir sesi terakhir (atau tanggal selesai). Ubah status menjadi <em>Arsip</em> untuk menutup tes.</span></label>
                    </div>
                </div>
            </div>
        </div></div>

        {{-- 4. Konten --}}
        <div class="card border-0 shadow-sm rounded-4 mb-3"><div class="card-body p-4">
            <h2 class="h6 fw-bold mb-3">Poster &amp; Deskripsi</h2>
            <div class="mb-3">
                <label class="form-label fw-semibold">Poster (rasio IG 4:5, maks. 5 MB)</label>
                <input type="file" id="posterInput" name="poster" accept="image/jpeg,image/png,image/webp" class="form-control">
                <div class="ig-frame-4x5 mt-2"><img id="posterPreview" src="{{ $poster }}" alt="Pratinjau poster"></div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Tujuan Kompetensi</label>
                <textarea name="tujuan_kompetensi" rows="3" class="form-control">{{ $val('tujuan_kompetensi') }}</textarea>
            </div>
            <div>
                <label class="form-label fw-semibold">Deskripsi Kegiatan</label>
                <textarea id="deskripsiEditor" name="deskripsi" rows="10" class="form-control">{{ old('deskripsi', $t->deskripsi ?? '') }}</textarea>
            </div>
        </div></div>

        <div class="d-flex gap-2 mb-5">
            <button class="btn btn-primary text-white fw-semibold px-4"><i class='bx bx-save me-1'></i> Simpan</button>
            <a href="{{ route('kompetensi.katalog.index') }}" class="btn btn-light border">Batal</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="{{ asset('tinymce/js/tinymce/tinymce.min.js') }}"></script>
<script>
    tinymce.init({
        selector: '#deskripsiEditor', height: 340, menubar: false, license_key: 'gpl',
        language: 'id', language_url: "{{ asset('tinymce/js/tinymce/langs/id.js') }}",
        plugins: 'lists link autolink table code',
        toolbar: 'undo redo | blocks | bold italic underline | bullist numlist | link table | removeformat code'
    });
    // Webinar/pelatihan berjadwal: tes setelah acara; mandiri: tes langsung (hanya saat jenis diubah pada form baru)
    const jenisSel = document.querySelector('select[name=jenis_pelatihan]'), tesSetelah = document.getElementById('tesSetelah');
    @unless ($isEdit)
    const aturTes = () => tesSetelah.checked = jenisSel.value !== 'Mandiri';
    jenisSel.addEventListener('change', aturTes); aturTes();
    @endunless
    const kelas = document.getElementById('kelas'), box = document.getElementById('boxPasscode');
    const toggle = () => box.style.display = kelas.value === 'Khusus' ? '' : 'none';
    kelas.addEventListener('change', toggle); toggle();
    document.getElementById('posterInput').addEventListener('change', e => {
        const f = e.target.files?.[0]; if (!f) return;
        const r = new FileReader(); r.onload = ev => document.getElementById('posterPreview').src = ev.target.result; r.readAsDataURL(f);
    });
</script>
@endpush
