{{-- Parameter: $label, $nilai, $ikon, $warna (bootstrap), $tautan (opsional) --}}
@php $warna = $warna ?? 'primary'; @endphp
<div class="card border-0 shadow-sm rounded-4 h-100">
    <div class="card-body d-flex justify-content-between align-items-center">
        <div>
            <div class="small text-muted">{{ $label }}</div>
            <div class="h3 fw-bold mb-0">{{ $nilai }}</div>
            @isset($tautan)<a href="{{ $tautan }}" class="small text-decoration-none">Lihat &rarr;</a>@endisset
        </div>
        <span class="rounded-circle bg-{{ $warna }}-subtle text-{{ $warna }} d-inline-flex align-items-center justify-content-center" style="width:44px;height:44px;">
            <i class='bx {{ $ikon }} fs-4'></i>
        </span>
    </div>
</div>
