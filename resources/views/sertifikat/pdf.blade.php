<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Sertifikat {{ $nomor }}</title>
<style>
    @page { margin: 0; size: 841.89pt 595.28pt; }
    body { margin: 0; padding: 0; font-family: 'DejaVu Sans', sans-serif; color: #1f2937; background: #ffffff; }
    .abs { position: absolute; }
    .teks { text-align: center; }
    .lembaga { font-size: 12pt; font-weight: bold; text-transform: uppercase; color: {{ $warna['utama'] }}; line-height: 1.25; }
    .judul { font-size: 30pt; font-weight: bold; letter-spacing: 1pt; color: {{ $warna['judul'] }}; margin: 2pt 0 0; line-height: 1.1; }
    .nomor { font-size: 10pt; margin: 1pt 0 8pt; }
    .para { font-size: 10pt; line-height: 1.4; margin: 0 auto; }
    .nama { font-weight: bold; text-decoration: underline; margin: 6pt 0 2pt; line-height: 1.2; }
    .nip { font-size: 9pt; color: #4b5563; margin: 0 0 4pt; }
    .acara { font-size: 10pt; line-height: 1.4; margin: 4pt auto 0; }
    .ttd { font-size: 9.5pt; line-height: 1.35; text-align: left; }
    .kecil { font-size: 7.5pt; color: #6b7280; }
</style>
</head>
<body>
    {{-- Hiasan sudut --}}
    <img class="abs" style="left:0; top:0; width:220pt; height:88pt;" src="{{ $dekor['tl'] }}" alt="">
    <img class="abs" style="right:0; top:0; width:220pt; height:88pt;" src="{{ $dekor['tr'] }}" alt="">
    <img class="abs" style="left:0; bottom:0; width:220pt; height:88pt;" src="{{ $dekor['bl'] }}" alt="">
    <img class="abs" style="right:0; bottom:0; width:220pt; height:88pt;" src="{{ $dekor['br'] }}" alt="">

    {{-- Bingkai --}}
    <div class="abs" style="left:38pt; top:36pt; width:759pt; height:518pt; border:2.5pt solid {{ $warna['aksen'] }}; background:#ffffff;"></div>

    @if ($logo)
        <img class="abs" style="left:271pt; top:170pt; width:300pt; opacity:0.08;" src="{{ $logo }}" alt="">
    @endif

    {{-- Isi --}}
    <div class="abs teks" style="left:62pt; top:46pt; width:718pt;">
        @if ($logo)<img style="height:46pt;" src="{{ $logo }}" alt="">@endif
        <div class="lembaga">{{ $lembaga }}</div>
        <div class="judul">SERTIFIKAT</div>
        <div class="nomor">Nomor : {{ $nomor }}</div>

        <div class="para" style="width:640pt;">
            {{ $jabatanPenandatangan }}, berdasarkan {{ $dasar }}, dengan ini menyatakan bahwa Saudara/Saudari yang tersebut di bawah ini:
        </div>

        <div class="nama" style="font-size:{{ $ukuranNama }}pt;">{{ $nama }}</div>
        @if ($nip)<div class="nip">NIP {{ $nip }}</div>@endif

        <div class="acara" style="width:660pt;">
            Telah mengikuti <strong>{{ $jenisJudul }}</strong> yang diselenggarakan oleh {{ $penyelenggara }}
            pada tanggal {{ $tanggalAcara }} meliputi <strong>{{ $jp }} jam pelajaran</strong>@if ($predikat) dengan <strong>{{ $predikat }}</strong>@endif.
        </div>
    </div>

    {{-- QR verifikasi --}}
    <div class="abs" style="left:78pt; top:424pt; width:120pt;">
        <img style="width:76pt; height:76pt;" src="{{ $qr }}" alt="QR verifikasi">
        <div class="kecil" style="margin-top:2pt;">Pindai untuk memverifikasi<br>keaslian sertifikat</div>
    </div>

    {{-- Penandatangan --}}
    <div class="abs ttd" style="left:468pt; top:410pt; width:300pt;">
        {{ $tempat }}, {{ $tanggalTerbit }}<br>
        Ditandatangani secara elektronik oleh<br>
        {{ $jabatanPenandatangan }}<br><br>
        <strong>{{ $ttdNama }}</strong><br>
        @if ($ttdPangkat){{ $ttdPangkat }}<br>@endif
        @if ($ttdNip)NIP {{ $ttdNip }}@endif
    </div>
</body>
</html>
