<!DOCTYPE html>
<html lang="id" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google" content="notranslate">
    <title>Rumah Batik Bintan — Eduwisata Batik Experience & Batik Manes Bintan</title>
    <meta name="description" content="Rumah Batik Bintan dirintis sejak 2019 dan aktif berproduksi 2025 oleh Bapak Trimajniko (Miko). Menyediakan program Batik Experience (±2 Jam), produk batik tulis kontemporer, dan pelestarian motif Batik Manes Bintan.">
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

    <style>
        /* =========================================
           CUSTOM FONT: LUTFINO BATIK SERIF & DECORATIVE
           ========================================= */
        @font-face {
            font-family: 'Lutfino';
            src: url('/fonts/lutfino.woff2') format('woff2'),
                 url('/fonts/lutfino.woff') format('woff'),
                 url('/fonts/lutfino.otf') format('opentype'),
                 url('/fonts/lutfino.ttf') format('truetype'),
                 url('/fonts/Lutfino.otf') format('opentype'),
                 url('/fonts/Lutfino.ttf') format('truetype'),
                 url('/assets/fonts/lutfino.ttf') format('truetype');
            font-weight: normal;
            font-style: normal;
            font-display: swap;
        }

        @font-face {
            font-family: 'Lutfino';
            src: url('/fonts/lutfino-bold.woff2') format('woff2'),
                 url('/fonts/lutfino-bold.woff') format('woff'),
                 url('/fonts/lutfino-bold.otf') format('opentype'),
                 url('/fonts/lutfino-bold.ttf') format('truetype'),
                 url('/fonts/Lutfino-Bold.otf') format('opentype'),
                 url('/fonts/Lutfino-Bold.ttf') format('truetype'),
                 url('/assets/fonts/lutfino-bold.ttf') format('truetype');
            font-weight: bold;
            font-style: normal;
            font-display: swap;
        }

        /* =========================================
           GLOBAL RESET, WIDE LAYOUT & SLEEK COLOR PALETTE
           ========================================= */
        :root {
            /* Bespoke Typography: Lutfino Batik Serif Stack with Ornate Swashes */
            --font-batik-serif: 'Lutfino', 'Cinzel Decorative', 'Cormorant Garamond', 'Playfair Display', 'Marcellus', Georgia, serif;
            --font-serif-classic: 'Lutfino', 'Cormorant Garamond', 'Playfair Display', 'Marcellus', Georgia, serif;
            --font-serif-display: 'Lutfino', 'Cinzel Decorative', 'Cinzel', Georgia, serif;
            --font-heading: 'Lutfino', 'Cinzel Decorative', 'Cormorant Garamond', 'Playfair Display', 'Marcellus', Georgia, serif;
            --font-body: 'Plus Jakarta Sans', 'Montserrat', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            --font-accent: 'Cormorant Garamond', 'Playfair Display', Georgia, serif;

            /* Sleek Charcoal Obsidian (Replacing Heavy Green) */
            --primary: #1e2229;
            --primary-dark: #14171c;
            --primary-light: rgba(30, 34, 41, 0.08);

            /* Rich Sogan Gold / Warm Amber Accent */
            --accent: #d97706;
            --accent-dark: #b45309;

            /* Sogan Gold Highlight */
            --accent-warm: #fbbf24;

            /* Clean Neutral & Backgrounds */
            --dark: #1c1e21;
            --dark-bg: #121417;
            --bg-warm: #fcfbfa;     /* Soft luxury off-white */
            --bg-cool: #f4f6f8;     /* Clean light grey */
            --white: #ffffff;
            --gray-100: #f7f8f9;
            --gray-200: #e9ecef;
            --gray-300: #dee2e6;
            --gray-500: #8c959f;
            --text-secondary: #57606a;

            /* Radius & Shadow */
            --radius-sm: 8px;
            --radius-md: 16px;
            --radius-lg: 22px;
            --radius-xl: 28px;
            --shadow-card: 0 4px 20px rgba(0, 0, 0, 0.05);
            --shadow-hover: 0 12px 35px rgba(0, 0, 0, 0.09);
            --shadow-heavy: 0 15px 40px rgba(0, 0, 0, 0.12);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 100px;
        }

        body {
            font-family: 'Montserrat', 'Poppins', sans-serif !important;
            color: var(--dark);
            background: var(--bg-warm);
            overflow-x: hidden;
            line-height: 1.7;
        }

        /* STANDARD DESKTOP CONTAINER MAX-WIDTH */
        @media (min-width: 1200px) {
            .container, .container-lg, .container-md, .container-sm, .container-xl, .container-xxl {
                max-width: 1240px !important;
            }
        }
        @media (min-width: 1400px) {
            .container, .container-lg, .container-md, .container-sm, .container-xl, .container-xxl {
                max-width: 1280px !important;
            }
        }

        h1, h2, h3, h4, h5, h6,
        .h1, .h2, .h3, .h4, .h5, .h6 {
            font-family: 'Montserrat', 'Poppins', sans-serif !important;
            font-weight: 700;
            color: var(--dark);
        }

        p { color: var(--text-secondary); }

        a {
            text-decoration: none;
            color: inherit;
            transition: var(--transition);
        }

        img { max-width: 100%; height: auto; }

        .section-padding { padding: 90px 0; }

        .section-header-title {
            font-family: 'Montserrat', 'Poppins', sans-serif !important;
            font-size: 36px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--dark);
            margin-bottom: 24px;
        }

        /* =========================================
           TOPBAR HEADER — CLEAN & PROFESSIONAL
           ========================================= */
        .topbar-header {
            background: #111418;
            color: #94a3b8;
            font-size: 12px;
            padding: 7px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            position: relative;
            z-index: 1060;
        }

        .topbar-header .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .topbar-left-info {
            display: flex;
            align-items: center;
            gap: 16px;
            font-weight: 400;
        }

        .topbar-left-info span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .topbar-right-actions {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .topbar-wa-link {
            color: #22c55e !important;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .topbar-social-link {
            color: #94a3b8;
            font-size: 13px;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .topbar-social-link:hover {
            color: #ffffff;
        }

        .topbar-admin-btn {
            color: #cbd5e1 !important;
            font-size: 11.5px;
            font-weight: 500;
            padding: 3px 10px;
            border-radius: 4px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .topbar-admin-btn:hover {
            background: rgba(255, 255, 255, 0.14);
            color: #ffffff !important;
        }

        /* Header Fixed Wrapper */
        .header-fixed-wrap {
            position: sticky;
            top: 0;
            z-index: 1050;
        }

        .header-fixed-wrap.scrolled .topbar-header {
            display: none;
        }

        /* =========================================
           MAIN NAVBAR — CLEAN & PROFESSIONAL
           ========================================= */
        .main-navbar {
            height: 72px;
            background: #161a21;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            z-index: 1050;
            position: relative;
            transition: height 0.25s ease, background 0.25s ease;
        }

        .main-navbar.scrolled {
            height: 62px;
            background: #111418;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.35);
        }

        .main-navbar .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: nowrap;
            max-width: 1360px !important;
            padding: 0 20px;
        }

        .navbar-brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 0;
            margin: 0;
            text-decoration: none;
        }

        .navbar-brand-logo {
            height: 42px;
            width: auto;
            max-height: 42px;
            object-fit: contain;
            display: block;
        }

        .brand-text-block {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .brand-text-title {
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #ffffff;
        }

        .brand-text-sub {
            font-size: 11px;
            color: #d97706;
            font-weight: 500;
        }

        .footer-logo-img {
            height: 100px;
            width: auto;
            object-fit: contain;
            margin-bottom: 20px;
            display: inline-block;
            filter: drop-shadow(0 4px 10px rgba(0, 0, 0, 0.4));
        }

        /* Desktop Nav Menu */
        .desktop-nav-menu {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .nav-link-custom {
            color: #e2e8f0 !important;
            font-size: 13px;
            font-weight: 500;
            padding: 8px 12px !important;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.2s ease;
            white-space: nowrap !important;
        }

        .nav-link-custom:hover {
            color: #ffffff !important;
            background: rgba(255, 255, 255, 0.08);
        }

        .nav-link-custom.active {
            color: #fbbf24 !important;
            font-weight: 600;
        }

        .nav-cta-btn {
            padding: 9px 20px;
            border-radius: 6px;
            background: #d97706;
            border: 1px solid #d97706;
            color: #ffffff !important;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            margin-left: 8px;
            white-space: nowrap !important;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .nav-cta-btn:hover {
            background: #b45309;
            border-color: #b45309;
            color: #ffffff !important;
        }

        @media (min-width: 992px) and (max-width: 1200px) {
            .brand-text-block { display: none !important; }
            .nav-link-custom {
                font-size: 12px;
                padding: 6px 8px !important;
            }
            .nav-cta-btn {
                padding: 8px 14px;
                font-size: 12px;
            }
        }

        /* Mobile Sidebar */
        .mobile-sidebar {
            position: fixed;
            top: 0;
            right: -100%;
            width: 320px;
            max-width: 85vw;
            height: 100vh;
            background: var(--dark-bg);
            z-index: 1100;
            transition: right 0.45s cubic-bezier(0.25, 0.8, 0.25, 1);
            padding: 30px;
            display: flex;
            flex-direction: column;
        }

        .mobile-sidebar.open { right: 0; }

        .mobile-sidebar .close-btn {
            align-self: flex-end;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            border: none;
            color: var(--white);
            font-size: 18px;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .mobile-sidebar .close-btn:hover { background: var(--primary); }

        .mobile-sidebar .mobile-nav { margin-top: 40px; }

        .mobile-sidebar .mobile-nav a {
            display: block;
            color: rgba(255, 255, 255, 0.85);
            font-size: 17px;
            font-weight: 500;
            letter-spacing: 2px;
            padding: 16px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            transition: var(--transition);
        }

        .mobile-sidebar .mobile-nav a:hover {
            color: var(--accent);
            padding-left: 12px;
        }

        .mobile-sidebar .mobile-login {
            margin-top: 30px;
            text-align: center;
        }

        .mobile-sidebar .sidebar-social {
            margin-top: auto;
            display: flex;
            gap: 14px;
            padding-bottom: 20px;
        }

        .mobile-sidebar .sidebar-social a {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.06);
            color: rgba(255, 255, 255, 0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .mobile-sidebar .sidebar-social a:hover {
            background: var(--accent);
            color: var(--white);
        }

        .sidebar-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            z-index: 1090;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.35s ease;
        }

        .sidebar-overlay.active {
            opacity: 1;
            pointer-events: all;
        }

        .navbar-toggler-custom {
            border: none;
            background: none;
            width: 40px;
            height: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 0;
        }

        .navbar-toggler-custom span {
            display: block;
            width: 24px;
            height: 2px;
            background: var(--white);
            border-radius: 2px;
            transition: var(--transition);
        }

        /* =========================================
           B. HERO SECTION (Clean Balanced Layout)
           ========================================= */
        .hero-section {
            position: relative;
            min-height: 80vh;
            display: flex;
            align-items: center;
            overflow: hidden;
            padding: 70px 0 90px;
        }

        .hero-bg {
            position: absolute;
            inset: 0;
            z-index: 0;
            overflow: hidden;
            background-color: #101216;
        }

        .hero-slide {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center center;
            opacity: 0;
            transform: scale(1.08);
            transition: opacity 1.8s ease-in-out, transform 7s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            will-change: opacity, transform;
            z-index: 0;
        }

        .hero-slide.active {
            opacity: 1;
            transform: scale(1);
            z-index: 1;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                160deg,
                rgba(14, 16, 20, 0.85) 0%,
                rgba(24, 28, 34, 0.72) 50%,
                rgba(10, 12, 16, 0.90) 100%
            );
            z-index: 2;
        }

        .hero-section .container {
            position: relative;
            z-index: 10;
        }

        .hero-content-left {
            max-width: 760px;
            color: #ffffff;
            padding: 0;
            margin-top: 0;
            text-align: left;
        }

        .hero-location-tag {
            display: inline-flex;
            align-items: center;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 12px;
        }

        .hero-location-tag .dot-gold {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #f59e0b;
            margin-right: 10px;
            box-shadow: 0 0 8px rgba(245, 158, 11, 0.6);
        }

        .hero-main-title {
            font-family: var(--font-batik-serif) !important;
            font-size: 46px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            line-height: 1.2;
            margin-bottom: 18px;
            font-feature-settings: "swsh" 1, "calt" 1, "liga" 1;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.45);
        }

        .hero-lead-text {
            font-family: var(--font-batik-serif) !important;
            font-size: 19px;
            color: rgba(255, 255, 255, 0.95);
            font-weight: 500;
            line-height: 1.8;
            letter-spacing: 0.5px;
            margin-bottom: 28px;
            max-width: 760px;
            text-shadow: 0 2px 12px rgba(0, 0, 0, 0.4);
            font-feature-settings: "swsh" 1, "calt" 1, "liga" 1;
        }

        .hero-tagline-accent {
            display: block;
            margin-top: 8px;
            font-family: var(--font-batik-serif), var(--font-accent), Georgia, serif !important;
            color: #fbbf24;
            font-style: italic;
            font-weight: 600;
            font-size: 1.12em;
            letter-spacing: 0.8px;
            text-shadow: 0 2px 14px rgba(0, 0, 0, 0.5);
            font-feature-settings: "swsh" 1, "calt" 1, "liga" 1;
        }

        /* BOTH BUTTONS ADOPT THE SLEEK GLASSMORPHISM STYLE THAT THE USER LOVES */
        .btn-hero-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 48px;
            padding: 0 34px;
            border-radius: 50px;
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            color: #ffffff !important;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            border: 1px solid rgba(251, 191, 36, 0.5);
            box-shadow: 0 6px 20px rgba(217, 119, 6, 0.38);
            transition: var(--transition);
            white-space: nowrap;
        }

        .btn-hero-primary:hover {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            border-color: rgba(251, 191, 36, 0.85);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(217, 119, 6, 0.5);
        }

        .btn-hero-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 48px;
            padding: 0 34px;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            color: #ffffff !important;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            border: 1.5px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            transition: var(--transition);
            white-space: nowrap;
        }

        .btn-hero-secondary:hover {
            background: rgba(255, 255, 255, 0.22);
            border-color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
        }



        .hero-scroll-indicator {
            position: absolute;
            bottom: 25px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 5;
            text-align: center;
            color: rgba(255, 255, 255, 0.45);
        }

        .hero-scroll-indicator .scroll-text {
            font-size: 11px;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 8px;
            display: block;
        }

        .hero-scroll-indicator .scroll-mouse {
            width: 26px;
            height: 42px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 14px;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding-top: 8px;
            margin: 0 auto;
        }

        /* Subtle architectural divider */
        .hairline-divider {
            height: 1px;
            background: rgba(0, 0, 0, 0.08);
        }

        /* =========================================
           C. TENTANG KAMI & BATIK MANES (RUMAH BATIK PALBATU DESIGN)
           ========================================= */
        /* =========================================
           C. TENTANG KAMI (CLEAN & PROFESSIONAL UI)
           ========================================= */
        section.about {
            padding: 85px 0 80px 0;
            background-color: #ffffff;
            position: relative;
        }

        section.about .container {
            position: relative;
            z-index: 1;
        }

        .about-section-header {
            text-align: center;
            margin-bottom: 45px;
        }

        .about-main-title {
            font-family: 'Plus Jakarta Sans', 'Montserrat', sans-serif !important;
            font-size: 28px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin: 0;
            line-height: 1.3;
        }

        .about-title-underline {
            width: 48px;
            height: 3px;
            background: var(--accent);
            border-radius: 2px;
            margin: 14px auto 0 auto;
        }

        /* Clean About Photo Showcase */
        .about-photo-wrapper {
            position: relative;
            width: 100%;
            max-width: 500px;
            margin: 0 auto;
            border-radius: 12px;
            overflow: hidden;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
        }

        .about-photo-wrapper img {
            width: 100%;
            height: auto;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            display: block;
        }

        /* Narrative Text Column */
        .about-text-clean {
            padding-left: 24px;
        }

        .about-text-clean p {
            font-size: 15.5px;
            font-weight: 400;
            line-height: 1.9;
            color: #334155;
            margin-bottom: 18px;
            text-align: justify;
        }

        .about-text-clean p:last-child {
            margin-bottom: 0;
        }

        .about-text-clean p strong {
            font-weight: 700;
            color: #0f172a;
        }

        @media (max-width: 991.98px) {
            section.about {
                padding: 60px 0;
            }
            .about-photo-wrapper {
                margin-bottom: 30px;
            }
            .about-text-clean {
                padding-left: 0;
            }
            .about-main-title {
                font-size: 24px;
            }
        }

        /* =========================================
           C1. BATIK MANES SHOWCASE (CLEAN & EDITORIAL)
           ========================================= */
        .batik-manes-section {
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            padding: 85px 0 75px 0;
            position: relative;
        }

        .batik-manes-section .container {
            position: relative;
            z-index: 2;
        }

        .batik-manes-section .section-subtitle-lead {
            max-width: 620px;
            font-size: 15px;
            line-height: 1.75;
            color: #64748b;
            text-align: center;
        }

        .motif-editorial-row {
            margin-bottom: 45px;
        }

        .motif-editorial-row:last-child {
            margin-bottom: 0;
        }

        .motif-visual-wrapper {
            position: relative;
            width: 100%;
            max-width: 480px;
            margin: 0 auto;
            border-radius: 12px;
            overflow: hidden;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
        }

        .motif-visual-wrapper img {
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            display: block;
        }

        .motif-content-box {
            padding: 0 24px;
        }

        .motif-item-title {
            font-family: 'Plus Jakarta Sans', 'Montserrat', sans-serif !important;
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.35;
            margin-bottom: 14px;
        }

        .motif-item-desc {
            font-size: 15px;
            font-weight: 400;
            line-height: 1.85;
            color: #334155;
            text-align: left;
            margin-bottom: 0;
        }

        .motif-item-desc strong {
            font-weight: 600;
            color: #0f172a;
        }

        @media (max-width: 991.98px) {
            .batik-manes-section {
                padding: 60px 0;
            }
            .motif-content-box {
                padding: 0;
                margin-top: 20px;
            }
            .motif-item-title {
                font-size: 19px;
            }
            .motif-editorial-row {
                margin-bottom: 35px;
            }
        }

        .motif-tab-btn {
            background: transparent;
            border: 1px solid transparent;
            padding: 8px 18px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            color: #4b5563;
            transition: all 0.25s ease;
            cursor: pointer;
            white-space: nowrap;
        }

        .motif-tab-btn .motif-tab-num {
            font-size: 11px;
            font-weight: 700;
            color: var(--accent);
            margin-right: 4px;
        }

        .motif-tab-btn:hover {
            color: #111827;
            background: rgba(0, 0, 0, 0.04);
        }

        .motif-tab-btn.active {
            background: #ffffff;
            color: #111827;
            border-color: var(--gray-300);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            font-weight: 700;
        }

        .motif-featured-img {
            width: 100%;
            max-width: 540px;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            transition: transform 0.4s ease;
        }

        .motif-featured-img:hover {
            transform: scale(1.02);
        }

        .motif-kicker {
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--accent);
            display: block;
            margin-bottom: 8px;
        }

        .motif-title-large {
            font-size: 26px;
            font-weight: 800;
            color: #191a20;
            line-height: 1.3;
        }

        .motif-desc-lead {
            font-size: 15px;
            color: #374151;
            line-height: 1.9;
            text-align: justify;
        }

        .motif-arrow-btn {
            background: #ffffff;
            border: 1px solid var(--gray-300);
            border-radius: 50px;
            padding: 7px 18px;
            font-size: 12.5px;
            font-weight: 600;
            color: #374151;
            transition: all 0.25s ease;
            cursor: pointer;
        }

        .motif-arrow-btn:hover {
            background: #f3f4f6;
            border-color: #9ca3af;
            color: #111827;
        }

        .feature-mini {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 14px;
        }

        .feature-mini-icon {
            width: 45px;
            height: 45px;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 16px;
        }

        .feature-mini-icon.orange { background: var(--primary-light); color: var(--primary); }
        .feature-mini-icon.pink { background: rgba(196, 97, 58, 0.1); color: var(--accent); }
        .feature-mini-icon.green { background: rgba(76, 175, 80, 0.1); color: #4caf50; }
        .feature-mini-icon.purple { background: rgba(26, 77, 62, 0.1); color: var(--primary); }

        .feature-mini span { font-size: 14px; font-weight: 500; color: var(--dark); }

        /* VISI MISI CARDS */
        .vm-card {
            border-radius: var(--radius-lg);
            padding: 35px;
            transition: var(--transition);
            height: 100%;
            border: none;
        }

        .vm-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }

        .vm-card.visi {
            background: var(--white);
            box-shadow: var(--shadow-card);
        }

        .vm-card.misi {
            background: var(--gray-100);
            box-shadow: none;
        }

        .vm-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 18px;
        }

        .vm-icon.orange {
            background: linear-gradient(135deg, var(--primary), var(--accent-warm));
            color: var(--white);
            box-shadow: 0 6px 20px rgba(26, 77, 62, 0.25);
        }

        .vm-icon.purple {
            background: linear-gradient(135deg, var(--accent), var(--accent-dark));
            color: var(--white);
            box-shadow: 0 6px 20px rgba(196, 97, 58, 0.25);
        }

        .vm-card h4 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .vm-card p, .vm-card li {
            font-size: 15px;
            color: var(--text-secondary);
            line-height: 1.7;
        }

        .vm-card ul { list-style: none; padding: 0; }

        .vm-card ul li {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 10px;
        }

        .vm-card ul li i {
            color: var(--primary);
            margin-top: 4px;
            flex-shrink: 0;
        }

        /* =========================================
           D. PRODUCTS (SWIPER)
           ========================================= */


        .swiper-nav-custom {
            display: flex;
            gap: 10px;
        }

        .swiper-nav-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: 2px solid rgba(255,255,255,0.3);
            background: var(--white);
            color: var(--dark);
            font-size: 22px;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 20;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }

        .swiper-nav-btn.btn-prev {
            left: -25px;
        }

        .swiper-nav-btn.btn-next {
            right: -25px;
        }

        @media (max-width: 991.98px) {
            .swiper-nav-btn.btn-prev { left: 5px; }
            .swiper-nav-btn.btn-next { right: 5px; }
        }

        .swiper-nav-btn:hover {
            background: var(--primary);
            border-color: var(--primary);
            color: var(--white);
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }

        /* Swiper pagination dots */
        .swiper-pagination-bullet {
            width: 10px;
            height: 10px;
            background: rgba(255, 255, 255, 0.4);
            opacity: 1;
        }

        .swiper-pagination-bullet-active {
            background: var(--white);
            width: 24px;
            border-radius: 5px;
        }

        /* Product Swiper & Equal-Height Card */
        .productSwiper .swiper-wrapper {
            align-items: stretch;
        }

        .productSwiper .swiper-slide {
            height: auto !important;
            display: flex;
        }

        .product-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-card);
            transition: var(--transition);
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .product-card:hover {
            box-shadow: var(--shadow-hover);
            transform: translateY(-6px);
        }

        .product-image-wrap {
            position: relative;
            overflow: hidden;
            aspect-ratio: 1 / 1;
            background: #ffffff;
            border-radius: var(--radius-lg) var(--radius-lg) 0 0;
            display: block;
            flex-shrink: 0;
        }

        .product-image-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 15%;
            display: block;
            transition: transform 0.5s ease;
        }

        .product-card:hover .product-image-wrap img {
            transform: scale(1.05);
        }

        /* =========================================
           D. PRODUCTS SECTION (Latar Gelap Motif Batik)
           ========================================= */
        .products-section {
            background-color: var(--dark-bg);
            background-image: linear-gradient(rgba(20, 30, 26, 0.82), rgba(20, 30, 26, 0.88)), url('/assets/batik_megamendung_bg.png');
            background-repeat: repeat;
            background-size: 360px auto;
            position: relative;
            overflow: hidden;
            color: var(--white);
        }

        .products-section .section-header-title {
            color: var(--white);
        }

        .product-info-box {
            background: #ffffff;
            padding: 18px 16px 16px;
            text-align: left;
            border-top: 1px solid rgba(0, 0, 0, 0.06);
            display: flex;
            flex-direction: column;
            flex: 1 1 auto;
        }

        .product-info-box h5 {
            font-size: 14px;
            font-weight: 600;
            margin: 0 0 10px 0;
            color: #1e2229;
            text-transform: none;
            letter-spacing: 0.2px;
            line-height: 1.45;
            min-height: 60px;
            display: block;
            overflow: visible;
        }

        .product-rating-price {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            margin-top: auto;
            padding-top: 10px;
        }

        .product-price-tag {
            font-size: 15px;
            font-weight: 700;
            color: #d97706;
            font-style: normal;
        }

        .btn-order-product {
            margin-top: 12px;
            font-size: 13px;
            letter-spacing: 0.3px;
            transition: var(--transition);
        }

        .btn-order-product:hover {
            opacity: 0.92;
            transform: translateY(-2px);
        }

        /* =========================================
           PESANAN MOTIF CUSTOM (SEDERHANA & BERSIH)
           ========================================= */
        .custom-order-simple {
            max-width: 760px;
            margin: 45px auto 0;
            padding: 36px 30px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 12px;
            text-align: center;
        }

        .custom-order-simple h3 {
            font-size: 21px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 12px;
        }

        .custom-order-simple p {
            font-size: 14.5px;
            color: rgba(255, 255, 255, 0.78);
            line-height: 1.7;
            max-width: 620px;
            margin: 0 auto 22px;
        }

        .btn-custom-order-wa {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--accent);
            color: #ffffff !important;
            font-size: 13.5px;
            font-weight: 600;
            padding: 11px 26px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            transition: opacity 0.2s ease;
        }

        .btn-custom-order-wa:hover {
            opacity: 0.9;
            color: #ffffff !important;
        }

        @media (max-width: 768px) {
            .custom-order-simple {
                padding: 26px 18px;
                margin-top: 30px;
            }
            .custom-order-simple h3 {
                font-size: 18px;
            }
            .custom-order-simple p {
                font-size: 13.5px;
            }
            .btn-custom-order-wa {
                width: 100%;
                font-size: 13px;
                padding: 11px 16px;
            }
        }

        .text-accent {
            color: var(--accent) !important;
        }

        .btn-lihat-kelas {
            background: var(--primary);
            color: var(--white);
            border: none;
            padding: 12px 28px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            transition: var(--transition);
        }

        .btn-lihat-kelas:hover {
            background: var(--primary-dark);
            color: var(--accent);
            transform: translateY(-2px);
        }

        .btn-tanya-kami {
            background: var(--accent);
            color: var(--white);
            border: none;
            padding: 12px 28px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            transition: var(--transition);
        }

        .btn-tanya-kami:hover {
            background: var(--accent-dark);
            color: var(--white);
            transform: translateY(-2px);
        }

        /* Workshop Photo Background Cards */
        .workshop-card-bg-1 {
            background: linear-gradient(135deg, rgba(20, 24, 30, 0.84) 0%, rgba(12, 14, 18, 0.90) 100%), url('/assets/activity_3.png');
            background-size: cover;
            background-position: center;
            border-radius: var(--radius-lg);
            padding: 38px 32px;
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
            transition: var(--transition);
        }

        .workshop-card-bg-2 {
            background: linear-gradient(135deg, rgba(20, 24, 30, 0.84) 0%, rgba(12, 14, 18, 0.90) 100%), url('/assets/workshop_event.png');
            background-size: cover;
            background-position: center;
            border-radius: var(--radius-lg);
            padding: 38px 32px;
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
            transition: var(--transition);
        }

        .workshop-card-bg-1 h3, .workshop-card-bg-2 h3 {
            color: #ffffff !important;
            font-weight: 700;
            font-size: 21px;
            letter-spacing: 0.8px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.6);
            margin-bottom: 12px;
        }

        .workshop-card-bg-1 p, .workshop-card-bg-2 p {
            color: rgba(255, 255, 255, 0.94) !important;
            font-size: 14.5px;
            line-height: 1.7;
        }

        .workshop-card-bg-1:hover, .workshop-card-bg-2:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.18);
        }

        /* =========================================
           H. EVENT & DOKUMENTASI (Clean & Professional Refined UI)
           ========================================= */
        .events-section {
            background-color: #fcfbfa;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='80' viewBox='0 0 160 80'%3E%3Cg fill='none' stroke='%231e2229' stroke-width='1.2' opacity='0.13'%3E%3Cpath d='M0 40 C40 10, 40 70, 80 40 C120 10, 120 70, 160 40'/%3E%3Cpath d='M0 52 C40 22, 40 82, 80 52 C120 22, 120 82, 160 52' stroke='%23d97706' stroke-width='1' opacity='0.22'/%3E%3C/g%3E%3C/svg%3E");
            background-repeat: repeat;
            background-size: 160px 80px;
            padding: 85px 0 90px;
            position: relative;
        }

        .event-card {
            background: #ffffff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.04);
            border: 1px solid var(--gray-200);
            transition: all 0.3s ease;
        }

        /* =========================================
           GALERI SECTION - CLEAN & PROFESSIONAL
           ========================================= */
        .gallery-section {
            position: relative;
            padding: 85px 0 80px 0;
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
        }

        .gallery-clean-card {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            background: #ffffff;
            height: 240px;
            aspect-ratio: 4 / 3;
            border: 1px solid #e2e8f0;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .gallery-clean-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
            border-color: #cbd5e1;
        }

        .gallery-clean-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.4s ease;
        }

        .gallery-clean-card:hover .gallery-clean-img {
            transform: scale(1.04);
        }

        .gallery-clean-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(15, 23, 42, 0.75) 0%, rgba(15, 23, 42, 0) 55%);
            display: flex;
            align-items: flex-end;
            justify-content: flex-start;
            padding: 14px 16px;
            pointer-events: none;
        }

        .gallery-clean-date {
            font-size: 13px;
            font-weight: 600;
            color: #ffffff;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.6);
            line-height: 1.3;
        }

        .gallery-modal-content {
            background: #090d16;
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7);
        }

        .gallery-modal-close {
            position: absolute;
            top: 15px;
            right: 15px;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(0, 0, 0, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
            transition: all 0.2s ease;
        }

        .gallery-modal-close:hover {
            background: rgba(239, 68, 68, 0.8);
            border-color: rgba(239, 68, 68, 1);
            color: #fff;
            transform: scale(1.05);
        }

        .gallery-modal-footer {
            padding: 14px 20px;
            background: rgba(15, 23, 42, 0.95);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .gallery-modal-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 13.5px;
            color: #cbd5e1;
        }

        /* =========================================
           FAQ ACCORDION (Luxury Charcoal & Sogan Gold Styling)
           ========================================= */
        .accordion-custom .accordion-item {
            border: 1px solid var(--gray-200) !important;
            border-radius: var(--radius-md) !important;
            overflow: hidden;
            background: #ffffff;
            transition: var(--transition);
        }

        .accordion-custom .accordion-button {
            padding: 20px 24px;
            font-size: 15.5px;
            font-weight: 700;
            color: var(--primary) !important;
            background: #ffffff !important;
            box-shadow: none !important;
            border: none;
            transition: var(--transition);
        }

        .accordion-custom .accordion-button:not(.collapsed) {
            background: rgba(217, 119, 6, 0.05) !important;
            color: var(--primary) !important;
            border-left: 4px solid var(--accent);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03) !important;
        }

        .accordion-custom .accordion-button::after {
            background-size: 16px;
            transition: transform 0.3s ease;
        }

        .faq-icon-wrap {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(217, 119, 6, 0.1);
            color: var(--accent);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 14px;
            flex-shrink: 0;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: var(--accent) !important;
            box-shadow: 0 0 0 4px rgba(217, 119, 6, 0.15) !important;
            background-color: #ffffff !important;
        }

        .accordion-custom .accordion-body {
            padding: 6px 20px 18px 20px;
            font-size: 14px;
            color: var(--text-secondary);
            line-height: 1.75;
        }

        .event-card {
            background: #ffffff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.04);
            border: 1px solid var(--gray-200);
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .event-card:hover {
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            border-color: var(--accent);
        }

        .event-img-wrap {
            position: relative;
            height: 270px;
            overflow: hidden;
            background: #f4f6f5;
        }

        .event-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        @media (min-width: 992px) {
            .event-col-right-staggered {
                padding-top: 60px;
            }
        }

        .event-year-badge {
            position: absolute;
            top: 14px;
            left: 14px;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(4px);
            color: #2d3330;
            padding: 5px 14px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid rgba(0, 0, 0, 0.06);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        .event-content-box {
            padding: 22px 24px;
            display: flex;
            gap: 22px;
            align-items: flex-start;
        }

        .event-date-col {
            text-align: center;
            min-width: 50px;
            padding-top: 2px;
        }

        .event-date-col .event-month {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1.2px;
            color: var(--accent);
            text-transform: uppercase;
            display: block;
            margin-bottom: 2px;
        }

        .event-date-col .event-day {
            font-size: 26px;
            font-weight: 600;
            color: #2d3330;
            line-height: 1;
        }

        .event-info-col h4 {
            font-size: 17.5px;
            font-weight: 600;
            color: #232825;
            margin-bottom: 6px;
            line-height: 1.4;
        }

        .event-info-col p {
            font-size: 14px;
            font-weight: 400;
            color: #5c625e;
            margin: 0;
            line-height: 1.6;
        }

        .activity-cta-box::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(230, 126, 34, 0.25) 0%, transparent 70%);
            pointer-events: none;
        }

        .video-box-container {
            position: relative;
            border-radius: var(--radius-md);
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }

        .video-box-container img {
            width: 100%;
            height: 320px;
            object-fit: cover;
        }

        .play-btn-circle {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.95);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.3);
            transition: var(--transition);
            cursor: pointer;
        }

        .play-btn-circle:hover {
            transform: translate(-50%, -50%) scale(1.1);
            background: var(--accent-warm);
            color: var(--white);
        }

        /* =========================================
           I. CONTACT & FOOTER
           ========================================= */
        .contact-section {
            background: #f4f6f5;
        }

        .contact-card-green {
            background: var(--primary);
            color: var(--white);
            border-radius: var(--radius-md);
            padding: 40px 30px;
        }

        .contact-card-green h5 {
            color: var(--white);
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .contact-card-green p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
        }

        .btn-kirim {
            width: 100%;
            background: var(--primary);
            color: var(--white);
            border: none;
            padding: 14px 36px;
            border-radius: var(--radius-sm);
            font-weight: 700;
            font-size: 14px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            transition: var(--transition);
        }

        .btn-kirim:hover {
            background: var(--primary-dark);
            color: var(--accent);
        }

        /* Interactive Full Width Map Section */
        .section-map-full {
            position: relative;
            width: 100%;
            background: #1e2229;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .map-overlay-badge {
            position: absolute;
            top: 20px;
            left: 30px;
            z-index: 10;
            background: rgba(30, 34, 41, 0.92);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 10px 18px;
            border-radius: 50px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }

        /* Custom Success Modal */
        .custom-modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.65);
            backdrop-filter: blur(5px);
            z-index: 2000;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .custom-modal-overlay.show {
            opacity: 1;
            pointer-events: all;
        }

        .custom-modal-box {
            background: #ffffff;
            border-radius: var(--radius-md);
            padding: 35px 30px;
            max-width: 440px;
            width: 90%;
            text-align: center;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
            transform: scale(0.9);
            transition: transform 0.3s ease;
        }

        .custom-modal-overlay.show .custom-modal-box {
            transform: scale(1);
        }

        .modal-icon-wrap {
            font-size: 48px;
            color: #10b981;
            margin-bottom: 15px;
        }

        /* Floating WhatsApp Button */
        .btn-wa-float {
            position: fixed;
            bottom: 25px;
            right: 25px;
            z-index: 999;
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: #25d366;
            color: #ffffff !important;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            box-shadow: 0 6px 20px rgba(37, 211, 102, 0.45);
            transition: var(--transition);
            text-decoration: none;
        }

        .btn-wa-float:hover {
            transform: scale(1.1) translateY(-3px);
            box-shadow: 0 8px 25px rgba(37, 211, 102, 0.6);
            color: #ffffff !important;
        }

        /* Footer */
        .main-footer {
            background: #0b0f19;
            color: rgba(255, 255, 255, 0.8);
            padding: 64px 0 34px;
            border-top: 1px solid rgba(255, 255, 255, 0.06);
        }

        .footer-logo-img {
            max-height: 52px;
            width: auto;
            display: inline-block;
        }

        .footer-logo-title {
            font-family: 'Plus Jakarta Sans', 'Montserrat', sans-serif !important;
            font-size: 20px;
            font-weight: 800;
            color: #ffffff !important;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .footer-social-icons {
            display: flex;
            gap: 12px;
            margin-bottom: 24px;
        }

        .footer-social-icons a {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            transition: var(--transition);
        }

        .footer-social-icons a:hover {
            background: var(--accent);
            border-color: var(--accent);
            color: var(--white);
            transform: translateY(-2px);
        }

        .footer-nav-links {
            display: flex;
            gap: 14px 24px;
            margin-bottom: 0;
            flex-wrap: wrap;
        }

        .footer-nav-links a {
            color: rgba(255, 255, 255, 0.78);
            font-size: 12.5px;
            font-weight: 600;
            letter-spacing: 1.3px;
            text-transform: uppercase;
        }

        .footer-nav-links a:hover {
            color: var(--accent-warm);
        }

        /* =========================================
           WIDGET STATISTIK KUNJUNGAN (Obsidian & Gold)
           ========================================= */
        .visitor-stat-card {
            width: 100%;
            max-width: 350px;
            background: linear-gradient(160deg, rgba(255, 255, 255, 0.04) 0%, rgba(255, 255, 255, 0.015) 100%);
            border: 1px solid rgba(255, 255, 255, 0.09);
            border-radius: 12px;
            padding: 22px 24px;
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.28);
            text-align: left;
        }

        .visitor-stat-title {
            font-family: 'Montserrat', 'Plus Jakarta Sans', sans-serif !important;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #ffffff !important;
            margin-bottom: 10px;
        }

        .visitor-stat-accent-line {
            width: 40px;
            height: 2px;
            background: linear-gradient(90deg, var(--accent), var(--accent-warm));
            border-radius: 2px;
            margin-bottom: 14px;
        }

        .visitor-stat-list {
            display: flex;
            flex-direction: column;
        }

        .visitor-stat-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13.5px;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        }

        .visitor-stat-label {
            font-weight: 400;
            color: rgba(255, 255, 255, 0.72);
        }

        .visitor-stat-value {
            font-family: 'Plus Jakarta Sans', 'Montserrat', sans-serif;
            font-weight: 700;
            color: #f8fafc;
            font-variant-numeric: tabular-nums;
            text-align: right;
            letter-spacing: 0.4px;
        }

        .visitor-stat-row-total {
            margin-top: 4px;
            padding: 12px 0 2px;
            border-bottom: none;
            border-top: 1px solid rgba(217, 119, 6, 0.35);
        }

        .visitor-stat-row-total .visitor-stat-label {
            font-weight: 700;
            color: #ffffff;
            font-size: 14px;
        }

        .visitor-stat-row-total .visitor-stat-value {
            font-weight: 800;
            color: var(--accent-warm);
            font-size: 16px;
        }

        @media (min-width: 992px) and (max-width: 1460px) {
            .visitor-stat-wrap {
                padding-right: 48px;
            }
        }

        @media (max-width: 767.98px) {
            .visitor-stat-card {
                padding: 20px 20px;
                max-width: 340px;
            }
            .visitor-stat-title {
                font-size: 13.5px;
                letter-spacing: 1.6px;
            }
            .visitor-stat-row {
                font-size: 13.5px;
            }
            .visitor-stat-row-total .visitor-stat-value {
                font-size: 15.5px;
            }
        }


        .video-frame-bar .dots {
            display: flex;
            gap: 6px;
        }

        .video-frame-bar .dots span {
            width: 11px;
            height: 11px;
            border-radius: 50%;
        }

        .video-frame-bar .dots span:nth-child(1) { background: #ff5f57; }
        .video-frame-bar .dots span:nth-child(2) { background: #ffbd2e; }
        .video-frame-bar .dots span:nth-child(3) { background: #28ca41; }

        .video-frame-bar .frame-title {
            color: rgba(255, 255, 255, 0.7);
            font-size: 13px;
            font-weight: 500;
            margin-left: 8px;
        }

        .video-embed-wrap {
            background: var(--dark-bg);
            border-radius: 0 0 var(--radius-lg) var(--radius-lg);
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
        }

        .video-embed-wrap .ratio { border-radius: 0 0 var(--radius-lg) var(--radius-lg); }

        /* Laptop frame style */
        .laptop-base {
            width: 50%;
            height: 18px;
            margin: 0 auto;
            background: linear-gradient(180deg, #ccc, #aaa);
            border-radius: 0 0 8px 8px;
        }

        /* =========================================
           I. FEEDBACK FORM
           ========================================= */
        .spinner {
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top: 3px solid var(--white);
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        /* Static Clean Presentation (Tanpa Animasi Scroll) */
        .reveal,
        .js .reveal,
        .js .reveal.visible {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }

        /* =========================================
           BATIK MANES (ULTRA CLEAN 2-COLUMN EDITORIAL)
           ========================================= */
        .batik-manes-section {
            background-color: #fafbfc;
            border-top: 1px solid var(--gray-200);
            border-bottom: 1px solid var(--gray-200);
            position: relative;
        }

        .motif-editorial-card {
            background: #ffffff;
            border: 1px solid var(--gray-200);
            border-radius: 20px;
            padding: 30px;
            height: 100%;
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            transition: transform 0.35s cubic-bezier(0.25, 0.8, 0.25, 1), box-shadow 0.35s ease, border-color 0.35s ease;
        }

        .motif-editorial-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.08);
            border-color: rgba(217, 119, 6, 0.35);
        }

        .motif-editorial-img-wrap {
            position: relative;
            width: 100%;
            aspect-ratio: 16 / 10;
            border-radius: 14px;
            overflow: hidden;
            background: #1e2229;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        .motif-editorial-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .motif-editorial-card:hover .motif-editorial-img-wrap img {
            transform: scale(1.04);
        }

        .motif-editorial-body {
            padding-top: 24px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .motif-editorial-title {
            font-size: 21px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 12px;
            line-height: 1.35;
            letter-spacing: -0.2px;
        }

        .motif-editorial-desc {
            font-size: 14.5px;
            color: var(--text-secondary);
            line-height: 1.8;
            text-align: left;
        }

        /* =========================================
           GALERI SECTION - CLEAN & PROFESSIONAL
           ========================================= */
        .gallery-section {
            position: relative;
            padding: 85px 0 80px 0;
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
        }

        .gallery-clean-card {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            background: #ffffff;
            height: 220px;
            aspect-ratio: 4 / 3;
            border: 1px solid #e2e8f0;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .gallery-clean-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
            border-color: #cbd5e1;
        }

        .gallery-clean-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .gallery-clean-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(15, 23, 42, 0.7) 0%, transparent 60%);
            display: flex;
            align-items: flex-end;
            justify-content: flex-end;
            padding: 10px 12px;
        }

        .gallery-clean-date {
            background: rgba(15, 23, 42, 0.85);
            color: #ffffff;
            font-size: 11px;
            font-weight: 500;
            padding: 3px 10px;
            border-radius: 4px;
            letter-spacing: 0.3px;
        }

        .gallery-modal-content {
            background: #090d16;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 20px;
            box-shadow: 0 25px 60px -10px rgba(0, 0, 0, 0.85);
            overflow: hidden;
        }

        .gallery-modal-close {
            position: absolute;
            top: 14px;
            right: 14px;
            z-index: 10;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(12px);
            color: #ffffff;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .gallery-modal-close:hover {
            background: rgba(255, 255, 255, 0.3);
            color: #ffffff;
            transform: scale(1.08);
        }

        .gallery-modal-footer {
            background: #090d16;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding: 12px 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .gallery-modal-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            padding: 4px 14px;
            border-radius: 50px;
            font-size: 11px;
            color: #cbd5e1;
        }

        /* =========================================
           RESPONSIVE OVERRIDES (TABLET & MOBILE)
           ========================================= */

        /* ---- TABLET (≤991.98px) ---- */
        @media (max-width: 991.98px) {
            html, body {
                width: 100vw !important;
                max-width: 100% !important;
                overflow-x: hidden !important;
            }

            section {
                overflow-x: hidden !important;
                max-width: 100% !important;
            }

            .section-padding { padding: 60px 0 !important; }

            /* Hero */
            .hero-section { min-height: auto !important; padding: 60px 0 70px !important; }
            .hero-main-title { font-size: 32px !important; }
            .hero-lead-text { font-size: 16px !important; max-width: 100% !important; }
            .hero-content-left { max-width: 100% !important; }

            /* Section Headers */
            .section-header-title { font-size: 26px !important; }
            .about-main-title { font-size: 24px !important; }

            /* Navbar */
            .main-navbar { height: 66px !important; }
            .navbar-brand-logo { height: 42px !important; max-height: 42px !important; }

            /* Batik Manes */
            .batik-manes-section { padding: 60px 0 !important; }
            .motif-content-box { padding: 0 !important; margin-top: 18px !important; }
            .motif-item-title { font-size: 20px !important; }

            /* Workshop */
            .workshop-card-bg-1, .workshop-card-bg-2 { padding: 28px 22px !important; }
            .workshop-card-bg-1 h3, .workshop-card-bg-2 h3 { font-size: 19px !important; }

            /* Events */
            .events-section { padding: 60px 0 !important; }
            .event-col-right-staggered { padding-top: 0 !important; }
            .event-img-wrap { height: 220px !important; }

            /* Gallery */
            .gallery-section { padding: 60px 0 !important; }
            .gallery-clean-card { height: 180px !important; }

            /* Swiper navigation buttons */
            .swiper-nav-btn { display: none !important; }

            /* Footer */
            .main-footer { padding: 50px 0 84px !important; }
            .footer-nav-links { gap: 16px !important; }
        }

        /* ---- MOBILE (≤767.98px) ---- */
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

            section {
                padding: 45px 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                overflow-x: hidden !important;
            }

            .section-padding { padding: 45px 0 !important; }

            /* Topbar */
            .topbar-header { display: none !important; }

            /* Navbar */
            .main-navbar {
                height: 58px !important;
                padding: 0 !important;
            }
            .main-navbar.scrolled {
                height: 54px !important;
            }
            .navbar-brand-logo {
                height: 36px !important;
                max-height: 36px !important;
            }

            /* Mobile Sidebar */
            .mobile-sidebar {
                width: 290px !important;
                max-width: 82vw !important;
                padding: 20px 22px !important;
            }
            .mobile-sidebar .mobile-nav a {
                font-size: 15px !important;
                padding: 12px 0 !important;
                letter-spacing: 1px !important;
            }

            /* Hero */
            .hero-section {
                min-height: auto !important;
                padding: 40px 0 50px 0 !important;
            }
            .hero-content-left {
                width: 100% !important;
                max-width: 100% !important;
                padding: 0 !important;
            }
            .hero-location-tag {
                font-size: 10px !important;
                letter-spacing: 1.5px !important;
                margin-bottom: 10px !important;
                flex-wrap: wrap !important;
            }
            .hero-main-title {
                font-size: 24px !important;
                line-height: 1.25 !important;
                letter-spacing: 0 !important;
                margin-bottom: 14px !important;
                word-wrap: break-word !important;
                word-break: break-word !important;
            }
            .hero-lead-text {
                font-size: 14px !important;
                line-height: 1.65 !important;
                margin-bottom: 22px !important;
            }
            .hero-tagline-accent {
                font-size: 0.95em !important;
                display: block !important;
                margin-top: 6px !important;
            }
            .btn-hero-primary, .btn-hero-secondary {
                width: 100% !important;
                height: 44px !important;
                padding: 0 16px !important;
                font-size: 12px !important;
                letter-spacing: 0.5px !important;
                justify-content: center !important;
                text-align: center !important;
                margin-left: 0 !important;
                margin-bottom: 8px !important;
            }
            .hero-scroll-indicator { display: none !important; }

            /* Section Headers */
            .section-header-title, .about-main-title {
                font-size: 20px !important;
                letter-spacing: 0.5px !important;
                line-height: 1.3 !important;
            }
            .about-section-header { margin-bottom: 28px !important; }
            .about-title-underline { margin: 10px auto 0 auto !important; }

            /* About Section */
            section.about { padding: 45px 0 !important; }
            .about-photo-wrapper { max-width: 100% !important; margin-bottom: 22px !important; }
            .about-text-clean { padding-left: 0 !important; }
            .about-text-clean p { font-size: 13.5px !important; line-height: 1.75 !important; text-align: left !important; }

            /* Batik Manes Showcase */
            .batik-manes-section { padding: 45px 0 !important; }
            .batik-manes-section .section-subtitle-lead { font-size: 13.5px !important; padding: 0 5px !important; }
            .motif-editorial-row { margin-bottom: 28px !important; }
            .motif-visual-wrapper { max-width: 100% !important; }
            .motif-content-box { padding: 0 !important; margin-top: 14px !important; }
            .motif-item-title { font-size: 18px !important; margin-bottom: 8px !important; }
            .motif-item-desc { font-size: 13.5px !important; line-height: 1.7 !important; }

            /* Products Carousel */
            .products-section { padding: 45px 0 !important; }
            .swiper-nav-btn { display: none !important; }
            .product-card {
                border-radius: 14px !important;
                display: flex !important;
                flex-direction: column !important;
                height: 100% !important;
            }
            .product-image-wrap { aspect-ratio: 1 / 1 !important; padding: 0 !important; }
            .product-info-box {
                padding: 14px 12px !important;
                display: flex !important;
                flex-direction: column !important;
                flex: 1 1 auto !important;
            }
            .product-info-box h5 {
                font-size: 13px !important;
                min-height: 50px !important;
                height: auto !important;
                margin-bottom: 6px !important;
                display: block !important;
                overflow: visible !important;
            }
            .product-rating-price { margin-top: auto !important; padding-top: 6px !important; }
            .product-price-tag { font-size: 14px !important; }
            .btn-order-product { font-size: 12px !important; padding: 8px 12px !important; margin-top: 10px !important; }

            /* Custom Order Banner Responsive */
            .custom-order-box {
                padding: 30px 20px !important;
                border-radius: 16px !important;
                margin-top: 36px !important;
            }
            .custom-order-title { font-size: 20px !important; }
            .custom-order-desc { font-size: 13.5px !important; }
            .custom-order-meta { font-size: 12px !important; }
            .custom-order-price-line { font-size: 13px !important; margin-bottom: 18px !important; }
            .btn-custom-consult { width: 100% !important; text-align: center !important; font-size: 12px !important; padding: 12px 18px !important; }

            /* Workshop & Partnership */
            .workshop-card-bg-1, .workshop-card-bg-2 {
                padding: 22px 18px !important;
                border-radius: 16px !important;
                margin-bottom: 18px !important;
            }
            .workshop-card-bg-1 h3, .workshop-card-bg-2 h3 {
                font-size: 17px !important;
                line-height: 1.3 !important;
            }
            .workshop-card-bg-1 p, .workshop-card-bg-2 p {
                font-size: 13px !important;
                line-height: 1.6 !important;
                margin-bottom: 18px !important;
            }
            .btn-lihat-kelas, .btn-tanya-kami {
                width: 100% !important;
                text-align: center !important;
                padding: 10px 16px !important;
                font-size: 12px !important;
                display: block !important;
            }

            /* Accordion Visi Misi */
            #accordionVisiMisi .accordion-button {
                font-size: 14.5px !important;
                padding: 12px 0 !important;
            }
            #accordionVisiMisi .accordion-body {
                font-size: 13px !important;
                padding: 8px 0 14px 0 !important;
                line-height: 1.65 !important;
            }

            /* Events */
            .events-section { padding: 45px 0 50px 0 !important; }
            .event-card { border-radius: 12px !important; margin-bottom: 18px !important; }
            .event-img-wrap { height: 180px !important; }
            .event-content-box {
                padding: 14px 14px !important;
                gap: 12px !important;
                flex-direction: column !important;
            }
            .event-date-col {
                display: flex !important;
                align-items: baseline !important;
                gap: 6px !important;
                min-width: auto !important;
                text-align: left !important;
                padding-top: 0 !important;
            }
            .event-date-col .event-day { font-size: 20px !important; line-height: 1 !important; }
            .event-date-col .event-month { font-size: 11px !important; margin-bottom: 0 !important; }
            .event-info-col h4 { font-size: 15px !important; line-height: 1.35 !important; }
            .event-info-col p { font-size: 12.5px !important; line-height: 1.6 !important; }

            /* Gallery Grid — Neat 2 columns on mobile */
            .gallery-section { padding: 45px 0 !important; }
            #galleryGrid {
                margin-left: -5px !important;
                margin-right: -5px !important;
            }
            #galleryGrid > [class*="col-"] {
                width: 50% !important;
                max-width: 50% !important;
                flex: 0 0 50% !important;
                padding-left: 5px !important;
                padding-right: 5px !important;
                margin-bottom: 10px !important;
            }
            .gallery-clean-card {
                height: 140px !important;
                border-radius: 8px !important;
            }
            .gallery-clean-date {
                font-size: 9.5px !important;
                padding: 2px 6px !important;
            }

            /* Contact Form & FAQ */
            #contact .p-md-5 { padding: 20px 16px !important; }
            #contact h3 { font-size: 18px !important; }
            .form-control {
                font-size: 14px !important;
                padding: 10px 12px !important;
            }
            .btn-kirim {
                padding: 12px 18px !important;
                font-size: 13px !important;
                letter-spacing: 1px !important;
            }

            /* FAQ Accordion */
            .accordion-custom .accordion-button {
                padding: 14px 16px !important;
                font-size: 13.5px !important;
            }
            .accordion-custom .accordion-body {
                padding: 4px 14px 14px 14px !important;
                font-size: 12.5px !important;
            }
            .faq-icon-wrap {
                width: 28px !important;
                height: 28px !important;
                font-size: 11px !important;
                margin-right: 8px !important;
            }

            /* Footer */
            .main-footer { padding: 44px 0 88px 0 !important; }
            .footer-logo-title { font-size: 17px !important; margin-bottom: 6px !important; }
            .footer-social-icons { gap: 10px !important; margin-bottom: 20px !important; }
            .footer-social-icons a { width: 36px !important; height: 36px !important; font-size: 14px !important; }
            .footer-nav-links { gap: 10px 16px !important; margin-bottom: 22px !important; }
            .footer-nav-links a { font-size: 11px !important; letter-spacing: 0.8px !important; }

            /* Floating WhatsApp Button */
            .btn-wa-float {
                width: 48px !important;
                height: 48px !important;
                font-size: 24px !important;
                bottom: 16px !important;
                right: 16px !important;
            }

            /* Map */
            .section-map-full iframe { height: 260px !important; }
            .map-overlay-badge {
                top: 10px !important;
                left: 10px !important;
                padding: 6px 12px !important;
                font-size: 11px !important;
            }
        }

        /* ---- SMALL MOBILE (≤380px) ---- */
        @media (max-width: 380px) {
            .hero-main-title { font-size: 21px !important; }
            .hero-lead-text { font-size: 13px !important; }
            .section-header-title, .about-main-title { font-size: 18px !important; }
            .gallery-clean-card { height: 120px !important; }
            .event-img-wrap { height: 150px !important; }
        }

    </style>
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
    <nav class="navbar navbar-expand-lg main-navbar" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand" href="#home" aria-label="Rumah Batik Bintan">
                <img src="/assets/logo_rbb_cropped.png" alt="Rumah Batik Bintan" class="navbar-brand-logo">
                <div class="brand-text-block d-none d-xl-flex">
                    <span class="brand-text-title">Rumah Batik Bintan</span>
                    <span class="brand-text-sub">Eduwisata & Batik Tulis</span>
                </div>
            </a>

            <div class="d-none d-lg-flex align-items-center ms-auto desktop-nav-menu">
                <a href="#home" class="nav-link-custom">Beranda</a>
                <a href="#profile" class="nav-link-custom">Tentang Kami</a>
                <a href="#batik-manes" class="nav-link-custom">Batik Manes</a>
                <a href="#shop" class="nav-link-custom">Produk</a>
                <a href="#workshop" class="nav-link-custom">Workshop</a>
                <a href="#events" class="nav-link-custom">Aktivitas</a>
                <a href="#gallery" class="nav-link-custom">Galeri</a>
                <a href="#faq" class="nav-link-custom">FAQ</a>
                <a href="#contact" class="nav-link-custom">Kontak</a>
                <button type="button" class="nav-cta-btn border-0" onclick="bookWorkshop('Batik Experience (Kelas Membatik 2 Jam)')">
                    {{ $content['nav_cta_btn'] ?? 'Reservasi Workshop' }}
                </button>
            </div>

            <button class="navbar-toggler-custom d-lg-none" id="sidebarToggle" aria-label="Menu">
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
        <nav class="mobile-nav">
            <a href="#home" class="sidebar-link">Beranda</a>
            <a href="#profile" class="sidebar-link">Tentang Kami</a>
            <a href="#batik-manes" class="sidebar-link">Batik Manes</a>
            <a href="#shop" class="sidebar-link">Produk</a>
            <a href="#workshop" class="sidebar-link">Workshop</a>
            <a href="#events" class="sidebar-link">Aktivitas</a>
            <a href="#gallery" class="sidebar-link">Galeri</a>
            <a href="#faq" class="sidebar-link">FAQ</a>
            <a href="#contact" class="sidebar-link">Kontak</a>
        </nav>
        <div class="mobile-login mt-3">
            <button type="button" class="nav-cta-btn w-100 justify-content-center py-2.5 border-0" onclick="bookWorkshop('Batik Experience (Kelas Membatik 2 Jam)')">
                {{ $content['nav_cta_btn'] ?? 'Reservasi Workshop' }}
            </button>
        </div>
        <div class="sidebar-social mt-3 pt-3 border-top border-secondary border-opacity-25">
            <a href="{{ $content['instagram_url'] ?? 'https://instagram.com' }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="https://wa.me/{{ $cleanWa }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
            <a href="{{ $content['youtube_url'] ?? 'https://youtube.com' }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
        </div>
    </div>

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
                    <button type="button" class="btn-hero-primary border-0" onclick="bookWorkshop('Batik Experience (Kelas Membatik 2 Jam)')">
                        {{ $content['hero_cta_primary'] ?? 'Reservasi Workshop Membatik' }}
                    </button>
                    <a href="#batik-manes" class="btn-hero-secondary">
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
                            <a href="#batik-manes" class="d-inline-block text-decoration-none fw-bold" style="color: var(--primary); font-size: 12.5px; letter-spacing: 1.5px; text-transform: uppercase; border-bottom: 1.5px solid var(--accent); padding-bottom: 3px;">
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

            <div class="motifs-showcase-list">
                @foreach($motifs as $index => $motif)
                <div class="row align-items-center motif-editorial-row">
                    <div class="col-lg-6 {{ $loop->even ? 'order-lg-2' : 'order-lg-1' }} mb-4 mb-lg-0">
                        <div class="motif-visual-wrapper">
                            <img src="{{ $motif['image'] }}" alt="{{ $motif['name'] }}" loading="lazy">
                        </div>
                    </div>
                    <div class="col-lg-6 {{ $loop->even ? 'order-lg-1' : 'order-lg-2' }}">
                        <div class="motif-content-box">
                            <h3 class="motif-item-title">{{ $motif['name'] }}</h3>
                            <p class="motif-item-desc">
                                {!! $motif['philosophy'] !!}
                            </p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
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
    <section id="workshop" class="section-padding" style="background: linear-gradient(rgba(247,243,238,0.92), rgba(247,243,238,0.88)), url('{{ $content['media_workshop_bg'] ?? '/assets/activity_3.png' }}'); background-size: cover; background-position: center;">
        <div class="container">
            <div class="row g-5">
                <!-- Left Column: Workshop & Partnership Cards -->
                <div class="col-lg-6 reveal">
                    <!-- Card 1: Batik Experience 2 Jam -->
                    <div class="workshop-card-bg-1 mb-4" style="background: linear-gradient(135deg, rgba(20, 24, 30, 0.84) 0%, rgba(12, 14, 18, 0.90) 100%), url('{{ asset($content['media_workshop_bg_1'] ?? '/assets/activity_3.png') }}'); background-size: cover; background-position: center;">
                        <p class="text-uppercase fw-semibold mb-2" style="font-size: 11px; letter-spacing: 2px; color: var(--accent-warm);">{{ $content['workshop_card_badge'] ?? 'WORKSHOP EDUKASI BATIK KHAS BINTAN' }}</p>
                        <h3 class="fw-bold mb-2" style="letter-spacing: 1px; text-transform: uppercase; font-size: 22px; text-shadow: 0 2px 8px rgba(0,0,0,0.5);">{{ $content['workshop_card_title'] ?? 'PENGALAMAN MEMBATIK (BATIK WORKSHOP)' }}</h3>
                        <p style="color: rgba(255,255,255,0.92); font-size: 14px;" class="mb-3">
                            {{ $content['workshop_card_desc'] ?? 'Rasakan pengalaman membatik secara langsung bersama perajin Rumah Batik Bintan. Belajar mengenal batik, membuat pola, menggunakan canting, mengenal proses pewarnaan, dan menghasilkan karya yang dapat Anda bawa pulang.' }}
                        </p>
                        <div class="p-3 rounded-3 mb-3" style="background: rgba(255,255,255,0.08); border-left: 3px solid var(--accent-warm);">
                            <div class="fw-bold text-warning small mb-1" style="letter-spacing: 0.5px;">ALUR KEGIATAN:</div>
                            <div class="text-white small mb-1 fw-semibold">Belajar → Mencanting → Pewarnaan → Bawa Pulang</div>
                            <div class="text-white-50 small">Durasi ±2 Jam | Praktik Langsung | Perajin Lokal</div>
                            <div class="text-white-50 mt-1 small" style="font-style: italic;">Cocok untuk wisatawan, keluarga, sekolah, komunitas, dan kelompok.</div>
                        </div>
                        <button type="button" class="btn-lihat-kelas border-0" onclick="bookWorkshop('Batik Experience (Kelas Membatik 2 Jam)')">DAFTAR WORKSHOP SEKARANG</button>
                    </div>

                    <!-- Card 2: Kemitraan & Kerjasama -->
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
                                    'answer' => 'Program workshop standar berlangsung sekitar 1,5 hingga 2 jam. Jadwal dirancang santai, nyaman, dan fleksibel baik untuk wisatawan perorangan, keluarga, maupun rombongan.'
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
                <button type="button" class="btn btn-sm rounded-pill px-4 py-2 fw-bold text-white" onclick="bookWorkshop('Batik Experience (Kelas Membatik 2 Jam)')" style="background: var(--accent); border: none; font-size: 12.5px; letter-spacing: 1px;">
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
            <button type="button" class="btn border-0 px-5 py-3 rounded-pill fw-bold" onclick="bookWorkshop('Batik Experience (Kelas Membatik 2 Jam)')" style="font-size: 12.5px; letter-spacing: 1.5px; background: var(--accent); color: #fff; text-transform: uppercase;">
                RESERVASI PENGALAMAN MEMBATIK
            </button>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- FOOTER (Clean & Professional)                -->
    <!-- ============================================ -->
    <footer class="main-footer">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-center justify-content-between">
                <!-- Kolom Kiri: Identitas, Navigasi & Sosial Media -->
                <div class="col-lg-7 text-center text-lg-start">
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
                        <a href="#home">Beranda</a>
                        <a href="#profile">Tentang Kami</a>
                        <a href="#batik-manes">Batik Manes</a>
                        <a href="#shop">Produk</a>
                        <a href="#workshop">Workshop</a>
                        <a href="#events">Aktivitas</a>
                        <a href="#gallery">Galeri</a>
                        <a href="#faq">FAQ</a>
                        <a href="#contact">Kontak</a>
                    </div>
                </div>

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
            </div>

            <div class="pt-4 mt-5 border-top border-white border-opacity-10 text-center">
                <p class="mb-0 text-white-50 small">
                    &copy; {{ date('Y') }} Rumah Batik Bintan. Seluruh hak cipta dilindungi.
                </p>
            </div>
        </div>
    </footer>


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
        // 2. SMOOTH SCROLL
        // ===========================
        document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
            anchor.addEventListener('click', function (e) {
                var targetId = this.getAttribute('href');
                if (targetId === '#') return;
                var target = document.querySelector(targetId);
                if (target) {
                    e.preventDefault();
                    var offset = document.getElementById('mainNavbar').offsetHeight;
                    var top = target.getBoundingClientRect().top + window.pageYOffset - offset;
                    window.scrollTo({ top: top, behavior: 'smooth' });
                }
            });
        });

        // ===========================
        // 3. NAVBAR SCROLL EFFECT
        // ===========================
        var navbar = document.getElementById('mainNavbar');
        var headerWrap = document.getElementById('headerWrap');
        window.addEventListener('scroll', function () {
            if (window.pageYOffset > 80) {
                navbar.classList.add('scrolled');
                if (headerWrap) headerWrap.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
                if (headerWrap) headerWrap.classList.remove('scrolled');
            }
        }, { passive: true });

        // ===========================
        // 4. MOBILE SIDEBAR
        // ===========================
        var sidebar = document.getElementById('mobileSidebar');
        var overlay = document.getElementById('sidebarOverlay');
        var toggleBtn = document.getElementById('sidebarToggle');
        var closeBtn = document.getElementById('sidebarClose');
        var sidebarLinks = document.querySelectorAll('.sidebar-link');

        function openSidebar() {
            sidebar.classList.add('open');
            sidebar.setAttribute('aria-hidden', 'false');
            overlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeSidebar() {
            sidebar.classList.remove('open');
            sidebar.setAttribute('aria-hidden', 'true');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        toggleBtn.addEventListener('click', openSidebar);
        closeBtn.addEventListener('click', closeSidebar);
        overlay.addEventListener('click', closeSidebar);

        sidebarLinks.forEach(function (link) {
            link.addEventListener('click', closeSidebar);
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeSidebar();
        });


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

        window.bookWorkshop = function(workshopName) {
            if (document.getElementById('ws_package')) {
                document.getElementById('ws_package').value = workshopName || "Batik Experience (Kelas Membatik 2 Jam)";
            }
            if (document.getElementById('ws_date')) {
                document.getElementById('ws_date').min = new Date().toISOString().split('T')[0];
            }
            var modalEl = document.getElementById('workshopBookingModal');
            if (modalEl && typeof bootstrap !== 'undefined') {
                var modal = new bootstrap.Modal(modalEl);
                modal.show();
            } else {
                var textMsg = encodeURIComponent("Halo Rumah Batik Bintan, saya ingin mendaftar paket " + (workshopName || "Batik Experience (Kelas Membatik 2 Jam)") + ". Mohon info jadwal & reservasi tempat.");
                window.open("https://wa.me/" + officialWaNumber + "?text=" + textMsg, "_blank");
            }
        };

        window.handleWorkshopSubmit = function(e) {
            e.preventDefault();
            var name = document.getElementById('ws_name').value.trim();
            var phone = document.getElementById('ws_phone').value.trim();
            var date = document.getElementById('ws_date').value;
            var participants = document.getElementById('ws_participants').value;
            var pkg = document.getElementById('ws_package').value;
            var submitBtn = e.target.querySelector('button[type="submit"]');

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Memproses Reservasi...';
            }

            fetch('/api/reservation', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    name: name,
                    phone: phone,
                    date: date,
                    participants: parseInt(participants, 10),
                    package: pkg
                })
            })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = 'Kirim Pendaftaran via WhatsApp';
                }

                if (data.status === 'success') {
                    var code = (data.reservation && data.reservation.code) ? data.reservation.code : 'RES-' + Date.now();
                    var textMsg = encodeURIComponent("Halo Rumah Batik Bintan, saya mendaftar workshop (" + code + ").\n\n• Paket: " + pkg + "\n• Nama: " + name + "\n• No WA: " + phone + "\n• Tanggal Datang: " + date + "\n• Jumlah Peserta: " + participants + " orang.\n\nMohon konfirmasi ketersediaan jadwal & reservasi tempat.");

                    var modalEl = document.getElementById('workshopBookingModal');
                    if (modalEl && typeof bootstrap !== 'undefined') {
                        var modal = bootstrap.Modal.getInstance(modalEl);
                        if (modal) modal.hide();
                    }

                    window.open("https://wa.me/" + officialWaNumber + "?text=" + textMsg, "_blank");
                    e.target.reset();
                } else {
                    alert(data.message || 'Gagal menyimpan reservasi.');
                }
            })
            .catch(function () {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = 'Kirim Pendaftaran via WhatsApp';
                }
                var textMsg = encodeURIComponent("Halo Rumah Batik Bintan, saya mendaftar workshop " + pkg + ".\n\n• Nama: " + name + "\n• No WA: " + phone + "\n• Tanggal Datang: " + date + "\n• Peserta: " + participants + " orang.\n\nMohon konfirmasi reservasi tempat.");
                window.open("https://wa.me/" + officialWaNumber + "?text=" + textMsg, "_blank");
            });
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

    <!-- Modal Form Pendaftaran Workshop -->
    <div class="modal fade" id="workshopBookingModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0">
                    <div>
                        <p class="text-uppercase fw-bold text-muted mb-1" style="font-size: 11px; letter-spacing: 1.5px;">BATIK EXPERIENCE (±2 JAM)</p>
                        <h5 class="modal-title fw-bold text-dark">Form Pendaftaran Workshop</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="workshopFormSubmit" onsubmit="handleWorkshopSubmit(event)">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nama Lengkap Peserta / Rombongan *</label>
                            <input type="text" id="ws_name" class="form-control" placeholder="Contoh: Ibu Siti Rahmawati" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nomor WhatsApp Aktif *</label>
                            <input type="text" id="ws_phone" class="form-control" placeholder="Contoh: 081234567890" required>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Rencana Tanggal Datang *</label>
                                <input type="date" id="ws_date" class="form-control" min="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Jumlah Peserta *</label>
                                <input type="number" id="ws_participants" class="form-control" value="2" min="1" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Pilihan Paket Workshop</label>
                            <select id="ws_package" class="form-select">
                                <option value="Batik Experience (Kelas Membatik 2 Jam)">Batik Experience (Kelas Membatik 2 Jam)</option>
                                <option value="Kelas Membatik Inklusif & Komunitas">Kelas Membatik Inklusif & Komunitas</option>
                                <option value="Workshop Private / Rombongan Perusahaan">Workshop Private / Rombongan Perusahaan</option>
                            </select>
                        </div>
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn py-2 text-white fw-bold rounded-pill" style="background: var(--accent);">
                                Kirim Pendaftaran via WhatsApp
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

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
