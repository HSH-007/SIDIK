{{-- Parameter: $judul, $rows (koleksi berisi nama & n), $info (opsional) --}}
@php $maks = max(1, (int) $rows->max('n')); @endphp
<div class="card border-0 shadow-sm rounded-4 h-100"><div class="card-body">
    <h3 class="h6 fw-bold mb-1">{{ $judul }}</h3>
    @isset($info)<div class="small text-muted mb-2">{{ $info }}</div>@endisset
    @forelse ($rows as $r)
        <div class="mb-2">
            <div class="d-flex justify-content-between small"><span>{{ \Illuminate\Support\Str::limit($r->nama, 48) }}</span><strong>{{ $r->n }}</strong></div>
            <div class="progress" style="height:6px"><div class="progress-bar" style="width: {{ round($r->n / $maks * 100) }}%"></div></div>
        </div>
    @empty
        <div class="small text-muted">Belum ada data.</div>
    @endforelse
</div></div>
