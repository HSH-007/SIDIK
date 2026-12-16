@extends('layouts.app')
@section('title', 'Materi — ' . $training->judul)

@section('content')
@php
    $judulHalaman = 'Materi Pembelajaran';
    $ikon = ['PDF' => 'bxs-file-pdf text-danger', 'Video' => 'bx-play-circle text-primary', 'Link' => 'bx-link text-info', 'Teks' => 'bx-text text-secondary'];
@endphp
<div>
    @include('kelola._header')

    <div class="row g-3 mb-3">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100"><div class="card-body">
                <h2 class="h6 fw-bold mb-3">Tambah Materi</h2>
                @include('kelola._materi-form', ['action' => route('kelola.materi.store', $training->id), 'method' => 'POST', 'uid' => 'baru', 'm' => null])
            </div></div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100"><div class="card-body">
                <h2 class="h6 fw-bold mb-3">Pengaturan</h2>
                <form method="POST" action="{{ route('kelola.materi.pengaturan', $training->id) }}">
                    @csrf @method('PUT')
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="materi_wajib_sebelum_posttest" value="1" id="wajib" @checked($training->materi_wajib_sebelum_posttest)>
                        <label class="form-check-label small" for="wajib">Post-test baru terbuka setelah seluruh materi ditandai selesai</label>
                    </div>
                    <button class="btn btn-sm btn-outline-primary">Simpan</button>
                </form>
                <div class="small text-muted mt-3">{{ $modules->count() }} materi · total {{ $modules->sum('durasi_menit') }} menit · {{ $pesertaAktif }} peserta aktif.</div>
            </div></div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4"><div class="card-body">
        <h2 class="h6 fw-bold mb-3">Daftar Materi (urutan belajar)</h2>
        @forelse ($modules as $i => $m)
            <div class="border rounded-3 p-2 mb-2">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <span class="text-muted small me-1">{{ $i + 1 }}.</span>
                        <i class='bx {{ $ikon[$m->tipe_konten] ?? 'bx-file' }}'></i>
                        <span class="fw-semibold">{{ $m->judul_materi }}</span>
                        <span class="small text-muted ms-2">{{ $m->tipe_konten }} · {{ $m->durasi_menit }} menit · selesai oleh {{ $m->completions_count }}/{{ $pesertaAktif }}</span>
                    </div>
                    <div class="d-flex gap-1">
                        <a class="btn btn-sm btn-outline-secondary py-0" target="_blank" href="{{ route('kompetensi.materi.show', [$training->id, $m->id]) }}" title="Pratinjau"><i class='bx bx-show'></i></a>
                        @foreach (['naik' => 'bx-chevron-up', 'turun' => 'bx-chevron-down'] as $arah => $ic)
                            <form method="POST" action="{{ route('kelola.materi.pindah', [$training->id, $m->id]) }}" class="d-inline">
                                @csrf <input type="hidden" name="arah" value="{{ $arah }}">
                                <button class="btn btn-sm btn-outline-secondary py-0" @disabled(($arah === 'naik' && $i === 0) || ($arah === 'turun' && $i === $modules->count() - 1))><i class='bx {{ $ic }}'></i></button>
                            </form>
                        @endforeach
                        <button class="btn btn-sm btn-outline-secondary py-0" data-bs-toggle="collapse" data-bs-target="#em{{ $m->id }}"><i class='bx bx-edit'></i></button>
                        <form method="POST" action="{{ route('kelola.materi.destroy', [$training->id, $m->id]) }}" class="d-inline" onsubmit="return confirm('Hapus materi ini beserta catatan penyelesaiannya?')">
                            @csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger py-0"><i class='bx bx-trash'></i></button>
                        </form>
                    </div>
                </div>
                <div class="collapse mt-2" id="em{{ $m->id }}">
                    @include('kelola._materi-form', ['action' => route('kelola.materi.update', [$training->id, $m->id]), 'method' => 'PUT', 'uid' => $m->id, 'm' => $m])
                </div>
            </div>
        @empty
            <p class="text-muted small mb-0">Belum ada materi. Tambahkan materi pertama di atas.</p>
        @endforelse
    </div></div>
</div>
@endsection

@push('scripts')
<script>
    // Tampilkan hanya kolom yang relevan; kolom tersembunyi dinonaktifkan agar tidak ikut terkirim
    document.querySelectorAll('.form-materi').forEach(form => {
        const sel = form.querySelector('.tipe-konten');
        const atur = () => {
            const t = sel.value;
            [['.f-pdf', t === 'PDF'], ['.f-url', t === 'Video' || t === 'Link'], ['.f-teks', t === 'Teks']].forEach(([k, tampil]) => {
                const el = form.querySelector(k);
                el.style.display = tampil ? '' : 'none';
                el.querySelectorAll('input,textarea').forEach(x => x.disabled = !tampil);
            });
        };
        sel.addEventListener('change', atur); atur();
    });
</script>
@endpush
