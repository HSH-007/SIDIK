@extends('layouts.app')
@section('title', ($p ? 'Edit' : 'Unggah') . ' Arsip Pustaka')

@section('content')
@php
    $val = fn ($k, $d = null) => old($k, $p->{$k} ?? ($pre[$k] ?? $d));
    $sel = fn ($k, $rel) => collect(old($k, $p ? $p->{$rel}->pluck('id')->all() : ($pre[$k] ?? [])))->map(fn ($v) => (int) $v)->all();
    $selTujuan = $sel('tujuan_nasional_id', 'tujuanNasional');
    $selVisi = $sel('visi_misi_id', 'visiMisi');
    $selOpd = $sel('perangkat_daerah_id', 'perangkatDaerah');
@endphp
<div class="container" style="max-width: 980px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 fw-bold mb-0">{{ $p ? 'Edit' : 'Unggah' }} Arsip Pustaka</h1>
        <a href="{{ $p ? route('pustaka.show', $p->id) : route('pustaka.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>

    @if ($errors->any())<div class="alert alert-danger small"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif

    <form method="POST" enctype="multipart/form-data" action="{{ $p ? route('pustaka.update', $p->id) : route('pustaka.store') }}">
        @csrf @if ($p) @method('PUT') @endif

        <div class="card border-0 shadow-sm rounded-4 mb-3"><div class="card-body p-4"><div class="row g-3">
            <h2 class="h6 fw-bold mb-0">Informasi Arsip</h2>
            <div class="col-12"><label class="form-label fw-semibold">Judul</label>
                <input type="text" name="judul" class="form-control" maxlength="255" value="{{ $val('judul') }}" required></div>
            <div class="col-md-4"><label class="form-label fw-semibold">Jenis pustaka</label>
                <select name="kategori_pustaka" class="form-select" required>
                    @foreach (\App\Models\Pustaka::KATEGORI as $k)<option @selected($val('kategori_pustaka', 'Arsip Pelatihan') === $k)>{{ $k }}</option>@endforeach</select></div>
            <div class="col-md-4"><label class="form-label fw-semibold">Jenis arsip pelatihan</label>
                <select name="jenis_arsip" class="form-select"><option value="">—</option>
                    @foreach (\App\Models\Pustaka::JENIS_ARSIP as $j)<option value="{{ $j }}" @selected($val('jenis_arsip') === $j)>{{ ucfirst($j) }}</option>@endforeach</select></div>
            <div class="col-md-4"><label class="form-label fw-semibold">Tahun</label>
                <input type="number" name="tahun_terbit" min="1990" max="2100" class="form-control" value="{{ $val('tahun_terbit') }}" required></div>
            <div class="col-md-6"><label class="form-label fw-semibold">Penulis / inovator</label>
                <input type="text" name="penulis_atau_inovator" class="form-control" maxlength="255" value="{{ $val('penulis_atau_inovator') }}" placeholder="Nama peserta/penulis atau tim" required></div>
            <div class="col-md-6"><label class="form-label fw-semibold">Pelatihan sumber (opsional)</label>
                <select name="training_id" class="form-select"><option value="">—</option>
                    @foreach ($pelatihan as $t)<option value="{{ $t->id }}" @selected((int) $val('training_id') === $t->id)>{{ \Illuminate\Support\Str::limit($t->judul, 70) }} ({{ $t->tanggal_mulai->year }})</option>@endforeach</select></div>
            <div class="col-12"><label class="form-label fw-semibold">Ringkasan</label>
                <textarea name="ringkasan" rows="4" class="form-control" maxlength="5000">{{ $val('ringkasan') }}</textarea></div>
        </div></div></div>

        <div class="card border-0 shadow-sm rounded-4 mb-3"><div class="card-body p-4"><div class="row g-3">
            <h2 class="h6 fw-bold mb-0">Berkas</h2>
            <div class="col-md-6"><label class="form-label fw-semibold">Dokumen (PDF/Word/PowerPoint, maks. 15 MB)</label>
                <input type="file" name="file_dokumen" class="form-control" accept=".pdf,.doc,.docx,.ppt,.pptx">
                @if ($p && $p->file_dokumen)<div class="form-text">Berkas saat ini dipertahankan bila tidak diganti.</div>@endif</div>
            <div class="col-md-6"><label class="form-label fw-semibold">atau Tautan eksternal</label>
                <input type="url" name="tautan_eksternal" class="form-control" maxlength="500" value="{{ $val('tautan_eksternal') }}" placeholder="https://"></div>
        </div></div></div>

        <div class="card border-0 shadow-sm rounded-4 mb-3"><div class="card-body p-4">
            <h2 class="h6 fw-bold mb-1">Klasifikasi</h2>
            <p class="small text-muted">Untuk pencarian dan pelaporan. Boleh memilih lebih dari satu (tahan Ctrl/Cmd).</p>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label fw-semibold">Kategori materi</label>
                    <select name="category_id" class="form-select"><option value="">—</option>
                        @foreach ($categories as $c)<option value="{{ $c->id }}" @selected((int) $val('category_id') === $c->id)>{{ $c->nama_kategori }}</option>@endforeach</select></div>
                @if (auth()->user()->role === 'superadmin')
                    <div class="col-md-6"><label class="form-label fw-semibold">OPD pemilik arsip</label>
                        <select name="opd_id" class="form-select"><option value="">—</option>
                            @foreach ($opds as $o)<option value="{{ $o->id }}" @selected((int) $val('opd_id') === $o->id)>{{ $o->nama_opd }}</option>@endforeach</select></div>
                @endif
                <div class="col-md-4"><label class="form-label fw-semibold">Tujuan nasional</label>
                    <select name="tujuan_nasional_id[]" class="form-select" multiple size="6">
                        @foreach ($tujuanNasional as $x)<option value="{{ $x->id }}" @selected(in_array($x->id, $selTujuan, true))>{{ $x->nama }}</option>@endforeach</select></div>
                <div class="col-md-4"><label class="form-label fw-semibold">Visi-misi daerah</label>
                    <select name="visi_misi_id[]" class="form-select" multiple size="6">
                        @forelse ($visiMisi as $x)<option value="{{ $x->id }}" @selected(in_array($x->id, $selVisi, true))>{{ $x->kode }} — {{ \Illuminate\Support\Str::limit($x->uraian, 60) }}</option>
                        @empty<option disabled>Belum diisi Superadmin</option>@endforelse</select></div>
                <div class="col-md-4"><label class="form-label fw-semibold">Perangkat daerah terkait</label>
                    <select name="perangkat_daerah_id[]" class="form-select" multiple size="6">
                        @foreach ($opds as $x)<option value="{{ $x->id }}" @selected(in_array($x->id, $selOpd, true))>{{ $x->singkatan ?: $x->nama_opd }}</option>@endforeach</select></div>
            </div>
        </div></div>

        <div class="card border-0 shadow-sm rounded-4 mb-3"><div class="card-body p-4">
            <div class="form-check mb-2">
                <input type="hidden" name="potensi_krenova" value="0">
                <input class="form-check-input" type="checkbox" name="potensi_krenova" value="1" id="potensi" @checked((bool) $val('potensi_krenova', false))>
                <label class="form-check-label" for="potensi"><strong>Berpotensi KRENOVA</strong> — arsip ini memuat gagasan/aksi perubahan yang dapat dikembangkan menjadi inovasi daerah</label>
            </div>
            <div class="form-check">
                <input type="hidden" name="terbuka_umum" value="0">
                <input class="form-check-input" type="checkbox" name="terbuka_umum" value="1" id="umum" @checked((bool) $val('terbuka_umum', false))>
                <label class="form-check-label" for="umum">Terbuka untuk peserta umum (akun Gmail). Bila tidak dicentang, hanya pegawai yang dapat melihat dan mengunduh.</label>
            </div>
        </div></div>

        <div class="d-flex gap-2 mb-5">
            <button class="btn btn-primary px-4"><i class='bx bx-save me-1'></i> Simpan</button>
            <a href="{{ $p ? route('pustaka.show', $p->id) : route('pustaka.index') }}" class="btn btn-light border">Batal</a>
        </div>
    </form>
</div>
@endsection
