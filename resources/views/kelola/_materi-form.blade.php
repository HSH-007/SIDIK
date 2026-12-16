{{-- Parameter: $action, $method (POST|PUT), $uid (id unik), $m (nullable TrainingModule) --}}
@php
    $v = fn ($k, $d = '') => old($k, $m->{$k} ?? $d);
    $tipeAwal = $v('tipe_konten', 'PDF');
@endphp
<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="row g-2 form-materi" data-uid="{{ $uid }}">
    @csrf
    @if ($method === 'PUT') @method('PUT') @endif
    <div class="col-md-5">
        <label class="form-label small mb-1">Judul materi</label>
        <input type="text" name="judul_materi" class="form-control form-control-sm" maxlength="255" value="{{ $v('judul_materi') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label small mb-1">Jenis</label>
        <select name="tipe_konten" class="form-select form-select-sm tipe-konten" required>
            @foreach (\App\Models\TrainingModule::TIPE as $t)<option @selected($tipeAwal === $t)>{{ $t }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-label small mb-1">Durasi (menit)</label>
        <input type="number" name="durasi_menit" min="1" max="600" class="form-control form-control-sm" value="{{ $v('durasi_menit', 30) }}" required>
    </div>
    <div class="col-md-2 d-grid"><button class="btn btn-sm btn-primary mt-auto">Simpan</button></div>

    <div class="col-12 f-pdf">
        <label class="form-label small mb-1">Berkas PDF (maks. 20 MB){{ $m && $m->file_path ? ' — kosongkan untuk mempertahankan berkas saat ini' : '' }}</label>
        <input type="file" name="berkas" accept="application/pdf" class="form-control form-control-sm">
    </div>
    <div class="col-12 f-url">
        <label class="form-label small mb-1">Tautan (https://…) — untuk Video: YouTube/Vimeo agar tampil di halaman</label>
        <input type="url" name="konten_atau_url" class="form-control form-control-sm" maxlength="500" value="{{ in_array($tipeAwal, ['Video', 'Link']) ? $v('konten_atau_url') : '' }}" placeholder="https://">
    </div>
    <div class="col-12 f-teks">
        <label class="form-label small mb-1">Isi materi</label>
        <textarea name="konten_atau_url" rows="6" class="form-control form-control-sm" placeholder="Teks materi (tag aman seperti paragraf, daftar, tabel, tautan)">{{ $tipeAwal === 'Teks' ? $v('konten_atau_url') : '' }}</textarea>
    </div>
</form>
