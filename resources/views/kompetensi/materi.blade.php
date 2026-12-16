@extends('layouts.app')
@section('title', $modul->judul_materi)

@push('styles')
<style>
    .materi-teks img { max-width: 100%; height: auto; }
    .rasio-16x9 { position: relative; width: 100%; padding-top: 56.25%; background: #000; border-radius: .75rem; overflow: hidden; }
    .rasio-16x9 iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; }
</style>
@endpush

@section('content')
<div class="container" style="max-width: 920px;">
    <div class="d-flex justify-content-between align-items-start mb-3 gap-3">
        <div>
            <a href="{{ route('kompetensi.ruang-belajar.index', ['katalog' => $training->id]) }}" class="small text-decoration-none">&larr; {{ $training->judul }}</a>
            <h1 class="h4 fw-bold mb-0 mt-1">{{ $modul->judul_materi }}</h1>
            <div class="small text-muted">{{ $modul->tipe_konten }} · perkiraan {{ $modul->durasi_menit }} menit</div>
        </div>
        @if ($selesai)<span class="badge bg-success">Selesai</span>@endif
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-3"><div class="card-body">
        @switch($modul->tipe_konten)
            @case('PDF')
                <iframe src="{{ route('kompetensi.materi.berkas', [$training->id, $modul->id]) }}" style="width:100%;height:75vh;border:0;" title="{{ $modul->judul_materi }}"></iframe>
                <div class="small mt-2"><a href="{{ route('kompetensi.materi.berkas', [$training->id, $modul->id]) }}" target="_blank">Buka PDF di tab baru</a></div>
                @break
            @case('Video')
                @if ($embed)
                    <div class="rasio-16x9"><iframe src="{{ $embed }}" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"
                        allow="accelerometer; encrypted-media; picture-in-picture" title="{{ $modul->judul_materi }}"></iframe></div>
                @else
                    <a href="{{ $modul->konten_atau_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary"><i class='bx bx-play-circle me-1'></i> Buka Video</a>
                @endif
                @break
            @case('Link')
                <p class="mb-2">Materi ini berada di situs eksternal.</p>
                <a href="{{ $modul->konten_atau_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary"><i class='bx bx-link-external me-1'></i> Buka Materi</a>
                @break
            @default
                <div class="materi-teks">{!! $modul->konten_atau_url !!}</div>
        @endswitch
    </div></div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-5">
        <div>
            @if ($sebelumnya)<a href="{{ route('kompetensi.materi.show', [$training->id, $sebelumnya->id]) }}" class="btn btn-outline-secondary btn-sm">&larr; {{ \Illuminate\Support\Str::limit($sebelumnya->judul_materi, 30) }}</a>@endif
        </div>
        <div class="d-flex gap-2">
            @if ($enrollment && ! $selesai)
                <form method="POST" action="{{ route('kompetensi.materi.selesai', [$training->id, $modul->id]) }}">@csrf
                    <button class="btn btn-success btn-sm"><i class='bx bx-check me-1'></i> Tandai Selesai</button></form>
            @endif
            @if ($berikutnya)<a href="{{ route('kompetensi.materi.show', [$training->id, $berikutnya->id]) }}" class="btn btn-outline-primary btn-sm">{{ \Illuminate\Support\Str::limit($berikutnya->judul_materi, 30) }} &rarr;</a>@endif
        </div>
    </div>
</div>
@endsection
