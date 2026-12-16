@extends('layouts.app')
@section('title', $tipe . ' — ' . $training->judul)

@section('content')
<div class="container" style="max-width: 860px;">
    <div class="d-flex justify-content-between align-items-start mb-3 gap-3">
        <div>
            <div class="small text-muted">{{ $training->judul }}</div>
            <h1 class="h4 fw-bold mb-0">{{ $tipe }}</h1>
            <div class="small text-muted">{{ $soals->count() }} soal · pilihan ganda @if ($tenggat) · batas waktu {{ $training->durasi_tes_menit }} menit @endif</div>
        </div>
        @if ($tenggat)
            <div class="text-end"><div class="small text-muted">Sisa waktu</div><div class="h4 fw-bold mb-0 font-monospace" id="sisaWaktu">--:--</div></div>
        @endif
    </div>

    <form method="POST" id="formTes" action="{{ route('kompetensi.tes.kirim', [$training->id, $slug]) }}">
        @csrf
        <input type="hidden" name="attempt_id" value="{{ $attempt->id }}">

        @foreach ($soals as $i => $s)
            <div class="card border-0 shadow-sm rounded-4 mb-3"><div class="card-body">
                <div class="fw-semibold mb-2">{{ $i + 1 }}. {{ $s->pertanyaan }}</div>
                @foreach (['A' => $s->opsi_a, 'B' => $s->opsi_b, 'C' => $s->opsi_c, 'D' => $s->opsi_d] as $k => $teks)
                    <div class="form-check mb-1">
                        <input class="form-check-input jawab" type="radio" name="jawaban[{{ $s->id }}]" id="q{{ $s->id }}{{ $k }}" value="{{ $k }}">
                        <label class="form-check-label" for="q{{ $s->id }}{{ $k }}">{{ $k }}. {{ $teks }}</label>
                    </div>
                @endforeach
            </div></div>
        @endforeach

        <div class="d-flex justify-content-between align-items-center mb-5">
            <span class="small text-muted">Terjawab <strong id="terjawab">0</strong> / {{ $soals->count() }}</span>
            <button class="btn btn-primary text-white fw-semibold px-4" id="btnKirim">Kirim Jawaban</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const form = document.getElementById('formTes'), total = {{ $soals->count() }};
    const hitung = () => document.getElementById('terjawab').textContent =
        new Set([...document.querySelectorAll('.jawab:checked')].map(r => r.name)).size;
    document.querySelectorAll('.jawab').forEach(r => r.addEventListener('change', hitung));
    let kirimOtomatis = false;
    form.addEventListener('submit', e => {
        if (kirimOtomatis) return;
        const sisa = total - new Set([...document.querySelectorAll('.jawab:checked')].map(r => r.name)).size;
        if (sisa > 0 && !confirm(sisa + ' soal belum dijawab. Kirim sekarang?')) e.preventDefault();
    });
    @if ($tenggat)
    const akhir = new Date("{{ $tenggat->toIso8601String() }}").getTime(), el = document.getElementById('sisaWaktu');
    const tick = () => {
        const s = Math.max(0, Math.floor((akhir - Date.now()) / 1000));
        el.textContent = String(Math.floor(s / 60)).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0');
        if (s <= 0) { kirimOtomatis = true; clearInterval(t); form.submit(); }
    };
    const t = setInterval(tick, 1000); tick();
    @endif
</script>
@endpush
