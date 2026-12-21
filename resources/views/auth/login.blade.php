<!doctype html>
<html lang="id" class="layout-wide customizer-hide" data-assets-path="{{ asset('sneat/assets') }}/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    <title>Masuk — SIDIK BKPSDM Kulon Progo</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/fonts/iconify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/css/core.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat/assets/css/demo.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/css/pages/page-auth.css') }}">
    <script src="{{ asset('sneat/assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('sneat/assets/js/config.js') }}"></script>
</head>
<body>
<div class="container-xxl">
    <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner py-6">
            <div class="card px-sm-6 px-0">
                <div class="card-body">
                    {{-- Logo, nama aplikasi, sambutan --}}
                    <div class="text-center mb-5">
                        <img src="{{ asset('images/logo-bkpsdm.jpg') }}" alt="BKPSDM Kabupaten Kulon Progo" style="height:84px;max-width:100%;object-fit:contain;" class="mb-3">
                        <div class="app-brand-text demo text-heading fw-bold" style="font-size:2rem;line-height:1;">SIDIK</div>
                        <h4 class="mt-4 mb-1">Selamat datang di SIDIK</h4>
                        <p class="mb-0 text-body-secondary">Kulon Progo Corporate University<br>BKPSDM Kabupaten Kulon Progo</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger small" role="alert">
                            @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                        </div>
                    @endif
                    @if (session('status'))
                        <div class="alert alert-success small" role="alert">{{ session('status') }}</div>
                    @endif

                    {{-- Akun kepegawaian --}}
                    <p class="small text-body-secondary mb-3">Pegawai (ASN, Admin OPD, Kepala OPD, Superadmin) masuk dengan <strong>NIP / email kepegawaian</strong>.</p>
                    <form method="POST" action="{{ route('login.pegawai') }}">
                        @csrf
                        <div class="mb-4">
                            <label for="identitas" class="form-label">NIP atau Email</label>
                            <input type="text" id="identitas" name="identitas" value="{{ old('identitas') }}" class="form-control"
                                   placeholder="Masukkan NIP atau email kepegawaian" required autofocus>
                        </div>
                        <div class="mb-4 form-password-toggle">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group input-group-merge">
                                <input type="password" id="password" name="password" class="form-control" placeholder="············" required>
                                <span class="input-group-text cursor-pointer" id="togglePasswordBtn" role="button" aria-label="Tampilkan password"><i class="bx bx-hide" id="togglePasswordIcon"></i></span>
                            </div>
                        </div>
                        <div class="mb-4 form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">Ingat saya</label>
                        </div>
                        <button type="submit" class="btn btn-primary d-grid w-100">Masuk</button>
                    </form>

                    {{-- Peserta umum: Google --}}
                    <div class="divider my-4"><div class="divider-text">atau</div></div>

                    <a href="{{ route('auth.google') }}" class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center gap-2">
                        <svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true">
                            <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                            <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                            <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                            <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                        </svg>
                        Masuk dengan Google
                    </a>
                    <p class="small text-center text-body-secondary mt-2 mb-0">Untuk peserta umum dengan akun Gmail (@gmail.com).</p>

                    {{-- Hanya lingkungan lokal --}}
                    @if ($modeDev && $umumDemo->isNotEmpty())
                        <div class="alert alert-warning small mt-4 mb-0">
                            <div class="fw-semibold mb-2">Mode pengembangan — masuk sebagai peserta umum demo</div>
                            @foreach ($umumDemo as $u)
                                <form method="POST" action="{{ route('login.dev') }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="email" value="{{ $u->email }}">
                                    <button class="btn btn-sm btn-outline-warning mb-1">{{ $u->name }}</button>
                                </form>
                            @endforeach
                        </div>
                    @endif

                    <p class="text-center small text-body-secondary mt-5 mb-0">© {{ date('Y') }} BKPSDM Kabupaten Kulon Progo</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('sneat/assets/vendor/libs/jquery/jquery.js') }}"></script>
<script src="{{ asset('sneat/assets/vendor/libs/popper/popper.js') }}"></script>
<script src="{{ asset('sneat/assets/vendor/js/bootstrap.js') }}"></script>
<script>
    document.getElementById('togglePasswordBtn')?.addEventListener('click', function () {
        const input = document.getElementById('password');
        const icon = document.getElementById('togglePasswordIcon');
        const tersembunyi = input.type === 'password';
        input.type = tersembunyi ? 'text' : 'password';
        icon.className = tersembunyi ? 'bx bx-show' : 'bx bx-hide';
    });
</script>
</body>
</html>
