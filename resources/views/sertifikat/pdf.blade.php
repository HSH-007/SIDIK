<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Sertifikat {{ $cert->nomor_sertifikat }}</title>
<style>
    @page { margin: 0; }
    body { margin: 0; font-family: 'DejaVu Sans', sans-serif; color: #1f2937; }
    .bingkai { margin: 22px; border: 4px solid #5b21b6; padding: 6px; height: 520px; }
    .dalam { border: 1px solid #d98218; height: 506px; padding: 18px 36px; text-align: center; }
    .instansi { font-size: 11px; letter-spacing: 2px; text-transform: uppercase; color: #5b21b6; margin-top: 4px; }
    h1 { font-family: 'DejaVu Serif', serif; font-size: 34px; letter-spacing: 6px; margin: 10px 0 2px; color: #5b21b6; }
    .nomor { font-size: 11px; color: #6b7280; margin-bottom: 14px; }
    .label { font-size: 12px; color: #4b5563; }
    .nama { font-family: 'DejaVu Serif', serif; font-size: 26px; font-weight: bold; margin: 6px 0 2px; border-bottom: 1px solid #d98218; display: inline-block; padding: 0 24px 4px; }
    .nip { font-size: 11px; color: #6b7280; margin-bottom: 8px; }
    .judul { font-size: 17px; font-weight: bold; margin: 6px 40px; }
    .rincian { font-size: 12px; margin-top: 6px; }
    table.ttd { width: 100%; margin-top: 16px; border-collapse: collapse; }
    table.ttd td { vertical-align: bottom; font-size: 11px; }
    .qr { width: 86px; height: 86px; }
    .catatan { font-size: 9px; color: #6b7280; }
</style>
</head>
<body>
<div class="bingkai"><div class="dalam">
    @if ($logo)<img src="{{ $logo }}" alt="" style="height:46px;">@endif
    <div class="instansi">Pemerintah Kabupaten Kulon Progo — {{ $training->opd?->nama_opd ?? 'BKPSDM' }}</div>
    <h1>SERTIFIKAT</h1>
    <div class="nomor">Nomor: {{ $cert->nomor_sertifikat }}</div>

    <div class="label">diberikan kepada</div>
    <div class="nama">{{ $peserta->name }}</div>
    @if ($peserta->nip)<div class="nip">NIP {{ $peserta->nip }}</div>@else<div class="nip">&nbsp;</div>@endif

    <div class="label">yang telah menyelesaikan dan dinyatakan lulus pada</div>
    <div class="judul">{{ $training->judul }}</div>
    <div class="rincian">
        {{ $training->jenis_pelatihan }} · {{ $training->tanggal_mulai->locale('id')->translatedFormat('j F Y') }}
        @if (! $training->tanggal_selesai->isSameDay($training->tanggal_mulai)) – {{ $training->tanggal_selesai->locale('id')->translatedFormat('j F Y') }} @endif
        · <strong>{{ $cert->jumlah_jp }} Jam Pelajaran</strong>
    </div>

    <table class="ttd">
        <tr>
            <td style="width:28%; text-align:left;">
                <img class="qr" src="{{ $qr }}" alt="QR verifikasi"><br>
                <span class="catatan">Pindai untuk memverifikasi keaslian</span>
            </td>
            <td style="width:30%;"></td>
            <td style="width:42%; text-align:center;">
                Kulon Progo, {{ $cert->tanggal_terbit->locale('id')->translatedFormat('j F Y') }}<br>
                {{ $penandatangan->jabatan ?: 'Kepala ' . ($training->opd?->nama_opd ?? '') }},<br><br>
                <span class="catatan">Disetujui secara elektronik<br>{{ $cert->tte_signed_at?->format('d/m/Y H:i') }} WIB</span><br><br>
                <strong>{{ $penandatangan->name }}</strong><br>
                @if ($penandatangan->nip)NIP {{ $penandatangan->nip }}@endif
            </td>
        </tr>
    </table>
</div></div>
</body>
</html>
