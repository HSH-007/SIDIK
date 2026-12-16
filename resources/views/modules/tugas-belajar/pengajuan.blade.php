@extends('layouts.app')
@section('title', 'Pengajuan Tugas Belajar')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Pengajuan Tugas Belajar ASN</h4>
    <p class="text-muted mb-0">Lengkapi tahapan pengajuan dan unggah seluruh dokumen persyaratan berformat PDF.</p>
</div>

@if($pengajuanAktif)
    <div class="alert alert-warning d-flex align-items-center justify-content-between" role="alert">
        <div>
            <strong>Perhatian:</strong> Anda masih memiliki pengajuan aktif dengan Nomor Registrasi
            <strong>{{ $pengajuanAktif->nomor_registrasi }}</strong> ({{ $pengajuanAktif->status_pengajuan }}).
        </div>
        <a href="{{ route('tubel.status') }}" class="btn btn-sm btn-warning">Lihat Status</a>
    </div>
@endif

<div class="card">
    <div class="card-header border-bottom">
        <ul class="nav nav-pills nav-fill" id="tubelWizardTabs" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" id="step1-tab" data-bs-toggle="pill" data-bs-target="#step1" type="button">
                    1. Data Diri ASN
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="step2-tab" data-bs-toggle="pill" data-bs-target="#step2" type="button">
                    2. Rencana Studi Tujuan
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="step3-tab" data-bs-toggle="pill" data-bs-target="#step3" type="button">
                    3. Unggah Dokumen Persyaratan
                </button>
            </li>
        </ul>
    </div>

    <form action="{{ route('tubel.pengajuan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card-body">
            <div class="tab-content p-0">
                <!-- STEP 1: DATA DIRI (AUTOFILL) -->
                <div class="tab-pane fade show active" id="step1" role="tabpanel">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control bg-light" value="{{ $user->name }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NIP</label>
                            <input type="text" class="form-control bg-light" value="{{ $user->nip }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Unit Kerja / OPD</label>
                            <input type="text" class="form-control bg-light" value="{{ $user->opd->nama_opd ?? '-' }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jabatan & Pangkat/Golongan</label>
                            <input type="text" class="form-control bg-light" value="{{ $user->jabatan }} ({{ $user->pangkat_golongan }})" readonly>
                        </div>
                    </div>
                    <div class="mt-4 text-end">
                        <button type="button" class="btn btn-primary" onclick="document.getElementById('step2-tab').click()">
                            Lanjut ke Rencana Studi <i class="bx bx-chevron-right"></i>
                        </button>
                    </div>
                </div>

                <!-- STEP 2: PENDIDIKAN TUJUAN -->
                <div class="tab-pane fade" id="step2" role="tabpanel">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Jenjang Studi <span class="text-danger">*</span></label>
                            <select name="jenjang_studi" class="form-select" required>
                                <option value="">Pilih Jenjang</option>
                                @foreach(['D4', 'S1', 'S2', 'S3', 'Spesialis'] as $j)
                                    <option value="{{ $j }}" {{ old('jenjang_studi') === $j ? 'selected' : '' }}>{{ $j }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Sumber Pendanaan <span class="text-danger">*</span></label>
                            <select name="jenis_pendanaan" class="form-select" required>
                                @foreach(['APBD', 'APBN/Beasiswa', 'Mandiri'] as $p)
                                    <option value="{{ $p }}" {{ old('jenis_pendanaan') === $p ? 'selected' : '' }}>{{ $p }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Akreditasi Prodi <span class="text-danger">*</span></label>
                            <input type="text" name="akreditasi_prodi" value="{{ old('akreditasi_prodi') }}" class="form-control" placeholder="Contoh: Unggul / A / B" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Perguruan Tinggi Tujuan <span class="text-danger">*</span></label>
                            <input type="text" name="universitas_tujuan" value="{{ old('universitas_tujuan') }}" class="form-control" placeholder="Contoh: Universitas Gadjah Mada" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Program Studi Tujuan <span class="text-danger">*</span></label>
                            <input type="text" name="program_studi" value="{{ old('program_studi') }}" class="form-control" placeholder="Contoh: Magister Administrasi Publik" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Rencana Mulai Studi <span class="text-danger">*</span></label>
                            <input type="date" name="rencana_mulai" value="{{ old('rencana_mulai') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Rencana Selesai Studi <span class="text-danger">*</span></label>
                            <input type="date" name="rencana_selesai" value="{{ old('rencana_selesai') }}" class="form-control" required>
                        </div>
                    </div>
                    <div class="mt-4 d-flex justify-content-between">
                        <button type="button" class="btn btn-outline-secondary" onclick="document.getElementById('step1-tab').click()">
                            <i class="bx bx-chevron-left"></i> Kembali
                        </button>
                        <button type="button" class="btn btn-primary" onclick="document.getElementById('step3-tab').click()">
                            Lanjut ke Unggah Dokumen <i class="bx bx-chevron-right"></i>
                        </button>
                    </div>
                </div>

                <!-- STEP 3: UNGGAH DOKUMEN PERSYARATAN -->
                <div class="tab-pane fade" id="step3" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 50px;">No.</th>
                                    <th>Jenis Dokumen Persyaratan</th>
                                    <th style="width: 340px;">Unggah File (PDF, Maks. 5 MB)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($dokumenWajib as $key => $label)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="fw-medium">{{ $label }} <span class="text-danger">*</span></td>
                                        <td>
                                            <input type="file" name="dokumen[{{ $key }}]" accept="application/pdf" class="form-control form-control-sm" required>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4 d-flex justify-content-between">
                        <button type="button" class="btn btn-outline-secondary" onclick="document.getElementById('step2-tab').click()">
                            <i class="bx bx-chevron-left"></i> Kembali
                        </button>
                        <button type="submit" class="btn btn-success">
                            <i class="bx bx-send me-1"></i> Selesai & Ajukan Tugas Belajar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection