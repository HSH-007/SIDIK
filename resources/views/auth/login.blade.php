<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — SIDIK BKPSDM Kulon Progo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        :root {
            --kp-plum: #3b1c71;
            --kp-indigo: #5b21b6;
            --kp-gold: #d98218;
            --kp-bg: #f5f5f9;
            --kp-border: #d9dee3;
            --kp-text: #566a7f;
            --kp-heading: #32264d;
        }

        body {
            min-height: 100vh;
            margin: 0;
            background-color: var(--kp-bg);
            color: var(--kp-text);
            font-family: "Public Sans", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }

        .sneat-auth-wrapper {
            min-height: 100vh;
            display: flex;
        }

        .sneat-left-panel {
            flex: 1 1 62%;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.5rem;
            border-right: 1px solid #eceef1;
        }

        .sneat-illustration-box {
            max-width: 540px;
            width: 100%;
            text-align: center;
        }

        .sneat-hero-card {
            background: linear-gradient(145deg, #f6f3fc 0%, #ffffff 65%, #fef8ef 100%);
            border: 1px solid #ece7f8;
            border-radius: 1rem;
            padding: 2.25rem 1.75rem;
        }

        .sneat-right-panel {
            flex: 1 1 38%;
            min-width: 360px;
            max-width: 520px;
            background: #ffffff;
            padding: 2.25rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand-logo-row {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .brand-logo-row img {
            width: 40px;
            height: 40px;
            object-fit: contain;
            border-radius: 0.5rem;
            border: 1px solid #eceef1;
            padding: 2px;
            background: #fff;
        }

        .form-label-sneat {
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--kp-heading);
            margin-bottom: 0.4rem;
        }

        .form-control {
            border-color: var(--kp-border);
            border-radius: 0.375rem;
            padding: 0.55rem 0.85rem;
            font-size: 0.9rem;
        }

        .form-control:focus {
            border-color: var(--kp-indigo);
            box-shadow: 0 0 0 0.15rem rgba(91, 33, 182, 0.12);
        }

        .btn-sneat-primary {
            background-color: var(--kp-indigo);
            border-color: var(--kp-indigo);
            color: #fff;
            font-weight: 600;
            padding: 0.58rem 1rem;
            border-radius: 0.375rem;
        }

        .btn-sneat-primary:hover {
            background-color: var(--kp-plum);
            border-color: var(--kp-plum);
            color: #fff;
        }

        .btn-sneat-outline {
            background-color: #fff;
            border: 1px solid var(--kp-indigo);
            color: var(--kp-indigo);
            font-weight: 600;
            padding: 0.52rem 1rem;
            border-radius: 0.375rem;
        }

        .btn-sneat-outline:hover {
            background-color: #f6f3fc;
            color: var(--kp-plum);
        }

        .btn-sneat-gmail {
            background-color: #fff;
            border: 1px solid #16a34a;
            color: #15803d;
            font-weight: 600;
            padding: 0.52rem 1rem;
            border-radius: 0.375rem;
        }

        .btn-sneat-gmail:hover {
            background-color: #f0fdf4;
            color: #166534;
        }

        .nav-tabs-sneat .nav-link {
            border: none;
            border-bottom: 2px solid transparent;
            color: var(--kp-text);
            font-weight: 600;
            font-size: 0.85rem;
            padding: 0.5rem 0.75rem;
            background: transparent;
        }

        .nav-tabs-sneat .nav-link.active {
            color: var(--kp-indigo);
            border-bottom-color: var(--kp-indigo);
            background: transparent;
        }

        @media (max-width: 991.98px) {
            .sneat-left-panel {
                display: none;
            }
            .sneat-right-panel {
                max-width: 100%;
                min-width: 100%;
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>
<body>
<div class="sneat-auth-wrapper">
    {{-- Panel Kiri (Gaya Split Sneat) --}}
    <div class="sneat-left-panel">
        <div class="sneat-illustration-box">
            <div class="sneat-hero-card">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                     style="width: 76px; height: 76px; background: rgba(91, 33, 182, 0.1); color: var(--kp-indigo);">
                    <i class='bx bx-buildings fs-1'></i>
                </div>
                <h2 class="h4 fw-bold mb-2" style="color: var(--kp-heading);">
                    SIDIK Corporate University
                </h2>
                <p class="small text-muted mb-4">
                    Badan Kepegawaian dan Pengembangan Sumber Daya Manusia<br>
                    Kabupaten Kulon Progo
                </p>

                <div class="row g-2 text-start small">
                    <div class="col-6">
                        <div class="p-3 bg-white rounded-3 border h-100">
                            <div class="fw-semibold mb-1" style="color: var(--kp-plum);">
                                <i class='bx bx-id-card me-1'></i> Kepegawaian
                            </div>
                            <div class="text-muted" style="font-size: 0.78rem;">
                                ASN, Admin OPD, Kepala OPD &amp; Superadmin
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-white rounded-3 border h-100">
                            <div class="fw-semibold mb-1" style="color: #15803d;">
                                <i class='bx bxl-gmail me-1'></i> Peserta Umum
                            </div>
                            <div class="text-muted" style="font-size: 0.78rem;">
                                Masuk cepat menggunakan akun @gmail.com
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Panel Kanan (Form Login Simpel) --}}
    <div class="sneat-right-panel">
        <div class="brand-logo-row">
            <img src="{{ asset('images/logo-bkpsdm.jpg') }}" alt="Logo BKPSDM Kulon Progo">
            <div>
                <div class="fw-bold fs-5 lh-1" style="color: var(--kp-heading);">SIDIK</div>
                <div class="text-muted mt-1" style="font-size: 0.75rem;">BKPSDM Kab. Kulon Progo</div>
            </div>
        </div>

        <p class="small mb-3" style="color: var(--kp-text);">
            Silakan login menggunakan <strong>NIP / Email Kepegawaian</strong> dan <strong>Password</strong> Anda.
        </p>

        @if ($errors->any())
            <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if (session('status'))
            <div class="alert alert-success py-2 px-3 small mb-3" role="alert">
                {{ session('status') }}
            </div>
        @endif

        @php
            $activeTab = old('login_channel', 'kepegawaian');
        @endphp

        <ul class="nav nav-tabs nav-tabs-sneat mb-3" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $activeTab === 'kepegawaian' ? 'active' : '' }}"
                        data-bs-toggle="pill"
                        data-bs-target="#tab-pegawai"
                        type="button"
                        role="tab">
                    Akun Kepegawaian
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $activeTab === 'gmail' ? 'active' : '' }}"
                        data-bs-toggle="pill"
                        data-bs-target="#tab-gmail"
                        type="button"
                        role="tab">
                    Gmail (Umum)
                </button>
            </li>
        </ul>

        <div class="tab-content">
            {{-- Form Kepegawaian --}}
            <div class="tab-pane fade {{ $activeTab === 'kepegawaian' ? 'show active' : '' }}"
                 id="tab-pegawai"
                 role="tabpanel">
                <form method="POST" action="{{ route('login.pegawai') }}">
                    @csrf
                    <input type="hidden" name="login_channel" value="kepegawaian">

                    <div class="mb-3">
                        <label for="identitas" class="form-label-sneat">NIP atau Email</label>
                        <input type="text"
                               id="identitas"
                               name="identitas"
                               value="{{ old('identitas') }}"
                               class="form-control"
                               placeholder="Masukkan NIP atau email kepegawaian"
                               required
                               autofocus>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="password" class="form-label-sneat m-0">Password</label>
                        </div>
                        <div class="input-group">
                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="form-control"
                                   placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                   required>
                            <button class="btn btn-outline-secondary"
                                    type="button"
                                    id="togglePasswordBtn"
                                    aria-label="Tampilkan password">
                                <i class='bx bx-hide' id="togglePasswordIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label small" for="remember">Ingat saya</label>
                    </div>

                    <button type="submit" class="btn btn-sneat-primary w-100 mb-3">
                        Log in
                    </button>
                </form>

                <div class="d-grid gap-2 pt-2 border-top">
                    <a href="{{ route('pustaka.index') }}" class="btn btn-sneat-outline btn-sm">
                        <i class='bx bx-library me-1'></i> Pustaka &amp; Inovasi KRENOVA
                    </a>
                    <button type="button"
                            class="btn btn-sneat-gmail btn-sm"
                            onclick="document.querySelector('[data-bs-target=\'#tab-gmail\']').click()">
                        <i class='bx bxl-gmail me-1'></i> Login Peserta Umum (@gmail.com)
                    </button>
                </div>
            </div>

            {{-- Form Gmail Umum --}}
            <div class="tab-pane fade {{ $activeTab === 'gmail' ? 'show active' : '' }}"
                 id="tab-gmail"
                 role="tabpanel">
                <form method="POST" action="{{ route('login.gmail') }}">
                    @csrf
                    <input type="hidden" name="login_channel" value="gmail">

                    <div class="mb-3">
                        <label for="gmail_email" class="form-label-sneat">Alamat Gmail (@gmail.com)</label>
                        <input type="email"
                               id="gmail_email"
                               name="email"
                               value="{{ old('email') }}"
                               class="form-control"
                               placeholder="namaanda@gmail.com"
                               pattern=".+@gmail\.com$"
                               title="Gunakan alamat email @gmail.com"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="gmail_nama" class="form-label-sneat">Nama Lengkap (Opsional)</label>
                        <input type="text"
                               id="gmail_nama"
                               name="nama"
                               value="{{ old('nama') }}"
                               class="form-control"
                               placeholder="Nama lengkap peserta">
                    </div>

                    <button type="submit" class="btn btn-sneat-primary w-100">
                        Masuk Peserta Umum
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const toggleBtn = document.getElementById('togglePasswordBtn');
    const pwdInput = document.getElementById('password');
    const pwdIcon = document.getElementById('togglePasswordIcon');

    if (toggleBtn && pwdInput && pwdIcon) {
        toggleBtn.addEventListener('click', function () {
            const isHidden = pwdInput.type === 'password';
            pwdInput.type = isHidden ? 'text' : 'password';
            pwdIcon.className = isHidden ? 'bx bx-show' : 'bx bx-hide';
        });
    }
</script>
</body>
</html>