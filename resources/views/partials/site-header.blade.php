@php
    $onBatikPage = $onBatikPage ?? false;
    $onDesignPage = $onDesignPage ?? false;
    $offHomePage = $onBatikPage || $onDesignPage;
    $homePrefix = $offHomePage ? \App\Support\SiteLanguage::route('public.home') : '';
    $hasVisitorFeedback = (bool) array_filter(\App\Support\VisitorFeedback::entries($content), fn ($entry) => $entry['is_visible']);
    $aboutLinks = [
        'profile' => 'Profil Sanggar',
        'batik-manes' => 'Batik Manes',
        'workshop' => 'Informasi Workshop',
        ...($hasVisitorFeedback ? ['visitor-feedback' => 'Ulasan Pengunjung'] : []),
        'events' => 'Aktivitas',
        'gallery' => 'Galeri',
    ];
@endphp
    <div class="header-fixed-wrap" id="headerWrap">

    <!-- TOP BAR -->
    <div class="topbar-header">
        <div class="container">
            <div class="topbar-left-info">
                <span>{{ __($content['address'] ?? 'Desa Ekang Anculai, Kecamatan Teluk Sebong, Kabupaten Bintan') }}</span>
                <span class="d-none d-lg-inline-block text-secondary">•</span>
                <span class="d-none d-lg-inline-block">{{ __('Buka 08.00 - 17.00 WIB') }}</span>
            </div>
            <div class="topbar-right-actions">
                <a href="{{ $content['instagram_url'] ?? 'https://www.instagram.com/rumahbatik_bintan' }}" target="_blank" rel="noopener noreferrer" class="topbar-social-link" aria-label="{{ __('Instagram') }}"><i class="fab fa-instagram"></i></a>
                <a href="{{ $content['youtube_url'] ?? 'https://youtube.com/@rumahbatikbintan' }}" target="_blank" rel="noopener noreferrer" class="topbar-social-link" aria-label="{{ __('YouTube') }}"><i class="fab fa-youtube"></i></a>
                <a href="mailto:{{ $content['contact_email'] ?? 'rumahbatikbintan@gmail.com' }}" class="topbar-social-link" aria-label="{{ __('Email') }}"><i class="far fa-envelope"></i></a>
            </div>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- A. NAVIGATION                                -->
    <!-- ============================================ -->
    <nav class="navbar navbar-expand-xl main-navbar" id="mainNavbar" aria-label="{{ __('Navigasi utama') }}">
        <div class="container">
            <a class="navbar-brand" href="{{ $homePrefix }}#home" aria-label="{{ __('Rumah Batik Bintan') }}">
                <img src="/assets/logo_rbb_cropped.png" alt="{{ __('Rumah Batik Bintan') }}" class="navbar-brand-logo">
                <div class="brand-text-block d-none d-xl-flex">
                    <span class="brand-text-title">{{ __('Rumah Batik Bintan') }}</span>
                    <span class="brand-text-sub">{{ __('Eduwisata & Batik Tulis') }}</span>
                </div>
            </a>

            <div class="d-none d-xl-flex align-items-center ms-auto desktop-nav-menu">
                <a href="{{ $homePrefix }}#home" class="nav-link-custom">{{ __('Beranda') }}</a>
                <details class="nav-about-dropdown" data-nav-dropdown>
                    <summary class="nav-link-custom" aria-controls="navAboutLinks">{{ __('Tentang Kami') }} <span class="nav-dropdown-chevron" aria-hidden="true"></span></summary>
                    <div class="nav-about-links" id="navAboutLinks">
                        @foreach($aboutLinks as $anchor => $label)
                        <a href="{{ $homePrefix }}#{{ $anchor }}">{{ __($label) }}</a>
                        @endforeach
                    </div>
                </details>
                <a href="{{ \App\Support\SiteLanguage::route('public.batik-information') }}" class="nav-link-custom{{ $onBatikPage ? ' active' : '' }}" @if($onBatikPage) aria-current="page" @endif>{{ __('Belajar Batik') }}</a>
                <a href="{{ $homePrefix }}#shop" class="nav-link-custom">{{ __('Produk') }}</a>
                <a href="{{ $homePrefix }}#contact" class="nav-link-custom">{{ __('Kontak') }}</a>
                <div class="desktop-nav-actions">
                    <button type="button" class="nav-cta-btn border-0" onclick="bookWorkshop('experience')">{{ __($content['nav_cta_btn'] ?? 'Reservasi Workshop') }}</button>
                    <a href="{{ \App\Support\SiteLanguage::route('public.batik-design') }}" class="nav-link-custom nav-design-link{{ $onDesignPage ? ' active' : '' }}" @if($onDesignPage) aria-current="page" @endif>{{ __('Desain Batik') }}</a>
                </div>
            </div>

            <div class="site-header-language">@include('partials.site-language-switch')</div>
            <button type="button" class="navbar-toggler-custom d-xl-none" id="sidebarToggle" aria-label="{{ __('Menu') }}" aria-controls="mobileSidebar" aria-expanded="false">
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
                <img src="/assets/logo_rbb_cropped.png" alt="{{ __('Rumah Batik Bintan') }}" style="height: 36px;">
                <span class="fw-bold text-white" style="font-size: 13px;">{{ __('Rumah Batik Bintan') }}</span>
            </div>
            <button class="close-btn position-static" id="sidebarClose" aria-label="{{ __('Tutup') }}">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <nav class="mobile-nav" aria-label="{{ __('Navigasi seluler') }}">
            <div class="mobile-nav-group">
                <p class="mobile-nav-heading">{{ __('Jelajahi Batik') }}</p>
                <a href="{{ $homePrefix }}#home" class="sidebar-link">{{ __('Beranda') }}</a>
                <a href="{{ \App\Support\SiteLanguage::route('public.batik-information') }}" class="sidebar-link" @if($onBatikPage) aria-current="page" @endif>{{ __('Belajar Batik') }}</a>
                <a href="{{ \App\Support\SiteLanguage::route('public.batik-design') }}" class="sidebar-link sidebar-design-link" @if($onDesignPage) aria-current="page" @endif>{{ __('Desain Batik') }}</a>
                <a href="{{ $homePrefix }}#shop" class="sidebar-link">{{ __('Produk') }}</a>
            </div>
            <div class="mobile-nav-group">
                <p class="mobile-nav-heading">{{ __('Tentang Kami') }}</p>
                @foreach($aboutLinks as $anchor => $label)
                <a href="{{ $homePrefix }}#{{ $anchor }}" class="sidebar-link">{{ __($label) }}</a>
                @endforeach
            </div>
            <a href="{{ $homePrefix }}#faq" class="sidebar-link sidebar-help-link">{{ __('FAQ') }}</a>
            <a href="{{ $homePrefix }}#contact" class="sidebar-link">{{ __('Kontak') }}</a>
        </nav>
        <div class="mobile-login mt-3">
            <button type="button" class="nav-cta-btn border-0 w-100 justify-content-center" onclick="bookWorkshop('experience')">{{ __($content['nav_cta_btn'] ?? 'Reservasi Workshop') }}</button>
        </div>
        <div class="sidebar-social mt-3 pt-3 border-top border-secondary border-opacity-25">
            <a href="{{ $content['instagram_url'] ?? 'https://instagram.com' }}" target="_blank" rel="noopener noreferrer" aria-label="{{ __('Instagram') }}"><i class="fab fa-instagram"></i></a>
            <a href="https://wa.me/{{ $cleanWa }}" target="_blank" rel="noopener noreferrer" aria-label="{{ __('WhatsApp') }}"><i class="fab fa-whatsapp"></i></a>
            <a href="{{ $content['youtube_url'] ?? 'https://youtube.com' }}" target="_blank" rel="noopener noreferrer" aria-label="{{ __('YouTube') }}"><i class="fab fa-youtube"></i></a>
        </div>
    </div>
