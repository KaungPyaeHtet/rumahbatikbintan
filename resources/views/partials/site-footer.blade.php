@php
    $onBatikPage = $onBatikPage ?? false;
    $onDesignPage = $onDesignPage ?? false;
    $offHomePage = $onBatikPage || $onDesignPage;
    $homePrefix = $offHomePage ? rtrim(url('/'), '/').'/' : '';
@endphp
    <footer class="main-footer">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-center justify-content-between">
                <!-- Kolom Kiri: Identitas, Navigasi & Sosial Media -->
                <div class="{{ $offHomePage ? 'col-12' : 'col-lg-7' }} text-center text-lg-start">
                    <div class="d-flex flex-column flex-lg-row align-items-center align-items-lg-center gap-3 mb-3">
                        <img src="/assets/logo_rbb_cropped.png" alt="Rumah Batik Bintan" class="footer-logo-img mb-0">
                        <div>
                            <h3 class="footer-logo-title mb-1">Rumah Batik Bintan</h3>
                            <p class="text-white-50 mb-0" style="font-size: 13px; letter-spacing: 0.8px;">Batik &bull; Budaya &bull; Eduwisata &bull; Komunitas</p>
                        </div>
                    </div>

                    <p class="text-white-50 small mb-4 mx-auto mx-lg-0" style="max-width: 480px; line-height: 1.7;">
                        Pusat edukasi, pelestarian seni batik tulis kontemporer, dan pengembangan ekonomi kreatif masyarakat khas Kabupaten Bintan.
                    </p>

                    <div class="footer-social-icons justify-content-center justify-content-lg-start">
                        <a href="{{ $content['instagram_url'] ?? 'https://www.instagram.com/rumahbatik_bintan?utm_source=ig_web_button_share_sheet&igsi=ZDNlZDc0MzIxNw==' }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="{{ $content['facebook_url'] ?? 'https://facebook.com' }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="{{ $content['tiktok_url'] ?? 'https://tiktok.com/@rumahbatikbintan' }}" target="_blank" rel="noopener noreferrer" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                        <a href="{{ $content['youtube_url'] ?? 'https://youtube.com/@rumahbatikbintan?si=iLgcUodFtjie7UJV' }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                        <a href="https://wa.me/{{ $cleanWa }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                        <a href="mailto:{{ $content['contact_email'] ?? 'rumahbatikbintan@gmail.com' }}" aria-label="Email"><i class="far fa-envelope"></i></a>
                    </div>

                    <div class="footer-nav-links justify-content-center justify-content-lg-start">
                        <a href="{{ $homePrefix }}#home">Beranda</a>
                        <a href="{{ $homePrefix }}#profile">Tentang Kami</a>
                        <a href="{{ route('public.batik-information') }}">Belajar Batik</a>
                        <a href="{{ route('public.batik-design') }}">Desain Batik</a>
                        <a href="{{ $homePrefix }}#shop">Produk</a>
                        <a href="{{ $homePrefix }}#workshop">Workshop</a>
                        <a href="{{ $homePrefix }}#events">Aktivitas</a>
                        <a href="{{ $homePrefix }}#gallery">Galeri</a>
                        <a href="{{ $homePrefix }}#faq">FAQ</a>
                        <a href="{{ $homePrefix }}#contact">Kontak</a>
                    </div>
                </div>

                @if(!$offHomePage)
                <!-- Kolom Kanan: Statistik Kunjungan -->
                <div class="col-lg-5 d-flex justify-content-center justify-content-lg-end visitor-stat-wrap">
                    <div class="visitor-stat-card">
                        <h5 class="visitor-stat-title">STATISTIK KUNJUNGAN</h5>
                        <div class="visitor-stat-accent-line"></div>
                        <div class="visitor-stat-list">
                            <div class="visitor-stat-row">
                                <span class="visitor-stat-label">Hari ini</span>
                                <span class="visitor-stat-value">{{ number_format($visitorStats['today'] ?? 0, 0, ',', '.') }}</span>
                            </div>
                            <div class="visitor-stat-row">
                                <span class="visitor-stat-label">Kemarin</span>
                                <span class="visitor-stat-value">{{ number_format($visitorStats['yesterday'] ?? 0, 0, ',', '.') }}</span>
                            </div>
                            <div class="visitor-stat-row">
                                <span class="visitor-stat-label">Bulan ini</span>
                                <span class="visitor-stat-value">{{ number_format($visitorStats['month'] ?? 0, 0, ',', '.') }}</span>
                            </div>
                            <div class="visitor-stat-row">
                                <span class="visitor-stat-label">Tahun ini</span>
                                <span class="visitor-stat-value">{{ number_format($visitorStats['year'] ?? 0, 0, ',', '.') }}</span>
                            </div>
                            <div class="visitor-stat-row visitor-stat-row-total">
                                <span class="visitor-stat-label">Total pengunjung</span>
                                <span class="visitor-stat-value">{{ number_format($visitorStats['total'] ?? 0, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <div class="pt-4 mt-5 border-top border-white border-opacity-10 text-center">
                <p class="mb-0 text-white-50 small">
                    &copy; {{ date('Y') }} Rumah Batik Bintan. Seluruh hak cipta dilindungi.
                </p>
            </div>
        </div>
    </footer>
