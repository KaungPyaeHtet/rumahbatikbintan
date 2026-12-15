<!DOCTYPE html>
<html lang="id" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google" content="notranslate">
    <title>Rumah Batik Bintan — Eduwisata Batik Experience & Batik Manes Bintan</title>
    <meta name="description" content="Rumah Batik Bintan dirintis sejak 2019 dan aktif berproduksi 2025 oleh Bapak Trimajniko (Miko). Menyediakan Batik Experience, workshop rombongan, sesi privat, dan produk Batik Manes Bintan.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="keywords" content="Rumah Batik Bintan, Batik Experience Bintan, Kelas Membatik 2 Jam Bintan, Bapak Trimajniko Miko, Batik Manes Bintan, Eduwisata Batik Bintan, Wisata Ekang Anculai">

    <!-- Google Fonts: Luxury Batik Serif (Lutfino Aesthetic) & Modern Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700;900&family=Cinzel:wght@600;700;800;900&family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&family=Playfair+Display:ital,wght@0,600;0,700;0,800;0,900;1,500;1,600;1,700;1,800&family=Marcellus&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <link rel="stylesheet" href="{{ asset('css/workshop-learning.css') }}">
    <script src="{{ asset('js/workshop-booking.js') }}" defer></script>
    <script src="{{ asset('js/site-navigation.js') }}" defer></script>
    <script>
        // Progressive enhancement flag
        document.documentElement.classList.add('js');
    </script>
</head>
<body>
@php
    $rawWa = $content['whatsapp_number'] ?? '6285179915856';
    $cleanWa = preg_replace('/[^0-9]/', '', $rawWa);
    if (str_starts_with($cleanWa, '0')) {
        $cleanWa = '62' . substr($cleanWa, 1);
    }
    if (empty($cleanWa)) {
        $cleanWa = '6285179915856';
    }
