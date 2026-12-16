@extends('layouts.app')
@section('title', 'Bank Soal — ' . $training->judul)

@section('content')
@php $judulHalaman = 'Bank Soal & Pengaturan Tes'; @endphp
<div>
    @include('kelola._header')

    <div class="row g-3 mb-3">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100"><div class="card-body">
                <h2 class="h6 fw-bold mb-3">Pengaturan Tes &amp; Kelulusan</h2>
                <form method="POST" action="{{ route('kelola.soal.pengaturan', $training->id) }}" class="row g-2">
                    @csrf @method('PUT')
                    <div class="col-md-4"><label class="form-label small mb-1">KKM Post-test</label>
                        <input type="number" step="0.01" min="0" max="100" name="kkm_posttest" class="form-control form-control-sm" value="{{ old('kkm_posttest', $training->kkm_posttest) }}" required></div>
                    <div class="col-md-4"><label class="form-label small mb-1">Durasi (menit)</label>
                        <input type="number" min="1" max="600" name="durasi_tes_menit" class="form-control form-control-sm" value="{{ old('durasi_tes_menit', $training->durasi_tes_menit) }}" placeholder="Tanpa batas"></div>
                    <div class="col-md-4"><label class="form-label small mb-1">Maks. percobaan Post-test</label>
                        <input type="number" min="1" max="10" name="maks_percobaan_posttest" class="form-control form-control-sm" value="{{ old('maks_percobaan_posttest', $training->maks_percobaan_posttest) }}" required></div>
                    <div class="col-md-4"><label class="form-label small mb-1">Min. kehadiran (%)</label>
                        <input type="number" min="0" max="100" name="min_kehadiran_persen" class="form-control form-control-sm" value="{{ old('min_kehadiran_persen', $training->min_kehadiran_persen) }}" required></div>
                    <div class="col-md-4 d-flex align-items-end"><div class="form-check">
                        <input class="form-check-input" type="checkbox" name="acak_soal" value="1" id="acak" @checked(old('acak_soal', $training->acak_soal))>
                        <label class="form-check-label small" for="acak">Acak urutan soal</label></div></div>
                    <div class="col-md-4 d-grid"><button class="btn btn-sm btn-primary mt-auto">Simpan</button></div>
                </form>
                <div class="form-text mt-2">
                    Lulus = nilai Post-test ≥ KKM (nilai terbaik) + kehadiran ≥ minimum (bila ada sesi) + evaluasi terisi.
                    Pre-test: 1 percobaan.
                </div>
            </div></div>
        </div>
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 h-100"><div class="card-body">
                <h2 class="h6 fw-bold mb-3">Impor &amp; Salin Soal</h2>
                <form method="POST" action="{{ route('kelola.soal.impor', $training->id) }}" enctype="multipart/form-data" class="mb-2">
                    @csrf
                    <div class="input-group input-group-sm">
                        <input type="file" name="berkas" accept=".csv,.txt" class="form-control" required>
                        <button class="btn btn-outline-primary">Impor CSV</button>
                    </div>
                    <div class="form-text"><a href="{{ route('kelola.soal.template', $training->id) }}">Unduh template CSV</a> · kolom: tipe, pertanyaan, opsi_a–d, kunci, penjelasan.</div>
                </form>
                <form method="POST" action="{{ route('kelola.soal.salin', $training->id) }}" onsubmit="return confirm('Salin semua soal Pre-test ke Post-test?')">
                    @csrf
                    <button class="btn btn-sm btn-outline-secondary">Salin soal Pre-test ke Post-test</button>
                </form>
            </div></div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-3"><div class="card-body">
        <h2 class="h6 fw-bold mb-3">Tambah Soal</h2>
        @include('kelola._soal-form', ['action' => route('kelola.soal.store', $training->id), 'method' => 'POST', 'tipeDefault' => 'Pretest', 'soal' => null])
    </div></div>

    <div class="row g-3">
        @foreach (['Pretest' => $pretest, 'Posttest' => $posttest] as $judul => $daftar)
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4"><div class="card-body">
                    <h2 class="h6 fw-bold mb-3">{{ $judul }} <span class="badge bg-light text-dark border">{{ $daftar->count() }} soal</span></h2>
                    @forelse ($daftar as $i => $s)
                        <div class="border rounded-3 p-2 mb-2">
                            <div class="d-flex justify-content-between gap-2">
                                <div class="small"><strong>{{ $i + 1 }}.</strong> {{ $s->pertanyaan }}</div>
                                <div class="text-nowrap">
                                    <button class="btn btn-sm btn-outline-secondary py-0" data-bs-toggle="collapse" data-bs-target="#e{{ $s->id }}"><i class='bx bx-edit'></i></button>
                                    <form method="POST" action="{{ route('kelola.soal.destroy', [$training->id, $s->id]) }}" class="d-inline" onsubmit="return confirm('Hapus soal ini?')">
                                        @csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger py-0"><i class='bx bx-trash'></i></button>
                                    </form>
                                </div>
                            </div>
                            <ul class="list-unstyled small mb-0 mt-1">
                                @foreach (['A' => $s->opsi_a, 'B' => $s->opsi_b, 'C' => $s->opsi_c, 'D' => $s->opsi_d] as $k => $teks)
                                    <li class="{{ $s->kunci_jawaban === $k ? 'fw-bold text-success' : 'text-muted' }}">{{ $k }}. {{ $teks }} @if ($s->kunci_jawaban === $k)✔@endif</li>
                                @endforeach
                            </ul>
                            <div class="collapse mt-2" id="e{{ $s->id }}">
                                @include('kelola._soal-form', ['action' => route('kelola.soal.update', [$training->id, $s->id]), 'method' => 'PUT', 'tipeDefault' => $s->tipe, 'soal' => $s])
                            </div>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Belum ada soal {{ $judul }}.</p>
                    @endforelse
                </div></div>
            </div>
        @endforeach
    </div>
</div>
@endsection
