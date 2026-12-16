@extends('layouts.app')
@section('title', ($ide ? 'Ubah' : 'Ajukan') . ' Ide KRENOVA')

@section('content')
<div class="container" style="max-width: 820px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 fw-bold mb-0">{{ $ide ? 'Ubah' : 'Ajukan' }} Ide KRENOVA</h1>
        <a href="{{ $ide ? route('pustaka.krenova.show', $ide->id) : route('pustaka.krenova.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>

    @if ($errors->any())<div class="alert alert-danger small"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif

    <form method="POST" action="{{ $ide ? route('pustaka.krenova.update', $ide->id) : route('pustaka.krenova.store') }}" class="card border-0 shadow-sm rounded-4"><div class="card-body p-4">
        @csrf @if ($ide) @method('PUT') @endif

        <div class="mb-3">
            <label class="form-label fw-semibold">Bersumber dari arsip pustaka</label>
            <select name="pustaka_id" class="form-select">
                <option value="">— Gagasan mandiri (tanpa arsip) —</option>
                @foreach ($pustakaList as $p)
                    <option value="{{ $p->id }}" @selected((int) old('pustaka_id', $pustakaDipilih) === $p->id)>{{ $p->potensi_krenova ? '💡 ' : '' }}{{ \Illuminate\Support\Str::limit($p->judul, 90) }}</option>
                @endforeach
            </select>
            <div class="form-text">Arsip bertanda 💡 telah ditandai berpotensi KRENOVA.</div>
        </div>
        <div class="mb-3"><label class="form-label fw-semibold">Judul ide</label>
            <input type="text" name="judul_ide" class="form-control" maxlength="255" value="{{ old('judul_ide', $ide->judul_ide ?? '') }}" required></div>
        <div class="mb-3"><label class="form-label fw-semibold">Masalah / kebutuhan yang dijawab</label>
            <textarea name="masalah" rows="4" class="form-control" maxlength="5000" required>{{ old('masalah', $ide->masalah ?? '') }}</textarea></div>
        <div class="mb-4"><label class="form-label fw-semibold">Gagasan inovasi</label>
            <textarea name="gagasan" rows="5" class="form-control" maxlength="5000" required>{{ old('gagasan', $ide->gagasan ?? '') }}</textarea>
            <div class="form-text">Jelaskan apa yang ditawarkan, siapa penerima manfaat, dan bagaimana pengembangannya.</div></div>

        <button class="btn btn-primary px-4">{{ $ide ? 'Simpan Perubahan' : 'Ajukan untuk Kurasi' }}</button>
    </div></form>
</div>
@endsection
