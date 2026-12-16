@extends('layouts.app')
@section('title', 'Info & Persyaratan Tugas Belajar')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Informasi & Persyaratan Tugas Belajar</h4>
        <p class="text-muted mb-0">Ketentuan umum, alur pengajuan, dan kelengkapan dokumen Tugas Belajar ASN Kabupaten Kulon Progo.</p>
    </div>
    <a href="{{ route('tubel.pengajuan.create') }}" class="btn btn-kp">
        <i class="bx bx-file-plus me-1"></i> Mulai Ajukan Tugas Belajar
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Ketentuan & Alur Proses</h5>
            </div>
            <div class="card-body">
                <ol class="mb-0 lh-lg">
                    <li>Pegawai ASN melengkapi data usulan studi dan mengunggah <strong>6 dokumen wajib berformat PDF</strong>.</li>
                    <li>Admin OPD memeriksa kelengkapan dan kesesuaian usulan di tingkat unit kerja.</li>
                    <li>BKPSDM Kabupaten Kulon Progo melakukan verifikasi teknis dan substansi kepegawaian.</li>
                    <li>Pejabat berwenang menerbitkan persetujuan / SK Tugas Belajar melalui TTE.</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">6 Dokumen Wajib (PDF)</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush small">
                    <li class="list-group-item px-0">1. Surat Pengantar / Rekomendasi OPD</li>
                    <li class="list-group-item px-0">2. Surat Keterangan Diterima / LoA Perguruan Tinggi</li>
                    <li class="list-group-item px-0">3. Akreditasi Program Studi & Perguruan Tinggi</li>
                    <li class="list-group-item px-0">4. SK CPNS & SK PNS / SK Pangkat Terakhir</li>
                    <li class="list-group-item px-0">5. Penilaian Kinerja Pegawai / SKP</li>
                    <li class="list-group-item px-0">6. Surat Pernyataan Tidak Menjalani Hukuman Disiplin / Komitmen Studi</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection