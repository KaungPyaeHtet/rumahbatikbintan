<!DOCTYPE html>
<html lang="id" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google" content="notranslate">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Batik Manes Bintan — Mahakarya, Filosofi & Warisan Seni Budaya</title>
    <meta name="description" content="Eksplorasi 5 motif mahakarya Batik Manes khas Rumah Batik Bintan di Desa Wisata Ekang Anculai. Pelajari nilai filosofis, sejarah Melayu bahari, dan perlindungan Indikasi Geografis (IG).">
    <meta name="keywords" content="Batik Manes Bintan, Motif Batik Manes, Filosofi Batik Manes, Rumah Batik Bintan, Bapak Trimajniko Miko, Indikasi Geografis Bintan, Batik Melayu Kepulauan Riau">
    <link rel="canonical" href="{{ url('/batik-manes') }}">

    <!-- Open Graph / Social Meta -->
    <meta property="og:type" content="article">
    <meta property="og:title" content="Batik Manes Bintan — Mahakarya, Filosofi & Warisan Seni Budaya">
    <meta property="og:description" content="5 Motif Utama Batik Manes Bintan beserta makna filosofis mendalam: Daun Sirih, Gelombang Bahari, Bunga Gonggong, Pucuk Rebung, dan Rempah Nusantara.">
    <meta property="og:image" content="{{ asset('assets/batik_manes_daun_sireh.jpg') }}">

    <!-- Google Fonts & Font Awesome -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400;1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #0F172A;
            --primary-dark: #070B14;
            --primary-light: #1E293B;
            --accent: #D4AF37;
            --accent-light: #F3E5AB;
            --accent-dark: #AA820A;
            --accent-warm: #B45309;
            --gold-gradient: linear-gradient(135deg, #D4AF37 0%, #F59E0B 50%, #AA820A 100%);
            --navy-gradient: linear-gradient(180deg, #0A1120 0%, #0F172A 100%);
            --card-bg: #FFFFFF;
            --text-dark: #0F172A;
            --text-muted: #64748B;
            --font-heading: 'Cinzel', 'Playfair Display', Georgia, serif;
            --font-body: 'Plus Jakarta Sans', sans-serif;
            --font-quote: 'Playfair Display', serif;
        }

        body {
            font-family: var(--font-body);
            background-color: #FAFAF9;
            color: var(--text-dark);
            line-height: 1.7;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, .font-heading {
            font-family: var(--font-heading);
            letter-spacing: -0.3px;
        }

        .text-gold {
            color: var(--accent) !important;
        }

        .text-gold-gradient {
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Top Bar & Navigation */
        .topbar-royal {
            background: #090E17;
            color: #94A3B8;
            font-size: 12.5px;
            padding: 7px 0;
            border-bottom: 1px solid rgba(212, 175, 55, 0.15);
        }

        .navbar-custom {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
            padding: 14px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .navbar-brand img {
            height: 48px;
            object-fit: contain;
        }

        .nav-link-custom {
            color: #E2E8F0;
            font-weight: 500;
            font-size: 14.5px;
            padding: 8px 16px;
            transition: all 0.25s ease;
            text-decoration: none;
            display: inline-block;
        }

        .nav-link-custom:hover, .nav-link-custom.active {
            color: var(--accent-light);
            transform: translateY(-1px);
        }

        .nav-link-custom.active {
            font-weight: 700;
            position: relative;
        }

        .nav-link-custom.active::after {
            content: '';
            position: absolute;
            bottom: 2px;
            left: 16px;
            right: 16px;
            height: 2px;
            background: var(--accent);
            border-radius: 2px;
        }

        .btn-gold {
            background: var(--gold-gradient);
            color: #0F172A;
            font-weight: 700;
            font-size: 13.5px;
            padding: 10px 22px;
            border-radius: 50px;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.25);
            display: inline-flex;
            align-items: gap;
            gap: 8px;
            text-decoration: none;
        }

        .btn-gold:hover {
            color: #0F172A;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.4);
        }

        /* Hero Section */
        .hero-manes-section {
            background: radial-gradient(circle at 80% 20%, rgba(212, 175, 55, 0.12) 0%, transparent 60%),
                        linear-gradient(180deg, #090E17 0%, #0F172A 70%, #172033 100%);
            color: #FFFFFF;
            padding: 90px 0 110px 0;
            position: relative;
            overflow: hidden;
            border-bottom: 2px solid rgba(212, 175, 55, 0.25);
        }

        .hero-manes-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(212, 175, 55, 0.08) 1px, transparent 1px);
            background-size: 28px 28px;
            opacity: 0.5;
            pointer-events: none;
        }

        .badge-heritage {
            background: rgba(212, 175, 55, 0.12);
            color: var(--accent-light);
            border: 1px solid rgba(212, 175, 55, 0.35);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 7px 18px;
            border-radius: 50px;
            display: inline-block;
            margin-bottom: 18px;
        }

        .hero-title-manes {
            font-size: 44px;
            font-weight: 700;
            line-height: 1.2;
            color: #FFFFFF;
            margin-bottom: 20px;
        }

        .hero-subtitle-manes {
            font-size: 18px;
            color: #CBD5E1;
            max-width: 680px;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .hero-stat-card {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 16px 20px;
            transition: all 0.3s ease;
        }

        .hero-stat-card:hover {
            background: rgba(212, 175, 55, 0.08);
            border-color: rgba(212, 175, 55, 0.3);
            transform: translateY(-3px);
        }

        /* Sejarah & Filosofi Intro */
        .section-padding {
            padding: 85px 0;
        }

        .origin-card {
            background: #FFFFFF;
            border-radius: 24px;
            border: 1px solid #E2E8F0;
            box-shadow: 0 10px 40px rgba(15, 23, 42, 0.04);
            padding: 45px;
            position: relative;
        }

        .quote-box {
            background: #F8FAFC;
            border-left: 4px solid var(--accent);
            border-radius: 0 16px 16px 0;
            padding: 20px 24px;
            margin: 25px 0;
            font-family: var(--font-quote);
            font-style: italic;
            font-size: 17px;
            color: #334155;
        }

        /* 5 Motifs Showcase Section */
        .motif-card {
            background: #FFFFFF;
            border-radius: 28px;
            border: 1px solid #E2E8F0;
            box-shadow: 0 15px 45px rgba(15, 23, 42, 0.05);
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            margin-bottom: 50px;
        }

        .motif-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 25px 60px rgba(15, 23, 42, 0.12);
            border-color: rgba(212, 175, 55, 0.4);
        }

        .motif-img-container {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            height: 100%;
            min-height: 380px;
            background: #0F172A;
        }

        .motif-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .motif-card:hover .motif-img {
            transform: scale(1.05);
        }

        .motif-img-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(0, 0, 0, 0) 50%, rgba(15, 23, 42, 0.8) 100%);
            display: flex;
            align-items: flex-end;
            padding: 24px;
        }

        .btn-expand-img {
            background: rgba(15, 23, 42, 0.85);
            color: #FFFFFF;
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(8px);
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            padding: 8px 18px;
            transition: all 0.25s ease;
            cursor: pointer;
        }

        .btn-expand-img:hover {
            background: var(--accent);
            color: #0F172A;
            border-color: var(--accent-light);
        }

        .motif-number-badge {
            font-family: var(--font-heading);
            font-size: 38px;
            font-weight: 800;
            color: rgba(212, 175, 55, 0.25);
            line-height: 1;
        }

        .motif-badge-theme {
            background: rgba(212, 175, 55, 0.12);
            color: var(--accent-dark);
            border: 1px solid rgba(212, 175, 55, 0.3);
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.8px;
            padding: 5px 14px;
            border-radius: 50px;
            text-transform: uppercase;
        }

        .motif-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
            margin: 12px 0 6px 0;
            line-height: 1.35;
        }

        .motif-headline {
            font-size: 15px;
            font-weight: 600;
            color: var(--accent-warm);
            margin-bottom: 16px;
        }

        .motif-philosophy-text {
            color: #334155;
            font-size: 15px;
            line-height: 1.8;
            margin-bottom: 20px;
            text-align: justify;
        }

        .pantun-box {
            background: #FFFBEB;
            border-radius: 14px;
            border: 1px dashed #FCD34D;
            padding: 14px 18px;
            font-size: 13.5px;
            color: #92400E;
            font-style: italic;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 15px;
        }

        /* 4 Cultural Pillars */
        .pillar-card {
            background: #FFFFFF;
            border-radius: 20px;
            border: 1px solid #E2E8F0;
            padding: 32px 26px;
            text-align: center;
            height: 100%;
            transition: all 0.3s ease;
        }

        .pillar-card:hover {
            transform: translateY(-5px);
            border-color: rgba(212, 175, 55, 0.4);
            box-shadow: 0 15px 35px rgba(212, 175, 55, 0.1);
        }

        .pillar-icon-wrap {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: rgba(212, 175, 55, 0.12);
            color: var(--accent-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin: 0 auto 20px auto;
            border: 1px solid rgba(212, 175, 55, 0.25);
        }

        /* Workshop & Order CTA */
        .cta-manes-wrap {
            background: radial-gradient(circle at 10% 50%, rgba(212, 175, 55, 0.15) 0%, transparent 50%),
                        linear-gradient(135deg, #090E17 0%, #0F172A 100%);
            border-radius: 30px;
            border: 1px solid rgba(212, 175, 55, 0.3);
            color: #FFFFFF;
            padding: 60px 45px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(15, 23, 42, 0.25);
        }

        /* Footer */
        .footer-royal {
            background: #070B14;
            color: #94A3B8;
            padding: 70px 0 30px 0;
            border-top: 1px solid rgba(212, 175, 55, 0.15);
            font-size: 14px;
        }

        .footer-royal a {
            color: #CBD5E1;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .footer-royal a:hover {
            color: var(--accent);
        }

        /* Modal Lightbox */
        .modal-content-royal {
            background: #0F172A;
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 24px;
            overflow: hidden;
            color: #FFFFFF;
        }

        /* =========================================
           RESPONSIVE OVERRIDES (TABLET & MOBILE)
           ========================================= */

        @media (max-width: 991.98px) {
            html, body {
                width: 100% !important;
                max-width: 100% !important;
                overflow-x: hidden !important;
            }

            .hero-title-manes {
                font-size: 32px !important;
            }
            .hero-subtitle-manes {
                font-size: 15.5px !important;
            }
            .motif-img-container {
                min-height: 280px !important;
                margin-bottom: 24px !important;
            }
            .origin-card {
                padding: 28px !important;
            }
            .cta-manes-wrap {
                padding: 40px 24px !important;
            }
        }

        @media (max-width: 767.98px) {
            html, body {
                width: 100% !important;
                max-width: 100% !important;
                overflow-x: hidden !important;
                position: relative !important;
            }

            * {
                box-sizing: border-box !important;
            }

            .container, .container-fluid {
                padding-left: 14px !important;
                padding-right: 14px !important;
                max-width: 100% !important;
                overflow-x: hidden !important;
            }

            .row {
                margin-left: -7px !important;
                margin-right: -7px !important;
            }

            .row > * {
                padding-left: 7px !important;
                padding-right: 7px !important;
            }

            .navbar-brand img {
                height: 38px !important;
            }

            .hero-manes-section {
                padding: 50px 0 60px 0 !important;
            }

            .hero-title-manes {
                font-size: 24px !important;
                line-height: 1.25 !important;
            }

            .hero-subtitle-manes {
                font-size: 14px !important;
                line-height: 1.65 !important;
            }

            .badge-heritage {
                font-size: 10px !important;
                padding: 5px 12px !important;
            }

            .origin-card {
                padding: 20px 16px !important;
                border-radius: 16px !important;
            }

            .origin-card h3 {
                font-size: 19px !important;
            }

            .quote-box {
                font-size: 14.5px !important;
                padding: 14px 16px !important;
            }

            .motif-card {
                border-radius: 18px !important;
                margin-bottom: 30px !important;
            }

            .motif-card .p-5 {
                padding: 20px 16px !important;
            }

            .motif-img-container {
                min-height: 220px !important;
                border-radius: 14px !important;
                margin-bottom: 18px !important;
            }

            .cta-manes-wrap {
                padding: 30px 18px !important;
                border-radius: 18px !important;
            }

            .cta-manes-wrap h2 {
                font-size: 20px !important;
            }

            .btn-gold {
                width: 100% !important;
                justify-content: center !important;
                text-align: center !important;
            }

            .footer-royal {
                padding: 40px 0 25px 0 !important;
            }
        }
    </style>
</head>
<body>

    <!-- TOPBAR -->
    <div class="topbar-royal d-none d-md-block">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-map-marker-alt text-gold me-2"></i> {{ $content['address'] ?? 'Desa Wisata Ekang Anculai, Bintan, Kepulauan Riau' }}
                </div>
                <div class="d-flex align-items-center gap-4">
                    <span><i class="fab fa-whatsapp text-gold me-1.5"></i> {{ $content['whatsapp_number'] ?? '+62 851-7991-5856' }}</span>
                    <span><i class="fas fa-award text-gold me-1.5"></i> Advokasi Indikasi Geografis (IG) Resmi</span>
                </div>
            </div>
        </div>
    </div>

    <!-- NAVBAR -->
    <nav class="navbar-custom">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ url('/') }}" class="navbar-brand d-flex align-items-center gap-2">
                    <img src="{{ asset('assets/logo rumah batik bintan.png') }}" alt="Logo Rumah Batik Bintan">
                </a>

                <div class="d-none d-lg-flex align-items-center gap-1">
                    <a href="{{ url('/') }}" class="nav-link-custom">Beranda</a>
                    <a href="{{ url('/batik-manes') }}" class="nav-link-custom active">Batik Manes</a>
                    <a href="{{ url('/#experience') }}" class="nav-link-custom">Batik Experience</a>
                    <a href="{{ url('/#gallery') }}" class="nav-link-custom">Galeri</a>
                    <a href="{{ url('/#shop') }}" class="nav-link-custom">Katalog Produk</a>
                    <a href="{{ url('/#about') }}" class="nav-link-custom">Profil Sanggar</a>
                    <a href="{{ url('/#contact') }}" class="nav-link-custom">Kontak</a>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <a href="https://wa.me/6285179915856?text={{ urlencode('Halo Rumah Batik Bintan, saya ingin bertanya tentang motif dan pemesanan Batik Manes.') }}" target="_blank" class="btn-gold">
                        <i class="fab fa-whatsapp"></i> Konsultasi Motif
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero-manes-section">
        <div class="container position-relative" style="z-index: 2;">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <!-- Breadcrumb -->
                    <div class="d-flex align-items-center gap-2 text-muted mb-3" style="font-size: 13px;">
                        <a href="{{ url('/') }}" class="text-white text-decoration-none"><i class="fas fa-home me-1"></i> Beranda</a>
                        <span>/</span>
                        <span class="text-gold">Mahakarya Batik Manes</span>
                    </div>

                    <span class="badge-heritage">
                        <i class="fas fa-certificate text-gold me-1.5"></i> Identitas & Kebanggaan Budaya Bintan
                    </span>

                    <h1 class="hero-title-manes">
                        Mahakarya <span class="text-gold-gradient">Batik Manes Bintan</span>
                    </h1>

                    <p class="hero-subtitle-manes">
                        Simfoni seni canting tulis kontemporer yang merekam keluhuran budi Melayu, ketangguhan jiwa maritim, dan kekayaan ekologis pesisir Kepulauan Riau.
                    </p>

                    <!-- Quick Facts Grid -->
                    <div class="row g-3 pt-2">
                        <div class="col-6 col-md-3">
                            <div class="hero-stat-card text-center">
                                <div class="text-gold fw-bold mb-1" style="font-size: 22px;">5 Motif</div>
                                <div class="text-muted" style="font-size: 12px;">Filosofi Sakral</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="hero-stat-card text-center">
                                <div class="text-gold fw-bold mb-1" style="font-size: 22px;">100%</div>
                                <div class="text-muted" style="font-size: 12px;">Canting & Tulis Tangan</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="hero-stat-card text-center">
                                <div class="text-gold fw-bold mb-1" style="font-size: 22px;">IG</div>
                                <div class="text-muted" style="font-size: 12px;">Indikasi Geografis</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="hero-stat-card text-center">
                                <div class="text-gold fw-bold mb-1" style="font-size: 22px;">2019</div>
                                <div class="text-muted" style="font-size: 12px;">Dirintis di Ekang Anculai</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 d-none d-lg-block">
                    <div class="position-relative">
                        <div style="border-radius: 24px; overflow: hidden; border: 2px solid rgba(212,175,55,0.4); box-shadow: 0 25px 60px rgba(0,0,0,0.5);">
                            <img src="{{ asset('assets/batik_manes_daun_sireh.jpg') }}" alt="Batik Manes Masterpiece" style="width: 100%; height: 380px; object-fit: cover;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ASAL USUL & FILOSOFI INTRO -->
    <section class="section-padding bg-white">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="text-gold fw-bold" style="font-size: 12px; letter-spacing: 1.5px; text-transform: uppercase;">MAKNA & HAKIKAT NAMA</span>
                    <h2 class="mt-2 mb-4" style="font-size: 32px; font-weight: 700; color: var(--primary);">
                        Apa Itu <span class="text-gold-gradient">"Batik Manes"</span>?
                    </h2>
                    <p style="font-size: 15.5px; color: #475569; text-align: justify;">
                        Kata <strong>"Manes"</strong> berakar dari dialek Melayu Kepulauan Riau yang bermakna <em>manis, elok, anggun, dan beradab</em>. Dalam falsafah hidup orang Melayu Bintan, kemanisan bukan sekadar rasa cecapan indera, melainkan pancaran kemurnian budi pekerti, tutur kata yang santun, serta ketulusan hati dalam menyambut sesama manusia dan merawat alam.
                    </p>
                    <p style="font-size: 15.5px; color: #475569; text-align: justify;">
                        Dirintis sejak tahun 2019 oleh <strong>Bapak Trimajniko (Miko)</strong> di <strong>Desa Wisata Ekang Anculai</strong>, Rumah Batik Bintan melahirkan Batik Manes sebagai gerakan pelestarian identitas lokal. Setiap goresan canting lilin malam bukan sekadar hiasan estetis, melainkan medium pewarisan petuah leluhur kepada generasi muda.
                    </p>

                    <div class="quote-box">
                        <i class="fas fa-quote-left text-gold me-2"></i>
                        "Batik Manes adalah ikhtiar kami merajut kembali keagungan adat Melayu, kejayaan maritim, dan kearifan bahari Bintan ke dalam sehelai kain yang bernyawa dan beradab."
                        <div class="mt-2 text-end fw-bold text-dark" style="font-size: 13px;">— Trimajniko (Miko), Pendiri Rumah Batik Bintan</div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="origin-card">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div style="width: 50px; height: 50px; border-radius: 12px; background: rgba(212, 175, 55, 0.15); display: flex; align-items: center; justify-content: center; color: var(--accent-dark); font-size: 22px;">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <div>
                                <h4 class="mb-0 fw-bold" style="color: var(--primary); font-size: 19px;">Perlindungan Indikasi Geografis (IG)</h4>
                                <span class="text-muted small">Kekayaan Intelektual Resmi Kabupaten Bintan</span>
                            </div>
                        </div>

                        <p style="font-size: 14.5px; color: #475569; line-height: 1.7; text-align: justify;">
                            Sebagai warisan khas yang berakar kuat pada faktor geografis dan kearifan lokal Bintan, Rumah Batik Bintan secara aktif memperjuangkan sertifikasi <strong>Indikasi Geografis (IG)</strong> dari Kementerian Hukum dan HAM RI.
                        </p>

                        <div class="border-top pt-3 mt-3">
                            <div class="row g-2 text-start">
                                <div class="col-md-6">
                                    <div class="p-2 rounded bg-light d-flex align-items-center gap-2">
                                        <i class="fas fa-check-circle text-success"></i>
                                        <span style="font-size: 13px; font-weight: 600;">Motif Autentik Khas Bintan</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-2 rounded bg-light d-flex align-items-center gap-2">
                                        <i class="fas fa-check-circle text-success"></i>
                                        <span style="font-size: 13px; font-weight: 600;">Ramah Lingkungan</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-2 rounded bg-light d-flex align-items-center gap-2">
                                        <i class="fas fa-check-circle text-success"></i>
                                        <span style="font-size: 13px; font-weight: 600;">Pemberdayaan Warga Desa</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-2 rounded bg-light d-flex align-items-center gap-2">
                                        <i class="fas fa-check-circle text-success"></i>
                                        <span style="font-size: 13px; font-weight: 600;">Edukasi Generasi Muda</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5 MOTIF & FILOSOFI SHOWCASE SECTION -->
    <section class="section-padding" style="background: #F1F5F9; border-top: 1px solid #E2E8F0;">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge-heritage text-gold" style="background: rgba(15,23,42,0.06); border-color: rgba(212,175,55,0.4);">
                    TELAAH MENDALAM 5 MOTIF SAKRAL
                </span>
                <h2 class="mt-2 mb-3" style="font-size: 36px; font-weight: 700; color: var(--primary);">
                    Galeri & Makna Filosofis Motif Batik Manes
                </h2>
                <p class="text-muted mx-auto" style="max-width: 650px; font-size: 15px;">
                    Setiap motif diciptakan secara kritis dan bijak melalui perenungan nilai-nilai luhur adat Melayu, sains ekologi pesisir, serta sejarah peradaban maritim Bintan.
                </p>
            </div>

            <!-- Loop 5 Motifs -->
            @foreach($motifs as $index => $motif)
            <div class="motif-card p-4 p-md-5" id="{{ $motif['slug'] }}">
                <div class="row align-items-center g-4 g-lg-5 {{ $index % 2 == 1 ? 'flex-lg-row-reverse' : '' }}">
                    <!-- Motif Image Column -->
                    <div class="col-lg-6">
                        <div class="motif-img-container">
                            <img src="{{ asset($motif['image']) }}" alt="{{ $motif['name'] }}" class="motif-img" loading="lazy">
                            <div class="motif-img-overlay">
                                <div class="d-flex justify-content-between align-items-center w-100">
                                    <span class="text-white small fw-bold"><i class="fas fa-camera me-1"></i> Karya Tulis Asli</span>
                                    <button type="button" class="btn-expand-img" onclick="openMotifModal({{ $motif['id'] }})">
                                        <i class="fas fa-search-plus me-1"></i> Lihat Detail
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Motif Text / Philosophy Column -->
                    <div class="col-lg-6">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="motif-badge-theme">{{ $motif['badge'] }}</span>
                            <span class="motif-number-badge">{{ $motif['number'] }}</span>
                        </div>

                        <h3 class="motif-title">{{ $motif['name'] }}</h3>
                        <div class="motif-headline">
                            <i class="fas fa-feather-alt me-1.5"></i> {{ $motif['headline'] }}
                        </div>

                        <div class="motif-philosophy-text">
                            {{ $motif['philosophy'] }}
                        </div>

                        <div class="p-3 rounded bg-light mb-3" style="border-left: 3px solid var(--accent); font-size: 13.5px;">
                            <div class="fw-bold text-dark mb-1"><i class="fas fa-palette me-1.5 text-gold"></i> Karakteristik Seni Visual:</div>
                            <div class="text-muted">{{ $motif['visual_detail'] }}</div>
                        </div>

                        <div class="pantun-box">
                            <i class="fas fa-scroll fa-lg flex-shrink-0"></i>
                            <div>
                                <span class="fw-bold text-dark d-block mb-0.5" style="font-size: 12px; letter-spacing: 0.5px; text-transform: uppercase;">Petuah Adat Melayu:</span>
                                "{{ $motif['petuah'] }}"
                            </div>
                        </div>

                        <div class="mt-4 pt-2 d-flex align-items-center gap-3">
                            <a href="https://wa.me/6285179915856?text={{ urlencode('Halo Rumah Batik Bintan, saya tertarik untuk memesan kain / belajar canting untuk ' . $motif['name'] . '.') }}" target="_blank" class="btn btn-sm btn-outline-dark rounded-pill px-3 py-2 fw-semibold" style="font-size: 13px;">
                                <i class="fab fa-whatsapp text-success me-1"></i> Pesan Motif Ini
                            </a>
                            <button type="button" class="btn btn-sm text-muted" onclick="openMotifModal({{ $motif['id'] }})" style="font-size: 13px;">
                                <i class="fas fa-info-circle me-1 text-gold"></i> Selengkapnya
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

        </div>
    </section>

    <!-- 4 PILAR NILAI FILOSOFI BATIK MANES -->
    <section class="section-padding bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <span class="text-gold fw-bold" style="font-size: 12px; letter-spacing: 1.5px; text-transform: uppercase;">PONDASI NILAI SANGGAR</span>
                <h2 class="mt-2 mb-3" style="font-size: 32px; font-weight: 700; color: var(--primary);">
                    4 Pilar Filosofi Kehidupan dalam Batik Manes
                </h2>
                <p class="text-muted mx-auto" style="max-width: 600px; font-size: 15px;">
                    Setiap helaian kain Batik Manes mengemban tanggung jawab moral untuk menanamkan kepribadian yang luhur kepada pemakainya.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="pillar-card">
                        <div class="pillar-icon-wrap">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h4 class="fw-bold mb-2" style="font-size: 18px; color: var(--primary);">1. Kejujuran Nurani</h4>
                        <p class="text-muted small mb-0">
                            Disimbolkan oleh Tampuk Manggis. Menuntut keselarasan batin antara apa yang diniatkan di dalam hati dengan apa yang tampak dalam tindakan.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="pillar-card">
                        <div class="pillar-icon-wrap">
                            <i class="fas fa-hands-helping"></i>
                        </div>
                        <h4 class="fw-bold mb-2" style="font-size: 18px; color: var(--primary);">2. Kerendahan Budi</h4>
                        <p class="text-muted small mb-0">
                            Diilhami oleh Daun Sirih. Menjunjung tinggi adat memuliakan tamu, silaturahmi yang hangat, dan sikap rendah hati meski berilmu tinggi.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="pillar-card">
                        <div class="pillar-icon-wrap">
                            <i class="fas fa-compass"></i>
                        </div>
                        <h4 class="fw-bold mb-2" style="font-size: 18px; color: var(--primary);">3. Ketangguhan Maritim</h4>
                        <p class="text-muted small mb-0">
                            Tergambar dari Ombak Selat & Lancang Kuning. Menanamkan mental pantang menyerah, kedaulatan jiwa, dan keberanian mengarungi badai zaman.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="pillar-card">
                        <div class="pillar-icon-wrap">
                            <i class="fas fa-leaf"></i>
                        </div>
                        <h4 class="fw-bold mb-2" style="font-size: 18px; color: var(--primary);">4. Harmoni Ekologis</h4>
                        <p class="text-muted small mb-0">
                            Diabadikan lewat Fauna Gonggong & Rempah. Mengajarkan rasa syukur dan kewajiban menjaga kelestarian laut serta alam Bintan untuk masa depan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA WORKSHOP CANTING & ORDER -->
    <section class="section-padding pt-0 bg-white">
        <div class="container">
            <div class="cta-manes-wrap">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="badge-heritage text-gold mb-3">
                            <i class="fas fa-palette text-gold me-1.5"></i> PROGRAM BATIK EXPERIENCE
                        </span>
                        <h2 class="fw-bold text-white mb-3" style="font-size: 32px;">
                            Ingin Mempraktikkan Langsung Canting Motif Batik Manes?
                        </h2>
                        <p class="text-light mb-4" style="font-size: 15.5px; opacity: 0.9; max-width: 620px;">
                            Ikuti kelas <strong>Batik Experience (±2 Jam)</strong> di Sanggar Rumah Batik Bintan, Desa Wisata Ekang Anculai. Anda akan dibimbing langsung oleh instruktur berpengalaman dari goresan lilin malam pertama hingga pewarnaan.
                        </p>
                        <div class="d-flex flex-wrap align-items-center gap-3">
                            <a href="{{ url('/#experience') }}" class="btn-gold">
                                <i class="fas fa-calendar-check"></i> Daftar Workshop (±2 Jam)
                            </a>
                            <a href="https://wa.me/6285179915856?text={{ urlencode('Halo Rumah Batik Bintan, saya ingin memesan kain batik tulis motif Batik Manes custom.') }}" target="_blank" class="btn btn-outline-light rounded-pill px-4 py-2.5 fw-semibold" style="font-size: 13.5px;">
                                <i class="fab fa-whatsapp me-1.5"></i> Pesan Kain Custom
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4 text-center d-none d-lg-block">
                        <img src="{{ asset('assets/brand_profile.png') }}" alt="Proses Canting" style="max-height: 240px; border-radius: 20px; border: 2px solid rgba(212,175,55,0.4); box-shadow: 0 15px 40px rgba(0,0,0,0.5);">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer-royal">
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-lg-4">
                    <img src="{{ asset('assets/logo rumah batik bintan.png') }}" alt="Logo Rumah Batik Bintan" style="height: 48px; margin-bottom: 20px;">
                    <p style="line-height: 1.8; font-size: 13.5px;">
                        Rumah Batik Bintan dirintis sejak tahun 2019 oleh Bapak Trimajniko (Miko) di Desa Wisata Ekang Anculai. Menjadi pusat eduwisata membatik, karya batik tulis kontemporer, dan pelestarian motif khas <strong>Batik Manes Bintan</strong>.
                    </p>
                </div>

                <div class="col-6 col-lg-2">
                    <h5 class="text-white fw-bold mb-3" style="font-size: 15px;">Navigasi</h5>
                    <ul class="list-unstyled d-flex flex-column gap-2" style="font-size: 13.5px;">
                        <li><a href="{{ url('/') }}"><i class="fas fa-chevron-right text-gold me-1.5" style="font-size: 10px;"></i> Beranda</a></li>
                        <li><a href="{{ url('/batik-manes') }}"><i class="fas fa-chevron-right text-gold me-1.5" style="font-size: 10px;"></i> Batik Manes</a></li>
                        <li><a href="{{ url('/#experience') }}"><i class="fas fa-chevron-right text-gold me-1.5" style="font-size: 10px;"></i> Workshop (±2 Jam)</a></li>
                        <li><a href="{{ url('/#gallery') }}"><i class="fas fa-chevron-right text-gold me-1.5" style="font-size: 10px;"></i> Galeri Rekam Jejak</a></li>
                        <li><a href="{{ url('/#shop') }}"><i class="fas fa-chevron-right text-gold me-1.5" style="font-size: 10px;"></i> Katalog Produk</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-3">
                    <h5 class="text-white fw-bold mb-3" style="font-size: 15px;">5 Motif Batik Manes</h5>
                    <ul class="list-unstyled d-flex flex-column gap-2" style="font-size: 13px;">
                        <li><a href="#daun-sireh-tampuk-manggis">Daun Sireh & Tampuk Manggis</a></li>
                        <li><a href="#gelombang-bahari-lancang-kuning">Gelombang Selat & Lancang Kuning</a></li>
                        <li><a href="#bunga-gonggong-ekosistem-pesisir">Bunga Gonggong & Pesisir</a></li>
                        <li><a href="#pucuk-rebung-berakar-emas">Pucuk Rebung Berakar Emas</a></li>
                        <li><a href="#bunga-cengkeh-jalur-rempah">Bunga Cengkeh & Jalur Rempah</a></li>
                    </ul>
                </div>

                <div class="col-lg-3">
                    <h5 class="text-white fw-bold mb-3" style="font-size: 15px;">Hubungi Sanggar</h5>
                    <p class="small mb-2"><i class="fas fa-map-marker-alt text-gold me-2"></i> {{ $content['address'] ?? 'Desa Wisata Ekang Anculai, Bintan, Kepri' }}</p>
                    <p class="small mb-2"><i class="fab fa-whatsapp text-gold me-2"></i> {{ $content['whatsapp_number'] ?? '+62 851-7991-5856' }}</p>
                    <p class="small mb-0"><i class="fas fa-envelope text-gold me-2"></i> {{ $content['contact_email'] ?? 'officialrumahbatik@gmail.com' }}</p>
                </div>
            </div>

            <div class="border-top pt-4 text-center" style="border-color: rgba(255,255,255,0.08) !important; font-size: 13px;">
                © {{ date('Y') }} Rumah Batik Bintan. Hak Cipta Dilindungi Undang-Undang. Pelestarian Warisan Batik Manes Kabupaten Bintan.
            </div>
        </div>
    </footer>

    <!-- MODAL LIGHTBOX INTERAKTIF UNTUK MOTIF -->
    <div class="modal fade" id="motifDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content modal-content-royal">
                <div class="modal-header border-0 pb-0 position-relative">
                    <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 p-md-5 pt-0">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-6 text-center">
                            <div style="border-radius: 16px; overflow: hidden; border: 2px solid rgba(212,175,55,0.4); max-height: 420px;">
                                <img id="modalMotifImg" src="" alt="Motif Detail" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <span id="modalMotifBadge" class="motif-badge-theme mb-2 d-inline-block">BADGE</span>
                            <h4 id="modalMotifTitle" class="text-white fw-bold mb-2">Nama Motif</h4>
                            <div id="modalMotifHeadline" class="text-gold small fw-semibold mb-3">Headline</div>
                            <p id="modalMotifDesc" class="text-light small mb-3" style="line-height: 1.7; opacity: 0.9;">Deskripsi...</p>
                            <div class="p-3 rounded bg-dark mb-3" style="border: 1px dashed rgba(212,175,55,0.3); font-size: 12.5px; color: #FCD34D;">
                                <i class="fas fa-quote-left me-1"></i> <span id="modalMotifPetuah">Petuah Adat</span>
                            </div>
                            <a id="modalMotifWaBtn" href="#" target="_blank" class="btn-gold w-100 justify-content-center">
                                <i class="fab fa-whatsapp"></i> Hubungi untuk Pemesanan Motif Ini
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script Data & Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const motifsData = {!! json_encode($motifs) !!};

        function openMotifModal(motifId) {
            const motif = motifsData.find(m => m.id === motifId);
            if (!motif) return;

            document.getElementById('modalMotifImg').src = motif.image;
            document.getElementById('modalMotifBadge').textContent = motif.badge;
            document.getElementById('modalMotifTitle').textContent = motif.name;
            document.getElementById('modalMotifHeadline').textContent = motif.headline;
            document.getElementById('modalMotifDesc').textContent = motif.philosophy;
            document.getElementById('modalMotifPetuah').textContent = motif.petuah;

            const waText = encodeURIComponent(`Halo Rumah Batik Bintan, saya ingin memesan atau mengetahui lebih lanjut tentang "${motif.name}".`);
            document.getElementById('modalMotifWaBtn').href = `https://wa.me/6285179915856?text=${waText}`;

            const modalEl = document.getElementById('motifDetailModal');
            if (modalEl) {
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.show();
            }
        }
    </script>
</body>
</html>
