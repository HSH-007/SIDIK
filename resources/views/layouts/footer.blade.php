@php
    $visitorCount = $visitorCount ?? 000000;
    $visitorDigits = str_split((string) $visitorCount);
@endphp

<style>
    .sidik-footer {
        background: linear-gradient(135deg, #6366f1 0%, #7367f0 50%, #5b5be6 100%);
        color: #ffffff;
        padding: 3rem 0 2rem;
        margin-top: auto;
    }

    .sidik-footer .footer-brand-logo {
        height: 46px;
        width: auto;
        object-fit: contain;
        background: #ffffff;
        padding: 4px 8px;
        border-radius: 6px;
    }

    .sidik-footer .footer-contact-list {
        font-size: 0.92rem;
        line-height: 1.75;
        color: rgba(255, 255, 255, 0.95);
    }

    .sidik-footer .footer-heading {
        font-weight: 700;
        font-size: 1rem;
        margin-bottom: 0.85rem;
        color: #ffffff;
    }

    .sidik-footer .social-links {
        display: flex;
        align-items: center;
        gap: 0.85rem;
    }

    .sidik-footer .social-links a {
        color: #ffffff;
        font-size: 1.45rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.15s ease, opacity 0.15s ease;
    }

    .sidik-footer .social-links a:hover {
        transform: translateY(-2px);
        opacity: 0.85;
    }

    .sidik-footer .visitor-counter {
        display: inline-flex;
        gap: 4px;
    }

    .sidik-footer .visitor-digit {
        background-color: #111318;
        color: #ffffff;
        font-weight: 700;
        font-size: 0.95rem;
        line-height: 1;
        padding: 0.5rem 0.55rem;
        border-radius: 4px;
        min-width: 28px;
        text-align: center;
        box-shadow: inset 0 -2px 0 rgba(255, 255, 255, 0.08);
    }

    .sidik-footer .footer-copyright {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.85rem;
        margin-top: 2rem;
    }
</style>

<footer class="sidik-footer">
    <div class="container">
        <div class="row g-4 justify-content-between align-items-start">
            <!-- Kolom Kiri: Logo & Kontak -->
            <div class="col-lg-6">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img
                        src="{{ asset('images/logo-bkpsdm.jpg') }}"
                        alt="Logo BKPSDM Kabupaten Kulon Progo"
                        class="footer-brand-logo"
                    />
                    <div class="fw-bold lh-sm" style="font-size: 0.95rem; letter-spacing: 0.3px;">
                        BKPSDM<br>
                        KABUPATEN KULON PROGO
                    </div>
                </div>

                <div class="footer-contact-list">
                    <div>Jl. Perwakilan No.1 Wates, Kec. Wates, Kabupaten Kulon Progo,</div>
                    <div>Daerah Istimewa Yogyakarta 55611</div>
                    <div class="mt-2">Telp. 0274773017 – Fax. 0274773017</div>
                    <div>Email: bkpp@kulonprogokab.go.id</div>
                    <div>Call Center : 401</div>
                </div>
            </div>

            <!-- Kolom Kanan: Media Sosial & Pengunjung -->
            <div class="col-lg-5">
                <div class="row g-4">
                    <div class="col-sm-6">
                        <div class="footer-heading">Media Sosial</div>
                        <div class="social-links">
                            <a href="https://www.youtube.com/@bkpsdm.kulonprogo" target="_blank" rel="noopener noreferrer" aria-label="YouTube BKPSDM Kulon Progo" title="YouTube">
                                <i class="bx bxl-youtube"></i>
                            </a>
                            <a href="https://www.instagram.com/bkpsdm.kulonprogo" target="_blank" rel="noopener noreferrer" aria-label="Instagram BKPSDM Kulon Progo" title="Instagram">
                                <i class="bx bxl-instagram"></i>
                            </a>
                            <a href="https://www.facebook.com/bkpsdm.kulonprogo" target="_blank" rel="noopener noreferrer" aria-label="Facebook BKPSDM Kulon Progo" title="Facebook">
                                <i class="bx bxl-facebook-circle"></i>
                            </a>
                            <a href="https://x.com/bkpsdm_kp" target="_blank" rel="noopener noreferrer" aria-label="X BKPSDM Kulon Progo" title="X (Twitter)">
                                <i class="bx bxl-twitter"></i>
                            </a>
                            <a href="https://www.tiktok.com/@bkpsdm.kp" target="_blank" rel="noopener noreferrer" aria-label="TikTok BKPSDM Kulon Progo" title="TikTok">
                                <i class="bx bxl-tiktok"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="footer-heading">Pengunjung</div>
                        <div class="visitor-counter" aria-label="Jumlah pengunjung {{ $visitorCount }}">
                            @foreach($visitorDigits as $digit)
                                <span class="visitor-digit">{{ $digit }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-copyright">
            © Copyright BKPSDM. All Rights Reserved.
        </div>
    </div>
</footer>