@endphp

    <!-- ============================================ -->
    <!-- HEADER FIXED WRAPPER                         -->
    <!-- ============================================ -->
    @include('partials.site-header')

    <!-- ============================================ -->
    <!-- B. HERO SECTION                             -->
    <!-- ============================================ -->
    <section id="home" class="hero-section">
        <div class="hero-bg" id="heroBgSlideshow">
            <div class="hero-slide active" style="background-image: url('{{ asset(ltrim($content['hero_slide_1'] ?? ($content['media_hero_bg'] ?? '/assets/hero_banner.png'), '/')) }}');"></div>
            <div class="hero-slide" style="background-image: url('{{ asset(ltrim($content['hero_slide_2'] ?? '/assets/activity_1.png', '/')) }}');"></div>
            <div class="hero-slide" style="background-image: url('{{ asset(ltrim($content['hero_slide_3'] ?? '/assets/activity_2.png', '/')) }}');"></div>
            <div class="hero-slide" style="background-image: url('{{ asset(ltrim($content['hero_slide_4'] ?? '/assets/activity_3.png', '/')) }}');"></div>
            <div class="hero-slide" style="background-image: url('{{ asset(ltrim($content['hero_slide_5'] ?? '/assets/workshop_event.png', '/')) }}');"></div>
        </div>
        <div class="hero-overlay"></div>

        <div class="container">
            <div class="hero-content-left">
                <div class="hero-location-tag mb-3">
                    <span class="dot-gold"></span> {{ $content['hero_location_tag'] ?? 'DESA EKANG ANCULAI • KABUPATEN BINTAN • KEPULAUAN RIAU' }}
                </div>
                <h1 class="hero-main-title">{{ $content['hero_title'] ?? 'Jelajahi Bintan Melalui Seni Batik' }}</h1>
                
                <p class="hero-lead-text">
                    {{ $content['hero_lead_text'] ?? 'Rasakan keindahan seni, budaya, dan kreativitas khas Bintan melalui mahakarya batik.' }} <span class="hero-tagline-accent">{{ $content['hero_tagline'] ?? 'Temukan batik khas Bintan, kenali cerita di balik setiap motif, dan ciptakan karya Anda sendiri bersama perajin lokal.' }}</span>
                </p>

                <div class="d-flex flex-wrap gap-3 align-items-center mt-4">
                    <button type="button" class="btn-hero-primary border-0" onclick="bookWorkshop('experience')">
                        {{ $content['hero_cta_primary'] ?? 'Reservasi Workshop Membatik' }}
                    </button>
                    <a href="{{ route('public.batik-information') }}" class="btn-hero-secondary">
                        {{ $content['hero_cta_secondary'] ?? 'Pelajari Batik Manes' }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- C. TENTANG KAMI                              -->
    <!-- ============================================ -->
    <section class="about" id="profile" style="background: linear-gradient(rgba(247,243,238,0.93), rgba(247,243,238,0.90)), url('{{ asset($content['media_about_bg'] ?? '/assets/activity_1.png') }}'); background-size: cover; background-position: center;">
        <div class="container">
            <div class="about-section-header">
                <h2 class="about-main-title">{{ $content['profile_title'] ?? 'LEBIH DARI SEKADAR BATIK: KISAH & BUDAYA BINTAN' }}</h2>
                <div class="about-title-underline"></div>
            </div>

            <div class="row align-items-center">
                <!-- Left: Single Clean Photo Showcase -->
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="about-photo-wrapper">
                        <img src="{{ $content['about_slide_1'] ?? ($content['media_about_img'] ?? '/assets/about_rbb.png') }}" alt="Foto Utama Rumah Batik Bintan" loading="lazy">
                    </div>
                </div>

                <!-- Right: Clean Editorial Narrative -->
                <div class="col-lg-6">
                    <div class="about-text-clean">
                        <p>
                            {!! $content['profile_desc'] ?? '<strong>Rumah Batik Bintan</strong> adalah pusat kreativitas, pelestarian budaya, dan edukasi wisata yang mengembangkan batik khas Bintan melalui kearifan lokal dan pemberdayaan masyarakat.' !!}
                        </p>
                        
                        <p>
                            {!! $content['profile_desc_2'] ?? 'Berada di Desa Ekang Anculai, Rumah Batik Bintan menghadirkan pengalaman untuk mengenal, belajar, dan mencintai batik sebagai bagian dari identitas Bintan.<br><br><strong>Budaya &bull; Kreativitas &bull; Pemberdayaan Masyarakat</strong>' !!}
                        </p>

                        <div class="mt-4">
                            <a href="{{ route('public.batik-information') }}" class="d-inline-block text-decoration-none fw-bold" style="color: var(--primary); font-size: 12.5px; letter-spacing: 1.5px; text-transform: uppercase; border-bottom: 1.5px solid var(--accent); padding-bottom: 3px;">
                                PELAJARI LEBIH LANJUT
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- C1. MAHAKARYA BATIK MANES (5 MOTIF KHAS)     -->
    <!-- ============================================ -->
    <section class="batik-manes-section" id="batik-manes">
        <div class="container">
            <div class="about-section-header">
                <p class="text-muted text-uppercase mb-2" style="letter-spacing: 2.5px; font-size: 12px; font-weight: 600; color: var(--accent) !important;">WARISAN BUDAYA &bull; IDENTITAS BINTAN</p>
                <h2 class="about-main-title">{{ $content['batik_manes_title'] ?? 'BATIK MANES BINTAN' }}</h2>
                <div class="about-title-underline"></div>
                <p class="section-subtitle-lead mt-3 mx-auto">
                    {{ $content['batik_manes_subtitle'] ?? 'Batik Manes Bintan lahir dari inspirasi alam dan kehidupan masyarakat Bintan. Motif daun ubi menjadi salah satu identitas visual yang dikembangkan menjadi karya batik dengan karakter khas Bintan. Setiap motif membawa cerita tentang alam, budaya, dan kehidupan masyarakat lokal.' }}
                </p>
                <p class="text-secondary mt-3 mb-0" style="font-style: italic; font-size: 15px;">
                    Kisah Keindahan Bintan yang Terajut dalam Mahakarya Batik.
                </p>
            </div>

            <div class="text-center mb-4">
                <a href="{{ route('public.batik-information') }}" class="btn btn-outline-dark rounded-pill px-4 py-3 fw-semibold">Kenali Motif &amp; Proses Membatik <span aria-hidden="true">&rarr;</span></a>
            </div>

            @include('partials.batik-manes-designs', ['designs' => $motifs, 'zoomable' => false, 'nestedHeadings' => false])
        </div>
    </section>

    <!-- ============================================ -->
    <!-- C2. OUR BATIK (Crafted by Hand)              -->
    <!-- ============================================ -->
    <section class="section-padding bg-light" id="our-batik" style="padding: 70px 0;">
        <div class="container">
            <div class="about-section-header text-center mb-5">
                <p class="text-muted text-uppercase mb-2" style="letter-spacing: 2px; font-size: 12px; font-weight: 600;">Karya Tangan &amp; Dedikasi Perajin Lokal</p>
                <h2 class="about-main-title">RAGAM BATIK KAMI</h2>
                <div class="about-title-underline mx-auto"></div>
                <p class="section-subtitle-lead mt-3 mx-auto" style="max-width: 650px;">
                    Kami mengembangkan batik melalui teknik tradisional dengan sentuhan kreativitas lokal.
                </p>
            </div>

            <div class="row g-4 justify-content-center text-start">
                <div class="col-md-4">
                    <div class="p-4 h-100 bg-white border rounded-3 shadow-none">
                        <h4 class="fw-bold mb-2" style="font-size: 19px; color: var(--primary); font-family: var(--font-heading);">Batik Tulis</h4>
                        <p class="text-secondary small mb-0" style="line-height: 1.7;">Dibuat dengan ketelitian tangan menggunakan canting.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 h-100 bg-white border rounded-3 shadow-none">
                        <h4 class="fw-bold mb-2" style="font-size: 19px; color: var(--primary); font-family: var(--font-heading);">Batik Cap</h4>
                        <p class="text-secondary small mb-0" style="line-height: 1.7;">Menggunakan teknik cap untuk menghasilkan pola yang konsisten.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 h-100 bg-white border rounded-3 shadow-none">
                        <h4 class="fw-bold mb-2" style="font-size: 19px; color: var(--primary); font-family: var(--font-heading);">Batik Kombinasi</h4>
                        <p class="text-secondary small mb-0" style="line-height: 1.7;">Memadukan teknik tulis dan cap untuk menghasilkan karakter visual yang lebih beragam.</p>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <a href="#shop" class="d-inline-block text-decoration-none fw-semibold" style="color: var(--primary); font-size: 13px; letter-spacing: 1.5px; text-transform: uppercase; border-bottom: 1.5px solid var(--primary); padding-bottom: 4px;">
                    LIHAT KOLEKSI PRODUK
                </a>
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- D. PRODUK TERLARIS                           -->
    <!-- ============================================ -->
    <section id="shop" class="products-section section-padding">
        <div class="container">
            <div class="about-section-header mb-4 text-center">
                <p class="text-white-50 text-uppercase mb-2" style="letter-spacing: 2px; font-size: 12px; font-weight: 500;">Cinderamata &amp; Busana Khas Bintan</p>
                <h2 class="about-main-title text-white">{{ $content['products_section_title'] ?? 'PRODUK BATIK BINTAN' }}</h2>
                <div class="about-title-underline mx-auto"></div>
                <p class="section-subtitle-lead text-white-50 mt-3 mx-auto" style="max-width: 700px;">
                    {{ $content['products_section_subtitle'] ?? 'Temukan koleksi batik dan produk kreatif khas Bintan yang dibuat dengan tangan dan membawa cerita lokal.' }}
                </p>
                <p class="text-white-50 mt-2 mb-0" style="font-size: 13px; letter-spacing: 1.5px; text-transform: uppercase;">
                    Kain Batik &bull; Busana &bull; Cinderamata &bull; Pesanan Motif Khusus
                </p>
            </div>

            <div class="position-relative">
                <button class="swiper-nav-btn btn-prev" id="productPrev" aria-label="Previous">&#8249;</button>
                <button class="swiper-nav-btn btn-next" id="productNext" aria-label="Next">&#8250;</button>

            <div class="swiper productSwiper reveal">
                <div class="swiper-wrapper">
                    @forelse($products as $product)
                    <div class="swiper-slide">
                        <div class="product-card">
                            <div class="product-image-wrap">
                                <img src="{{ asset($product->image_url ?? '/assets/product_kimono_orange.png') }}" alt="{{ $product->name }}" loading="lazy">
                            </div>
                            <div class="product-info-box">
                                <h5 title="{{ $product->name }}">{{ $product->name }}</h5>
                                <div class="product-rating-price">
                                    <div class="product-price-tag">{{ $product->price }}</div>
                                </div>
                                <button type="button" class="btn btn-sm rounded-pill btn-order-product w-100 fw-bold py-2" onclick="orderProduct('{{ addslashes($product->name) }}', '{{ addslashes($product->price) }}')" style="background: var(--accent); color: #fff; border: none; font-size: 13px;">Pesan Sekarang</button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="swiper-slide">
                        <div class="product-card p-4 text-center text-white">
                            <p class="mb-0">Koleksi produk sedang diperbarui.</p>
                        </div>
                    </div>
                    @endforelse
                </div>
                <div class="swiper-pagination mt-4"></div>
            </div>
            </div>

            <!-- ============================================ -->
            <!-- PESANAN MOTIF CUSTOM (SEDERHANA & BERSIH)   -->
            <!-- ============================================ -->
            <div class="custom-order-simple">
                <h3>{{ $content['custom_order_title'] ?? 'Menerima Pesanan Khusus Motif Custom' }}</h3>
                <p>
                    {{ $content['custom_order_desc'] ?? 'Kami melayani pesanan kain batik, baju batik, seragam, tas, topi, dan aneka produk kreatif lainnya dengan motif custom sesuai kebutuhan Anda.' }}
                    @if(!empty($content['custom_order_price']))
                        <strong>Harga: {{ $content['custom_order_price'] }}.</strong>
                    @endif
                </p>
                <a href="https://wa.me/{{ $cleanWa }}?text=Halo%20Rumah%20Batik%20Bintan,%20saya%20tertarik%20memesan%20kain/baju/tas/topi%20dengan%20motif%20custom.%20Mohon%20informasi%20ketentuan%20dan%20konsultasi%20harganya." target="_blank" rel="noopener noreferrer" class="btn-custom-order-wa">
                    <i class="fab fa-whatsapp me-2"></i> Konsultasi Pesanan Custom via WhatsApp
                </a>
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- E. WORKSHOP & VISI MISI                      -->
    <!-- ============================================ -->
    <section id="workshop" class="section-padding workshop-section" style="background: linear-gradient(rgba(247,243,238,0.92), rgba(247,243,238,0.88)), url('{{ asset($content['media_workshop_bg'] ?? '/assets/activity_3.png') }}'); background-size: cover; background-position: center;">
        <div class="container">
            @include('partials.workshop-packages')
            <div class="row g-5 mt-4">
                <div class="col-lg-6 reveal">
                    <div class="workshop-card-bg-2" style="background: linear-gradient(135deg, rgba(20, 24, 30, 0.84) 0%, rgba(12, 14, 18, 0.90) 100%), url('{{ asset($content['media_workshop_bg_2'] ?? '/assets/workshop_event.png') }}'); background-size: cover; background-position: center;">
                        <p class="text-uppercase fw-semibold mb-2" style="font-size: 11px; letter-spacing: 2px; color: var(--accent-warm);">KOLABORASI &amp; KEMITRAAN</p>
                        <h3 class="fw-bold mb-2" style="letter-spacing: 1px; text-transform: uppercase; font-size: 22px; text-shadow: 0 2px 8px rgba(0,0,0,0.5);">{{ $content['partnership_card_title'] ?? 'KOLABORASI & KEMITRAAN STRATEGIS' }}</h3>
                        <p class="text-warning small mb-2 fw-semibold" style="letter-spacing: 0.3px;">Hotel &amp; Resor &bull; Agen Wisata &bull; Sekolah &bull; Universitas &bull; Perusahaan &bull; Instansi Pemerintah &bull; Komunitas</p>
                        <p style="color: rgba(255,255,255,0.92); font-size: 14px;" class="mb-4">
                            {{ $content['partnership_card_desc'] ?? 'Kami terbuka untuk berkolaborasi dengan berbagai pihak. Mari bersama-sama mengembangkan wisata budaya, ekonomi kreatif, dan pemberdayaan masyarakat Bintan.' }}
                        </p>
                        <a href="https://wa.me/{{ $cleanWa }}?text=Halo%20Rumah%20Batik%20Bintan,%20kami%20tertarik%20berkolaborasi" target="_blank" rel="noopener noreferrer" class="btn-tanya-kami">KONSULTASI KEMITRAAN</a>
                    </div>
                </div>

                <!-- Right Column: Values & Accordion (Clean, Non-Redundant) -->
                <div class="col-lg-6 reveal">
                    <h3 class="fw-bold mb-4" style="letter-spacing: 0.5px; font-size: 22px; color: var(--primary);">{{ $content['values_section_title'] ?? 'NILAI & PRINSIP KAMI' }}</h3>

                    <!-- Accordion Visi Misi & HAKI Batik Manes -->
                    <div class="accordion" id="accordionVisiMisi">
                        <div class="accordion-item border-0 mb-3 border-bottom pb-2">
                            <h2 class="accordion-header" id="headingVisi">
                                <button class="accordion-button collapsed fw-bold bg-transparent text-dark shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseVisi" aria-expanded="false" aria-controls="collapseVisi" style="font-size: 17px; letter-spacing: 0.5px;">
                                    {{ $content['visi_title'] ?? 'MENGAPA MEMILIH RUMAH BATIK BINTAN?' }}
                                </button>
                            </h2>
                            <div id="collapseVisi" class="accordion-collapse collapse" aria-labelledby="headingVisi" data-bs-parent="#accordionVisiMisi">
                                <div class="accordion-body text-muted" style="font-size: 14px; line-height: 1.8;">
                                    <div class="fw-bold text-dark mb-2">Keunggulan &amp; Nilai Autentik</div>
                                    <ul class="list-unstyled mb-0">
                                        <li class="mb-2"><strong class="text-gold">LOKAL</strong> — Dikembangkan bersama perajin dan masyarakat lokal.</li>
                                        <li class="mb-2"><strong class="text-gold">AUTENTIK</strong> — Mengangkat inspirasi alam, budaya, dan identitas Bintan.</li>
                                        <li class="mb-2"><strong class="text-gold">KREATIF</strong> — Mengembangkan batik tradisional dengan kreativitas masa kini.</li>
                                        <li><strong class="text-gold">BERKELANJUTAN</strong> — Mendorong pemanfaatan bahan lokal dan pewarna alami serta ekonomi kreatif berkelanjutan.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-0 mb-3 border-bottom pb-2">
                            <h2 class="accordion-header" id="headingMisi">
                                <button class="accordion-button collapsed fw-bold bg-transparent text-dark shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMisi" aria-expanded="false" aria-controls="collapseMisi" style="font-size: 17px; letter-spacing: 0.5px;">
                                    {{ $content['misi_title'] ?? 'BUDAYA, KOMUNITAS, & KEBERLANJUTAN' }}
                                </button>
                            </h2>
                            <div id="collapseMisi" class="accordion-collapse collapse" aria-labelledby="headingMisi" data-bs-parent="#accordionVisiMisi">
                                <div class="accordion-body text-muted" style="font-size: 14px; line-height: 1.7;">
                                    <p class="mb-2">Bagi kami, batik bukan hanya tentang kain.</p>
                                    <p class="mb-2">Batik adalah cara untuk menjaga budaya, membuka ruang kreativitas, memberdayakan masyarakat, dan menciptakan nilai ekonomi dari potensi lokal.</p>
                                    <p class="fw-bold text-gold mb-0">Melestarikan Budaya &bull; Memberdayakan Masyarakat &bull; Menciptakan Manfaat Berkelanjutan</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-0 mb-3">
                            <h2 class="accordion-header" id="headingManesIG">
                                <button class="accordion-button collapsed fw-bold bg-transparent text-dark shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseManesIG" aria-expanded="false" aria-controls="collapseManesIG" style="font-size: 17px; letter-spacing: 0.5px;">
                                    {{ $content['haki_title'] ?? 'BATIK DENGAN HAK KEKAYAAN INTELEKTUAL (HAKI)' }}
                                </button>
                            </h2>
                            <div id="collapseManesIG" class="accordion-collapse collapse" aria-labelledby="headingManesIG" data-bs-parent="#accordionVisiMisi">
                                <div class="accordion-body text-muted" style="font-size: 14px; line-height: 1.7;">
                                    {!! $content['haki_desc'] ?? 'Batik Manes Bintan lahir dari inspirasi alam dan kehidupan masyarakat Bintan. Motif <strong>daun ubi</strong> menjadi salah satu identitas visual yang dikembangkan menjadi karya batik dengan karakter khas Bintan. Setiap motif membawa cerita tentang alam, budaya, dan kehidupan masyarakat lokal.' !!}
                                    <div class="mt-2 fw-semibold text-gold" style="font-style: italic;">Kisah Keindahan Bintan yang Terajut dalam Mahakarya Batik.</div>
                                </div>
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Visual Divider between Workshop & EVENT -->
    <div style="width: 100%; height: 1px; background: linear-gradient(to right, transparent, rgba(0,0,0,0.08), rgba(0,0,0,0.12), rgba(0,0,0,0.08), transparent);"></div>

    <!-- ============================================ -->
    <!-- F. EVENT & DOKUMENTASI (100% Presisi Referensi) -->
    <!-- ============================================ -->
    <section id="events" class="events-section reveal">
        <div class="container">
            <div class="text-center mb-5">
                <p class="text-gold text-uppercase fw-semibold small mb-2" style="letter-spacing: 2.5px; font-size: 11.5px;">Belajar &bull; Berkarya &bull; Berkolaborasi</p>
                <h2 class="section-header-title text-center" style="font-size: 32px; font-weight: 600; color: var(--dark); letter-spacing: 0.5px;">{{ $content['events_section_title'] ?? 'AGENDA & KEGIATAN TERBARU' }}</h2>
                <p class="text-muted mx-auto mb-0" style="font-size: 14px; color: #666; max-width: 620px;">{{ $content['events_section_subtitle'] ?? 'Ikuti berbagai kegiatan dan aktivitas di Rumah Batik Bintan. Mulai dari workshop membatik, edukasi budaya, kunjungan sekolah, kegiatan komunitas, hingga kolaborasi bersama berbagai pihak.' }}</p>
            </div>

            <div class="row g-4">
                @if($events->isEmpty())
                <div class="col-12 text-center text-muted py-4">
                    <p class="mb-0">Belum ada agenda event terbaru saat ini.</p>
                </div>
                @else
                <!-- Left Column (Event 1, 3, 5, ...) -->
                <div class="col-lg-6">
                    @foreach($events as $index => $event)
                        @if($index % 2 === 0)
                        <div class="event-card mb-4">
                            <div class="event-img-wrap">
                                <img src="{{ asset($event->image_url ?? '/assets/activity_1.png') }}" alt="{{ $event->title }}" loading="lazy">
                                @if(!empty($event->year))
                                <span class="event-year-badge">{{ $event->year }}</span>
                                @endif
                            </div>
                            <div class="event-content-box">
                                <div class="event-date-col">
                                    <span class="event-month">{{ $event->month ?? 'EVENT' }}</span>
                                    <span class="event-day">{{ $event->day ?? '01' }}</span>
                                </div>
                                <div class="event-info-col">
                                    <h4>{{ $event->title }}</h4>
                                    <p>{{ $event->desc }}</p>
                                </div>
                            </div>
                        </div>
                        @endif
                    @endforeach
                </div>

                <!-- Right Column (Event 2, 4, 6, ...) - Staggered Downward -->
                <div class="col-lg-6 event-col-right-staggered">
                    @foreach($events as $index => $event)
                        @if($index % 2 === 1)
                        <div class="event-card mb-4">
                            <div class="event-img-wrap">
                                <img src="{{ asset($event->image_url ?? '/assets/activity_1.png') }}" alt="{{ $event->title }}" loading="lazy">
                                @if(!empty($event->year))
                                <span class="event-year-badge">{{ $event->year }}</span>
                                @endif
                            </div>
                            <div class="event-content-box">
                                <div class="event-date-col">
                                    <span class="event-month">{{ $event->month ?? 'EVENT' }}</span>
                                    <span class="event-day">{{ $event->day ?? '01' }}</span>
                                </div>
                                <div class="event-info-col">
                                    <h4>{{ $event->title }}</h4>
                                    <p>{{ $event->desc }}</p>
                                </div>
                            </div>
                        </div>
                        @endif
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Visual Divider between Event & Gallery -->
    <div style="width: 100%; height: 1px; background: linear-gradient(to right, transparent, rgba(0,0,0,0.08), rgba(0,0,0,0.12), rgba(0,0,0,0.08), transparent);"></div>

    <!-- ============================================ -->
    <!-- F1. GALERI (CLEAN & PROFESSIONAL)            -->
    <!-- ============================================ -->
    <section id="gallery" class="gallery-section reveal">
        <div class="container">
            <div class="about-section-header mb-5 text-center">
                <p class="text-gold text-uppercase fw-semibold small mb-2" style="letter-spacing: 2.5px; font-size: 11.5px;">DOKUMENTASI VISUAL &bull; PENGALAMAN KUNJUNGAN</p>
                <h2 class="about-main-title">{{ $content['gallery_section_title'] ?? 'GALERI' }}</h2>
                <div class="about-title-underline mx-auto"></div>
                <p class="section-subtitle-lead mt-3 mx-auto" style="max-width: 650px;">
                    {{ $content['gallery_section_subtitle'] ?? 'Lihat bagaimana batik dibuat, bagaimana wisatawan berkarya, dan bagaimana masyarakat bersama-sama mengembangkan Rumah Batik Bintan.' }}
                </p>
            </div>

            <!-- Gallery Uniform Grid -->
            <div class="row g-4" id="galleryGrid">
                @forelse($galleries as $g)
                @php
                    $rawImg = $g->image_url ?? ($g->image ?? '/assets/workshop_event.png');
                    $imgSrc = asset(ltrim($rawImg, '/'));
                    $gDate = $g->updated_at ? $g->updated_at->format('d M Y') : ($g->created_at ? $g->created_at->format('d M Y') : '-');
                    $gTitle = $g->judul ?? ($g->title ?? 'Galeri Rumah Batik Bintan');
                @endphp
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="gallery-clean-card" onclick="openGalleryModal('{{ $imgSrc }}', '{{ addslashes($gTitle) }}')">
                        <img src="{{ $imgSrc }}" alt="{{ $gTitle }}" class="gallery-clean-img" loading="lazy">
                        <div class="gallery-clean-overlay">
                            <span class="gallery-clean-date">
                                {{ $gTitle }}
                            </span>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center text-muted py-5">
                    <p class="mb-0">Belum ada foto galeri yang diunggah.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- G. FEEDBACK & FAQ (SIDE-BY-SIDE HARMONIOUS)  -->
    <!-- ============================================ -->
    <section id="contact" class="section-padding" style="background: linear-gradient(rgba(247,243,238,0.93), rgba(247,243,238,0.90)), url('{{ $content['media_contact_bg'] ?? '/assets/activity_1.png' }}'); background-size: cover; background-position: center;">
        <div class="container">
            <div class="row g-5 align-items-stretch">
                <!-- Left Column: Form Kontak Resmi -->
                <div class="col-lg-6 reveal">
                    <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm h-100 border">
                        <div class="mb-4">
                            <p class="text-gold text-uppercase fw-semibold small mb-1" style="letter-spacing: 2px; font-size: 11px;">Kontak Sanggar</p>
                            <h3 class="fw-bold text-dark mb-1" style="font-size: 24px;">{{ $content['contact_section_title'] ?? 'Kirim Pesan & Konsultasi' }}</h3>
                            <p class="text-secondary small">Sampaikan pertanyaan, reservasi kunjungan, atau konsultasi pemesanan batik Anda langsung kepada pengelola Rumah Batik Bintan.</p>
                        </div>
                        <form id="feedbackForm">
                            <div class="mb-3">
                                <input type="text" id="fullname" class="form-control form-control-lg bg-light" placeholder="Nama Lengkap *" required style="font-size: 14px;">
                            </div>
                            <div class="mb-3">
                                <input type="email" id="email" class="form-control form-control-lg bg-light" placeholder="Alamat Email *" required style="font-size: 14px;">
                            </div>
                            <div class="mb-3">
                                <input type="text" id="subject" class="form-control form-control-lg bg-light" placeholder="Subjek Pesan *" required style="font-size: 14px;">
                            </div>
                            <div class="mb-4">
                                <textarea id="message" class="form-control form-control-lg bg-light" rows="4" placeholder="Tulis pesan atau pertanyaan Anda di sini... *" required style="font-size: 14px;"></textarea>
                            </div>
                            <button type="submit" class="btn-kirim w-100 justify-content-center" id="submitBtn">
                                <span id="btnText">KIRIM PESAN SEKARANG</span>
                                <span id="btnSpinner" class="spinner" style="display:none;"></span>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Right Column: Accordion FAQ (Pertanyaan Umum) -->
                <div class="col-lg-6 reveal" id="faq">
                    <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm h-100 border">
                        <div class="mb-4">
                            <p class="text-gold text-uppercase fw-semibold small mb-1" style="letter-spacing: 2px; font-size: 11px;">Pertanyaan Umum &bull; FAQ</p>
                            <h3 class="fw-bold text-dark mb-1" style="font-size: 24px;">{{ $content['faq_section_title'] ?? 'Pertanyaan yang Sering Diajukan' }}</h3>
                            <p class="text-secondary small mb-0">Jawaban resmi atas pertanyaan seputar program workshop, pemesanan produk, dan kunjungan sanggar.</p>
                        </div>
                        
                        @php
                            $defaultOwnerFaqs = [
                                [
                                    'question' => 'Apa itu program Batik Experience di Rumah Batik Bintan?',
                                    'answer' => 'Batik Experience adalah aktivitas edukasi budaya dan workshop praktik membatik secara langsung bersama perajin lokal Rumah Batik Bintan di Desa Ekang Anculai. Peserta diajak mengenal nilai budaya batik, belajar membuat pola, mencanting dengan lilin malam panas, proses pewarnaan, hingga menghasilkan karya batik buatan tangan sendiri.'
                                ],
                                [
                                    'question' => 'Berapa lama durasi kegiatan workshop membatik?',
                                    'answer' => 'Durasi bergantung pada paket yang dipilih. Lihat durasi dan ukuran kain pada bagian Workshop, lalu konfirmasikan jadwal bersama tim saat reservasi.'
                                ],
                                [
                                    'question' => 'Apakah pemula atau anak-anak bisa mengikuti workshop?',
                                    'answer' => 'Sangat bisa. Seluruh aktivitas dirancang ramah untuk segala usia dan pemula tanpa pengalaman membatik sebelumnya. Setiap peserta akan didampingi secara langsung dan sabar oleh perajin kami.'
                                ],
                                [
                                    'question' => 'Apakah kain batik hasil karya workshop bisa langsung dibawa pulang?',
                                    'answer' => 'Ya. Setelah proses pewarnaan dan pengeringan selesai, kain batik hasil karya Anda dapat langsung dibawa pulang sebagai cinderamata personal dan autentik dari Bintan.'
                                ],
                                [
                                    'question' => 'Apakah menerima kunjungan rombongan dan wisatawan mancanegara?',
                                    'answer' => 'Ya, kami menyambut hangat kunjungan rombongan sekolah, universitas, instansi pemerintah, perusahaan swasta, agen perjalanan wisata, maupun wisatawan mancanegara (international visitors).'
                                ],
                                [
                                    'question' => 'Apakah perlu melakukan reservasi terlebih dahulu sebelum berkunjung?',
                                    'answer' => 'Untuk memastikan ketersediaan bahan, alat canting, dan pendampingan maksimal dari perajin kami, pengunjung disarankan untuk melakukan reservasi terlebih dahulu melalui WhatsApp resmi atau formulir kontak di website ini.'
                                ],
                                [
                                    'question' => 'Apakah Rumah Batik Bintan menerima pesanan khusus (custom) motif atau seragam?',
                                    'answer' => 'Ya, kami melayani pemesanan kain batik, busana, seragam instansi, tas, topi, dan aneka cinderamata dengan motif custom sesuai kebutuhan Anda. Harga bersifat fleksibel dan dapat dinegosiasikan disesuaikan dengan bahan serta kuantitas.'
                                ],
                            ];

                            // Validasi agar tidak menampilkan sisa FAQ lama yang berbahasa Inggris
                            $hasEnglishFaq = false;
                            if (!empty($faqs)) {
                                foreach ($faqs as $f) {
                                    $qText = is_array($f) ? ($f['question'] ?? '') : ($f->question ?? '');
                                    if (stripos($qText, 'What is Batik Experience') !== false || stripos($qText, 'How long does') !== false) {
                                        $hasEnglishFaq = true;
                                        break;
                                    }
                                }
                            }
                            $activeFaqs = (!empty($faqs) && count($faqs) > 0 && !$hasEnglishFaq) ? $faqs : $defaultOwnerFaqs;
                        @endphp

                        <div class="accordion accordion-custom" id="faqAccordion">
                            @foreach($activeFaqs as $index => $faqItem)
                            @php
                                $q = is_array($faqItem) ? $faqItem['question'] : $faqItem->question;
                                $a = is_array($faqItem) ? $faqItem['answer'] : $faqItem->answer;
                                $itemId = is_array($faqItem) ? $index : ($faqItem->id ?? $index);
                            @endphp
                            <div class="accordion-item border rounded-3 mb-3 shadow-sm">
                                <h2 class="accordion-header" id="faqHeading{{ $itemId }}">
                                    <button class="accordion-button {{ $index !== 0 ? 'collapsed' : '' }} fw-bold text-dark py-3" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse{{ $itemId }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="faqCollapse{{ $itemId }}" style="font-size: 14px;">
                                        <span class="pe-2">{{ $q }}</span>
                                    </button>
                                </h2>
                                <div id="faqCollapse{{ $itemId }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" aria-labelledby="faqHeading{{ $itemId }}" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-secondary small pt-1" style="line-height: 1.7;">
                                        {!! nl2br(e($a)) !!}
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div><!-- /.row -->

            <!-- Clean Contact Info Bar (Alamat, WA & Email Resmi) -->
            <div class="mt-5 pt-4 border-top border-secondary border-opacity-10 text-center">
                <div class="row g-4 justify-content-center">
                    <div class="col-md-4">
                        <div class="text-start p-3 border rounded-3 bg-white h-100 shadow-none">
                            <small class="text-muted d-block fw-bold mb-1" style="font-size: 11px; letter-spacing: 1.5px;">WHATSAPP RESMI</small>
                            <a href="https://wa.me/{{ $cleanWa }}" target="_blank" rel="noopener noreferrer" class="fw-bold text-dark text-decoration-none" style="font-size: 14px;">{{ $content['whatsapp_number'] ?? '+62 851-7991-5856' }}</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-start p-3 border rounded-3 bg-white h-100 shadow-none">
                            <small class="text-muted d-block fw-bold mb-1" style="font-size: 11px; letter-spacing: 1.5px;">EMAIL SANGGAR</small>
                            <a href="mailto:{{ $content['contact_email'] ?? 'rumahbatikbintan@gmail.com' }}" class="fw-bold text-dark text-decoration-none" style="font-size: 14px;">{{ $content['contact_email'] ?? 'rumahbatikbintan@gmail.com' }}</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-start p-3 border rounded-3 bg-white h-100 shadow-none">
                            <small class="text-muted d-block fw-bold mb-1" style="font-size: 11px; letter-spacing: 1.5px;">LOKASI SANGGAR</small>
                            <span class="fw-bold text-dark d-block" style="font-size: 13px;">{{ $content['address'] ?? 'Desa Ekang Anculai, Kecamatan Teluk Sebong, Kabupaten Bintan, Kepulauan Riau, Indonesia' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- 14. VISIT US & INTERACTIVE GOOGLE MAPS       -->
    <!-- ============================================ -->
    <section class="section-padding bg-light" id="visit" style="padding: 60px 0 0 0;">
        <div class="container text-center mb-4">
            <p class="text-gold text-uppercase fw-semibold small mb-2" style="letter-spacing: 2.5px; font-size: 11.5px;">Lokasi &amp; Panduan Kunjungan</p>
            <h2 class="about-main-title">KUNJUNGI KAMI</h2>
            <div class="about-title-underline mx-auto mb-3"></div>
            
            <p class="text-secondary mb-1" style="font-size: 15px;">Datang sebagai wisatawan. • Belajar dari budaya lokal.</p>
            <p class="text-secondary mb-3" style="font-size: 15px;">Berkarya bersama perajin. • Pulang membawa cerita dari Bintan.</p>

            <div class="d-flex flex-wrap justify-content-center gap-3 mt-4 mb-4">
                <a href="https://maps.google.com/?q=Rumah+Batik+Bintan+Desa+Wisata+Ekang+Anculai+Bintan" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-dark rounded-pill px-4 py-2 fw-semibold" style="font-size: 12.5px; letter-spacing: 1px;">
                    PETUNJUK ARAH (MAPS)
                </a>
                <a href="https://wa.me/{{ $cleanWa }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-dark rounded-pill px-4 py-2 fw-semibold" style="font-size: 12.5px; letter-spacing: 1px;">
                    HUBUNGI KAMI
                </a>
                <button type="button" class="btn btn-sm rounded-pill px-4 py-2 fw-bold text-white" onclick="bookWorkshop('experience')" style="background: var(--accent); border: none; font-size: 12.5px; letter-spacing: 1px;">
                    RESERVASI WORKSHOP
                </button>
            </div>
        </div>

        <div class="section-map-full position-relative">
            <iframe 
                src="{{ $content['maps_embed_url'] ?? 'https://maps.google.com/maps?q=Rumah+Batik+Bintan+Desa+Wisata+Ekang+Anculai+Bintan&t=&z=14&ie=UTF8&iwloc=&output=embed' }}" 
                width="100%" 
                height="340" 
                style="border:0; filter: grayscale(15%) contrast(105%); display: block;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade"
                title="Peta Lokasi Rumah Batik Bintan di Google Maps">
            </iframe>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- 15. FINAL CALL TO ACTION                     -->
    <!-- ============================================ -->
    <section class="section-padding text-center text-white position-relative" style="background: #14171c; padding: 80px 20px; border-top: 1px solid rgba(255,255,255,0.06);">
        <div class="container">
            <h2 class="fw-bold mb-3" style="font-family: var(--font-heading); font-size: clamp(22px, 3.5vw, 32px); letter-spacing: 0.5px; color: #fff;">
                Bukan Sekadar Cinderamata. Bawa Pulang Pengalaman Berharga.
            </h2>
            <p class="text-white-50 mb-4 mx-auto" style="font-size: 15px; max-width: 550px;">
                Ciptakan karya seni dan kenangan budaya batik Anda sendiri bersama perajin lokal di Bintan.
            </p>
            <button type="button" class="btn border-0 px-5 py-3 rounded-pill fw-bold" onclick="bookWorkshop('experience')" style="font-size: 12.5px; letter-spacing: 1.5px; background: var(--accent); color: #fff; text-transform: uppercase;">
                RESERVASI PENGALAMAN MEMBATIK
            </button>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- FOOTER (Clean & Professional)                -->
    <!-- ============================================ -->
    @include('partials.site-footer')


    <!-- ============================================ -->
    <!-- SCRIPTS                                      -->
    <!-- ============================================ -->
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
    (function () {
        'use strict';

        // ===========================
        // 1. SWIPER INITIALIZATION
        // ===========================
        var productSwiper = new Swiper('.productSwiper', {
            slidesPerView: 1,
            spaceBetween: 24,
            grabCursor: true,
            loop: true,
            autoplay: {
                delay: 4500,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            breakpoints: {
                576: { slidesPerView: 2 },
                992: { slidesPerView: 3 },
                1200: { slidesPerView: 4 },
            },
            navigation: {
                nextEl: '#productNext',
                prevEl: '#productPrev',
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
        });

        // ===========================
        // 1.5. HERO BACKGROUND DYNAMIC SLIDESHOW (VIDEO-LIKE CROSSFADE)
        // ===========================
        (function initHeroSlideshow() {
            var slides = document.querySelectorAll('#heroBgSlideshow .hero-slide');
            if (!slides || !slides.length) return;
            var currentSlide = 0;
            var intervalTime = 4200; // 4.2 seconds per slide

            setInterval(function () {
                slides[currentSlide].classList.remove('active');
                currentSlide = (currentSlide + 1) % slides.length;
                slides[currentSlide].classList.add('active');
            }, intervalTime);
        })();

        // ===========================
        // 6. SCROLL REVEAL
        // ===========================
        var revealEls = document.querySelectorAll('.reveal');
        var revealObs = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    revealObs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });

        revealEls.forEach(function (el) { revealObs.observe(el); });

        // ===========================
        // 7. FEEDBACK FORM
        // ===========================
        var officialWaNumber = "{{ $cleanWa }}";
        var form = document.getElementById('feedbackForm');
        var submitBtn = document.getElementById('submitBtn');
        var btnText = document.getElementById('btnText');
        var btnSpinner = document.getElementById('btnSpinner');
        var modal = document.getElementById('successModal');
        var modalClose = document.getElementById('modalCloseBtn');
        var csrfToken = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : '';

        if (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                var name = document.getElementById('fullname').value.trim();
                var email = document.getElementById('email').value.trim();
                var subjectEl = document.getElementById('subject');
                var subject = subjectEl ? subjectEl.value.trim() : '';
                var msg = document.getElementById('message').value.trim();

                if (!name || !email || !subject || !msg) {
                    alert('Mohon lengkapi semua field yang wajib diisi.');
                    return;
                }

                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                    alert('Mohon masukkan alamat email yang valid.');
                    return;
                }

                submitBtn.disabled = true;
                if (btnText) btnText.textContent = 'Menyimpan & Mengirim...';
                if (btnSpinner) btnSpinner.style.display = 'inline-block';

                fetch('/api/message', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        name: name,
                        email: email,
                        subject: subject,
                        message: msg
                    })
                })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    submitBtn.disabled = false;
                    if (btnText) btnText.textContent = 'KIRIM PESAN SEKARANG';
                    if (btnSpinner) btnSpinner.style.display = 'none';

                    if (data.status === 'success') {
                        var textMessage = encodeURIComponent("Halo Rumah Batik Bintan, nama saya " + name + " (" + email + ").\n\n• Subjek: " + subject + "\n• Pesan: " + msg);
                        window.open("https://wa.me/" + officialWaNumber + "?text=" + textMessage, "_blank");

                        form.reset();
                        if (modal) {
                            modal.classList.add('show');
                            document.body.style.overflow = 'hidden';
                        }
                    } else {
                        alert(data.message || 'Gagal menyimpan pesan.');
                    }
                })
                .catch(function () {
                    submitBtn.disabled = false;
                    if (btnText) btnText.textContent = 'KIRIM PESAN SEKARANG';
                    if (btnSpinner) btnSpinner.style.display = 'none';

                    var textMessage = encodeURIComponent("Halo Rumah Batik Bintan, nama saya " + name + " (" + email + ").\n\n• Subjek: " + subject + "\n• Pesan: " + msg);
                    window.open("https://wa.me/" + officialWaNumber + "?text=" + textMessage, "_blank");
                    form.reset();
                });
            });
        }

        function closeModal() {
            if (modal) modal.classList.remove('show');
            document.body.style.overflow = '';
        }

        if (modalClose) modalClose.addEventListener('click', closeModal);

        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeModal();
            });
        }

        // ===========================
        // 8. DIRECT WHATSAPP ORDERING & RESERVATION
        // ===========================

        window.orderProduct = function(productName, productPrice) {
            var textMsg = encodeURIComponent("Halo Rumah Batik Bintan, saya tertarik memesan produk: " + productName + " seharga " + productPrice + ". Mohon informasi ketersediaan stok & pengirimannya.");
            window.open("https://wa.me/" + officialWaNumber + "?text=" + textMsg, "_blank");
        };

        window.openGalleryModal = function(imgSrc, updatedAt) {
            var imgEl = document.getElementById('galleryModalImg');
            var updEl = document.getElementById('galleryModalUpdated');

            if (imgEl) imgEl.src = imgSrc;
            if (updEl) updEl.innerText = updatedAt;

            var modalEl = document.getElementById('galleryModal');
            if (modalEl) {
                var modal = new bootstrap.Modal(modalEl);
                modal.show();
            }
        };

    })();
    </script>

    <!-- Gallery Lightbox Modal -->
    <div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true" style="backdrop-filter: blur(12px);">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content gallery-modal-content position-relative">
                <button type="button" class="gallery-modal-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
                <div class="modal-body p-0 text-center" style="background: #090d16;">
                    <img id="galleryModalImg" src="" alt="Gallery Preview" style="max-height: 75vh; width: 100%; object-fit: contain; display: block; margin: auto;">
                </div>
                <div class="gallery-modal-footer justify-content-center">
                    <div class="gallery-modal-pill">
                        <span id="galleryModalUpdated" class="text-white fw-semibold"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating WhatsApp Button (Pemesanan & Tanya Jawab) -->
    <a href="https://wa.me/{{ $cleanWa }}?text=Halo%20Rumah%20Batik%20Bintan,%20saya%20tertarik%20bertanya%20mengenai%20produk%20dan%20workshop" target="_blank" rel="noopener noreferrer" class="btn-wa-float" aria-label="Chat WhatsApp Pemesanan">
        <i class="fab fa-whatsapp"></i>
    </a>

    @include('partials.workshop-booking')

    <!-- Success Modal -->
    <div class="custom-modal-overlay" id="successModal" aria-hidden="true">
        <div class="custom-modal-box">
            <h4 class="fw-bold mb-2" style="color: var(--primary); font-family: var(--font-heading);">Pesan Terkirim</h4>
            <p class="text-muted mb-4" style="font-size: 14px; line-height: 1.6;">Terima kasih telah menghubungi Rumah Batik Bintan. Obrolan WhatsApp resmi telah dibuka untuk mengonfirmasi pesan Anda.</p>
            <button class="btn rounded-pill px-4 text-white fw-bold" id="modalCloseBtn" style="background: var(--accent); border: none;">Tutup</button>
        </div>
    </div>
</body>
</html>
