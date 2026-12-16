<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Verifikasi Sertifikat — SIDIK Kulon Progo</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width: 640px;">
    <div class="text-center mb-4">
        <img src="{{ asset('images/logo-bkpsdm.jpg') }}" alt="BKPSDM" style="height:56px;">
        <h1 class="h5 fw-bold mt-2 mb-0">Verifikasi Sertifikat SIDIK</h1>
        <div class="small text-muted">BKPSDM Kabupaten Kulon Progo</div>
    </div>

    @if ($cert)
        @php $t = $cert->enrollment->training; @endphp
        <div class="card border-success shadow-sm"><div class="card-body">
            <div class="alert alert-success mb-3"><strong>✔ Sertifikat VALID</strong> — tercatat dan ditandatangani secara elektronik.</div>
            <dl class="row mb-0 small">
                <dt class="col-sm-4">Nomor</dt><dd class="col-sm-8">{{ $cert->nomor_sertifikat }}</dd>
                <dt class="col-sm-4">Nama</dt><dd class="col-sm-8">{{ $cert->enrollment->user->name }}</dd>
                <dt class="col-sm-4">Pelatihan</dt><dd class="col-sm-8">{{ $t->judul }}</dd>
                <dt class="col-sm-4">Jam Pelajaran</dt><dd class="col-sm-8">{{ $cert->jumlah_jp }} JP</dd>
                <dt class="col-sm-4">Penyelenggara</dt><dd class="col-sm-8">{{ $t->opd?->nama_opd ?? '-' }}</dd>
                <dt class="col-sm-4">Tanggal terbit</dt><dd class="col-sm-8">{{ $cert->tanggal_terbit->locale('id')->translatedFormat('j F Y') }}</dd>
                <dt class="col-sm-4">Ditandatangani</dt><dd class="col-sm-8">{{ $cert->penandatangan?->name }} ({{ $cert->penandatangan?->jabatan }})</dd>
            </dl>
        </div></div>
    @else
        <div class="card border-danger shadow-sm"><div class="card-body">
            <div class="alert alert-danger mb-0"><strong>✖ Sertifikat tidak ditemukan atau belum disahkan.</strong><br>
            <span class="small">Periksa kembali kode pada QR. Hubungi BKPSDM bila Anda yakin dokumen ini asli.</span></div>
        </div></div>
    @endif
</div>
</body>
</html>
