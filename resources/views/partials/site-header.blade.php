@php
    $onBatikPage = $onBatikPage ?? false;
    $onDesignPage = $onDesignPage ?? false;
    $offHomePage = $onBatikPage || $onDesignPage;
    $homePrefix = $offHomePage ? rtrim(url('/'), '/').'/' : '';
    $aboutLinks = [
        'profile' => 'Profil Sanggar',
        'batik-manes' => 'Batik Manes',
        'workshop' => 'Informasi Workshop',
        'events' => 'Aktivitas',
        'gallery' => 'Galeri',
    ];
@endphp
    <div class="header-fixed-wrap" id="headerWrap">

    <!-- TOP BAR -->
    <div class="topbar-header">
        <div class="container">
            <div class="topbar-left-info">
                <span>{{ $content['address'] ?? 'Desa Ekang Anculai, Kecamatan Teluk Sebong, Kabupaten Bintan' }}</span>
                <span class="d-none d-lg-inline-block text-secondary">•</span>
                <span class="d-none d-lg-inline-block">Buka 08.00 - 17.00 WIB</span>
            </div>
            <div class="topbar-right-actions">
                <a href="{{ $content['instagram_url'] ?? 'https://www.instagram.com/rumahbatik_bintan' }}" target="_blank" rel="noopener noreferrer" class="topbar-social-link" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="{{ $content['youtube_url'] ?? 'https://youtube.com/@rumahbatikbintan' }}" target="_blank" rel="noopener noreferrer" class="topbar-social-link" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                <a href="mailto:{{ $content['contact_email'] ?? 'rumahbatikbintan@gmail.com' }}" class="topbar-social-link" aria-label="Email"><i class="far fa-envelope"></i></a>
            </div>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- A. NAVIGATION                                -->
    <!-- ============================================ -->
    <nav class="navbar navbar-expand-xl main-navbar" id="mainNavbar" aria-label="Navigasi utama">
        <div class="container">
            <a class="navbar-brand" href="{{ $homePrefix }}#home" aria-label="Rumah Batik Bintan">
                <img src="/assets/logo_rbb_cropped.png" alt="Rumah Batik Bintan" class="navbar-brand-logo">
                <div class="brand-text-block d-none d-xl-flex">
                    <span class="brand-text-title">Rumah Batik Bintan</span>
                    <span class="brand-text-sub">Eduwisata & Batik Tulis</span>
                </div>
            </a>

            <div class="d-none d-xl-flex align-items-center ms-auto desktop-nav-menu">
                <a href="{{ $homePrefix }}#home" class="nav-link-custom">Beranda</a>
                <details class="nav-about-dropdown" data-nav-dropdown>
                    <summary class="nav-link-custom" aria-controls="navAboutLinks">Tentang Kami <span class="nav-dropdown-chevron" aria-hidden="true"></span></summary>
                    <div class="nav-about-links" id="navAboutLinks">
                        @foreach($aboutLinks as $anchor => $label)
                        <a href="{{ $homePrefix }}#{{ $anchor }}">{{ $label }}</a>
                        @endforeach
                    </div>
                </details>
                <a href="{{ route('public.batik-information') }}" class="nav-link-custom{{ $onBatikPage ? ' active' : '' }}" @if($onBatikPage) aria-current="page" @endif>Belajar Batik</a>
                <a href="{{ $homePrefix }}#shop" class="nav-link-custom">Produk</a>
                <a href="{{ $homePrefix }}#contact" class="nav-link-custom">Kontak</a>
                <div class="desktop-nav-actions">
                    <button type="button" class="nav-cta-btn border-0" onclick="bookWorkshop('experience')">{{ $content['nav_cta_btn'] ?? 'Reservasi Workshop' }}</button>
                    <a href="{{ route('public.batik-design') }}" class="nav-link-custom nav-design-link{{ $onDesignPage ? ' active' : '' }}" @if($onDesignPage) aria-current="page" @endif>Desain Batik</a>
                </div>
            </div>

            <button type="button" class="navbar-toggler-custom d-xl-none" id="sidebarToggle" aria-label="Menu" aria-controls="mobileSidebar" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>
    </div><!-- /.header-fixed-wrap -->

    <!-- Mobile Sidebar -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <div class="mobile-sidebar" id="mobileSidebar" aria-hidden="true">
        <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom border-secondary border-opacity-25">
            <div class="d-flex align-items-center gap-2">
                <img src="/assets/logo_rbb_cropped.png" alt="Rumah Batik Bintan" style="height: 36px;">
                <span class="fw-bold text-white" style="font-size: 13px;">Rumah Batik Bintan</span>
            </div>
            <button class="close-btn position-static" id="sidebarClose" aria-label="Tutup">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <nav class="mobile-nav" aria-label="Navigasi seluler">
            <div class="mobile-nav-group">
                <p class="mobile-nav-heading">Jelajahi Batik</p>
                <a href="{{ $homePrefix }}#home" class="sidebar-link">Beranda</a>
                <a href="{{ route('public.batik-information') }}" class="sidebar-link" @if($onBatikPage) aria-current="page" @endif>Belajar Batik</a>
                <a href="{{ route('public.batik-design') }}" class="sidebar-link sidebar-design-link" @if($onDesignPage) aria-current="page" @endif>Desain Batik</a>
                <a href="{{ $homePrefix }}#shop" class="sidebar-link">Produk</a>
            </div>
            <div class="mobile-nav-group">
                <p class="mobile-nav-heading">Tentang Kami</p>
                @foreach($aboutLinks as $anchor => $label)
                <a href="{{ $homePrefix }}#{{ $anchor }}" class="sidebar-link">{{ $label }}</a>
                @endforeach
            </div>
            <a href="{{ $homePrefix }}#faq" class="sidebar-link sidebar-help-link">FAQ</a>
            <a href="{{ $homePrefix }}#contact" class="sidebar-link">Kontak</a>
        </nav>
        <div class="mobile-login mt-3">
            <button type="button" class="nav-cta-btn border-0 w-100 justify-content-center" onclick="bookWorkshop('experience')">{{ $content['nav_cta_btn'] ?? 'Reservasi Workshop' }}</button>
        </div>
        <div class="sidebar-social mt-3 pt-3 border-top border-secondary border-opacity-25">
            <a href="{{ $content['instagram_url'] ?? 'https://instagram.com' }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="https://wa.me/{{ $cleanWa }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
            <a href="{{ $content['youtube_url'] ?? 'https://youtube.com' }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
        </div>
    </div>
