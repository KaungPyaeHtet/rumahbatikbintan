<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

        /* Topbar Header */
        .topbar-header {
            background: var(--primary-dark);
            color: rgba(255, 255, 255, 0.8);
            font-size: 13px;
            padding: 7px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            position: relative;
            z-index: 1060;
        }

        .topbar-header a {
            color: rgba(255, 255, 255, 0.8);
            margin-left: 14px;
            font-size: 13px;
            transition: var(--transition);
        }

        .topbar-header a:hover {
            color: var(--accent);
        }

        .topbar-login-link {
            font-weight: 500;
            padding-left: 12px;
            border-left: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Header Fixed Wrapper — makes topbar+navbar sticky */
        .header-fixed-wrap {
            position: sticky;
            top: 0;
            z-index: 1050;
            transition: transform 0.35s ease;
        }

        .header-fixed-wrap.scrolled .topbar-header {
            display: none;
        }

        /* Navigation Header */
        .main-navbar {
            height: 76px;
            background: var(--primary);
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            transition: var(--transition);
            z-index: 1050;
            position: relative;
        }

        .main-navbar.scrolled {
            height: 68px;
            background: var(--primary-dark);
            box-shadow: 0 4px 25px rgba(0, 0, 0, 0.3);
        }

        .main-navbar .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: nowrap;
            gap: 12px;
        }

        .navbar-brand {
            display: inline-flex;
            align-items: center;
            flex-shrink: 0;
            padding: 0;
            margin: 0;
            text-decoration: none;
        }

        .navbar-brand-logo {
            height: 48px;
            width: auto;
            max-height: 48px;
            object-fit: contain;
            display: block;
            margin-right: 0;
            filter: drop-shadow(0 2px 6px rgba(0, 0, 0, 0.35));
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover .navbar-brand-logo {
            transform: scale(1.04);
        }

        .footer-logo-img {
            height: 100px;
            width: auto;
            object-fit: contain;
            margin-bottom: 20px;
            display: inline-block;
            filter: drop-shadow(0 4px 10px rgba(0, 0, 0, 0.4));
        }

        /* Desktop Nav Links */
        .desktop-nav-menu {
            display: flex;
            align-items: center;
            flex-shrink: 0;
            gap: 2px;
        }

        .nav-link-custom {
            color: rgba(255, 255, 255, 0.88) !important;
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 0.2px;
            padding: 7px 10px !important;
            margin: 0 1px;
            border-radius: 20px;
            position: relative;
            transition: var(--transition);
            display: inline-block;
            text-transform: none;
            white-space: nowrap !important;
            flex-shrink: 0;
        }

        .nav-link-custom:hover {
            color: #ffffff !important;
            background: rgba(255, 255, 255, 0.1);
        }

        .nav-cta-btn {
            padding: 8px 18px;
            border-radius: 50px;
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            border: 1px solid rgba(251, 191, 36, 0.5);
            color: #ffffff !important;
            font-size: 12.5px;
            font-weight: 600;
            letter-spacing: 0.4px;
            transition: var(--transition);
            box-shadow: 0 4px 16px rgba(217, 119, 6, 0.35);
            margin-left: 8px;
            display: inline-flex;
            align-items: center;
            white-space: nowrap !important;
            flex-shrink: 0;
        }

        .nav-cta-btn:hover {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            border-color: rgba(251, 191, 36, 0.85);
            transform: translateY(-2px);
            box-shadow: 0 6px 22px rgba(217, 119, 6, 0.5);
        }

        /* Large screens (>=1280px) */
        @media (min-width: 1280px) {
            .navbar-brand-logo {
                height: 52px;
                max-height: 52px;
            }
            .desktop-nav-menu {
                gap: 4px;
            }
            .nav-link-custom {
                font-size: 13.5px;
                padding: 8px 13px !important;
            }
            .nav-cta-btn {
                padding: 9px 22px;
                font-size: 13px;
                margin-left: 10px;
            }
        }

        /* Medium laptop / tablet landscape (992px - 1199.98px) */
        @media (min-width: 992px) and (max-width: 1199.98px) {
            .navbar-brand-logo {
                height: 42px;
                max-height: 42px;
            }
            .desktop-nav-menu {
                gap: 0px;
            }
            .nav-link-custom {
                font-size: 11.5px;
                padding: 5px 6px !important;
                letter-spacing: 0;
            }
            .nav-cta-btn {
                padding: 6px 12px;
                font-size: 11.5px;
                margin-left: 4px;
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

        .hero-scroll-indicator .scroll-dot {
            width: 4px;
            height: 10px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 4px;
            animation: scrollBounce 1.8s ease-in-out infinite;
        }

        @keyframes scrollBounce {
            0%, 100% { transform: translateY(0); opacity: 1; }
            50% { transform: translateY(10px); opacity: 0.3; }
        }

        /* Gradient divider bar */
        .gradient-divider {
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--accent), var(--accent-warm), var(--primary));
            background-size: 300% 100%;
            animation: gradientShift 5s ease infinite;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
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

        /* Product Card */
        .product-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-card);
            transition: var(--transition);
            height: 100%;
            position: relative;
        }

        .product-card:hover {
            box-shadow: var(--shadow-hover);
            transform: translateY(-6px);
        }

        .product-image-wrap {
            position: relative;
            overflow: hidden;
            aspect-ratio: 3/4;
            border-radius: var(--radius-lg) var(--radius-lg) 0 0;
        }

        .product-image-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .product-card:hover .product-image-wrap img {
            transform: scale(1.1);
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
            padding: 18px 16px;
            text-align: left;
            border-top: 1px solid rgba(0,0,0,0.06);
        }

        .product-info-box h5 {
            font-size: 14px;
            font-weight: 700;
            margin: 0 0 8px 0;
            color: #1e2229;
            text-transform: none;
            letter-spacing: 0.2px;
            line-height: 1.4;
            min-height: 40px;
        }

        .product-rating-price {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 4px;
        }

        .product-stars {
            display: flex;
            align-items: center;
            gap: 3px;
        }

        .product-stars i {
            color: #f59e0b;
            font-size: 12px;
        }

        .product-price-tag {
            font-size: 15px;
            font-weight: 700;
            color: #d97706;
            font-style: normal;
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
            padding: 70px 0 40px;
            text-align: center;
        }

        .footer-logo-img {
            max-height: 52px;
            width: auto;
            display: inline-block;
        }

        .footer-logo-title {
            font-family: 'Plus Jakarta Sans', 'Montserrat', sans-serif !important;
            font-size: 22px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 24px;
        }

        .footer-social-icons {
            display: flex;
            justify-content: center;
            gap: 16px;
            margin-bottom: 28px;
        }

        .footer-social-icons a {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            transition: var(--transition);
        }

        .footer-social-icons a:hover {
            background: var(--accent);
            color: var(--white);
            transform: translateY(-3px);
        }

        .footer-nav-links {
            display: flex;
            justify-content: center;
            gap: 28px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .footer-nav-links a {
            color: rgba(255, 255, 255, 0.85);
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .footer-nav-links a:hover {
            color: var(--accent);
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

        /* Progressive Enhancement for Scroll Reveal */
        .js .reveal {
            opacity: 0;
            transform: translateY(35px);
            transition: all 0.75s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .js .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* =========================================
           RESPONSIVE
           ========================================= */
        @media (max-width: 767.98px) {
            .section-padding { padding: 60px 0; }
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

        @media (max-width: 767.98px) {
            .motif-editorial-card {
                padding: 20px;
            }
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

    </style>
    <script>
        // Progressive enhancement flag
        document.documentElement.classList.add('js');
    </script>
</head>
<body>

    <!-- ============================================ -->
    <!-- HEADER FIXED WRAPPER                         -->
    <!-- ============================================ -->
    <div class="header-fixed-wrap" id="headerWrap">

    <!-- TOP BAR -->
    <div class="topbar-header">
        <div class="container d-flex justify-content-end align-items-center">
            <div class="topbar-socials d-flex align-items-center">
                <a href="{{ $content['instagram_url'] ?? 'https://www.instagram.com/rumahbatik_bintan?utm_source=ig_web_button_share_sheet&igsi=ZDNlZDc0MzIxNw==' }}" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="{{ $content['youtube_url'] ?? 'https://youtube.com/@rumahbatikbintan?si=iLgcUodFtjie7UJV' }}" target="_blank" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                <a href="mailto:{{ $content['contact_email'] ?? 'officialrumahbatik@gmail.com' }}" aria-label="Email"><i class="far fa-envelope"></i></a>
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
            </a>

            <div class="d-none d-lg-flex align-items-center ms-auto desktop-nav-menu">
                <a href="#home" class="nav-link-custom">Beranda</a>
                <a href="#profile" class="nav-link-custom">Tentang Kami</a>
                <a href="#batik-manes" class="nav-link-custom">Batik Manes</a>
                <a href="#workshop" class="nav-link-custom">Workshop</a>
                <a href="#shop" class="nav-link-custom">Produk</a>
                <a href="#events" class="nav-link-custom">Event</a>
                <a href="#gallery" class="nav-link-custom">Galeri</a>
                <a href="#faq" class="nav-link-custom">FAQ</a>
                <a href="#contact" class="nav-link-custom">Kontak</a>
                <button type="button" class="nav-cta-btn border-0" onclick="bookWorkshop('Batik Experience (Kelas Membatik 2 Jam)')">{{ $content['nav_cta_btn'] ?? 'Daftar Workshop' }}</button>
            </div>

            <button class="navbar-toggler-custom d-lg-none" id="sidebarToggle" aria-label="Open menu">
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
        <button class="close-btn" id="sidebarClose" aria-label="Close menu">
            <i class="fas fa-times"></i>
        </button>
        <nav class="mobile-nav">
            <a href="#home" class="sidebar-link">Beranda</a>
            <a href="#profile" class="sidebar-link">Tentang Kami</a>
            <a href="#batik-manes" class="sidebar-link">Batik Manes</a>
            <a href="#workshop" class="sidebar-link">Kelas Workshop</a>
            <a href="#shop" class="sidebar-link">Koleksi Produk</a>
            <a href="#events" class="sidebar-link">Event & Kegiatan</a>
            <a href="#gallery" class="sidebar-link">Galeri & Dokumentasi</a>
            <a href="#faq" class="sidebar-link">FAQ & Bantuan</a>
            <a href="#contact" class="sidebar-link">Hubungi Kami</a>
        </nav>
        <div class="mobile-login">
            <button type="button" class="nav-cta-btn w-100 justify-content-center border-0" onclick="bookWorkshop('Batik Experience (Kelas Membatik 2 Jam)')">{{ $content['nav_cta_btn'] ?? 'Daftar Workshop' }}</button>
        </div>
        <div class="sidebar-social">
            <a href="{{ $content['instagram_url'] ?? 'https://instagram.com' }}" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="https://wa.me/{{ str_replace(['+', ' ', '-'], '', $content['whatsapp_number'] ?? '6283165359785') }}" target="_blank"><i class="fab fa-whatsapp"></i></a>
            <a href="{{ $content['youtube_url'] ?? 'https://youtube.com' }}" target="_blank"><i class="fab fa-youtube"></i></a>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- B. HERO SECTION                             -->
    <!-- ============================================ -->
    <section id="home" class="hero-section">
        <div class="hero-bg" id="heroBgSlideshow">
            <div class="hero-slide active" style="background-image: url('{{ asset($content['hero_slide_1'] ?? ($content['media_hero_bg'] ?? '/assets/hero_banner.png')) }}');"></div>
            <div class="hero-slide" style="background-image: url('{{ asset($content['hero_slide_2'] ?? '/assets/activity_1.png') }}');"></div>
            <div class="hero-slide" style="background-image: url('{{ asset($content['hero_slide_3'] ?? '/assets/activity_2.png') }}');"></div>
            <div class="hero-slide" style="background-image: url('{{ asset($content['hero_slide_4'] ?? '/assets/activity_3.png') }}');"></div>
            <div class="hero-slide" style="background-image: url('{{ asset($content['hero_slide_5'] ?? '/assets/workshop_event.png') }}');"></div>
        </div>
        <div class="hero-overlay"></div>

        <div class="container">
            <div class="hero-content-left">
                <div class="hero-location-tag mb-3">
                    <span class="dot-gold"></span> {{ $content['hero_location_tag'] ?? 'DESA WISATA EKANG ANCULAI • KABUPATEN BINTAN' }}
                </div>
                <h1 class="hero-main-title">{{ $content['hero_title'] ?? 'Melestarikan Warisan Seni Batik Tulis Kontemporer Indonesia' }}</h1>
                
                <p class="hero-lead-text">
                    {{ $content['hero_lead_text'] ?? 'Melestarikan seni batik tulis khas Bintan melalui eduwisata budaya inklusif.' }} <span class="hero-tagline-accent">“{{ $content['hero_tagline'] ?? 'Ingat ya, Batik itu dicanting bukan diprint!' }}”</span>
                </p>

                <div class="d-flex flex-wrap gap-3 align-items-center mt-4">
                    <button type="button" class="btn-hero-primary border-0" onclick="bookWorkshop('Batik Experience (Kelas Membatik 2 Jam)')">
                        {{ $content['hero_cta_primary'] ?? 'Daftar Workshop' }}
                    </button>
                    <a href="#shop" class="btn-hero-secondary">
                        {{ $content['hero_cta_secondary'] ?? 'Lihat Produk' }}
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
                <h2 class="about-main-title">{{ $content['profile_title'] ?? 'PROFIL RUMAH BATIK BINTAN' }}</h2>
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
                            {!! $content['profile_desc'] ?? '<strong>Rumah Batik Bintan</strong> dirintis sejak tahun 2019 dan mulai aktif berproduksi penuh pada tahun 2025 oleh <strong>Bapak Trimajniko (Miko)</strong> di Desa Wisata Ekang Anculai, Kabupaten Bintan. Kami menawarkan berbagai macam kelas membatik untuk semua kalangan tidak terkecuali kawan disabilitas, pejuang kanker, serta para ibu lokal di Bintan.' !!}
                        </p>
                        
                        <p>
                            {!! $content['profile_desc_2'] ?? 'Melalui program unggulan <strong>Batik Experience (±2 Jam)</strong>, kami selalu senantiasa memberikan pembelajaran dan memastikan Anda memiliki pengalaman membatik yang tak terlupakan. Kami juga menawarkan penjualan batik berkualitas tinggi bermotif khas <strong>Batik Manes Bintan</strong> yang dibuat oleh para seniman terampil.' !!}
                        </p>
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
                <h2 class="about-main-title">{{ $content['batik_manes_title'] ?? 'BATIK MANES BINTAN' }}</h2>
                <div class="about-title-underline"></div>
                <p class="section-subtitle-lead mt-3 mx-auto">
                    Karya seni canting tulis kontemporer yang merekam kearifan lokal, flora maritim, dan filosofi kebudayaan Melayu Kepulauan Riau.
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
    <!-- D. PRODUK TERLARIS                           -->
    <!-- ============================================ -->
    <section id="shop" class="products-section section-padding">
        <div class="container">
            <div class="about-section-header mb-5">
                <h2 class="about-main-title text-white">{{ $content['products_section_title'] ?? 'PRODUK TERLARIS' }}</h2>
                <div class="about-title-underline mx-auto"></div>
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
                                <h5>{{ $product->name }}</h5>
                                <div class="product-rating-price">
                                    <span class="small fw-semibold text-secondary"><i class="fas fa-star text-warning me-1"></i>{{ $product->rating ?? '5.0' }}</span>
                                    <div class="product-price-tag">{{ $product->price }}</div>
                                </div>
                                <button type="button" class="btn btn-sm rounded-pill btn-order-product mt-3 w-100 fw-bold py-2" onclick="orderProduct('{{ addslashes($product->name) }}', '{{ addslashes($product->price) }}')" style="background: var(--accent); color: #fff; border: none; font-size: 13px;">Pesan Sekarang</button>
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
                        <span class="badge bg-warning text-dark px-3 py-1 rounded-pill mb-2 fw-bold" style="font-size: 11px; letter-spacing: 1px;">WISATA BUDAYA</span>
                        <h3 class="fw-bold mb-2" style="letter-spacing: 1px; text-transform: uppercase; font-size: 22px; text-shadow: 0 2px 8px rgba(0,0,0,0.5);">{{ $content['workshop_card_title'] ?? 'BATIK EXPERIENCE (DURASI ±2 JAM)' }}</h3>
                        <p style="color: rgba(255,255,255,0.92); font-size: 14.5px;" class="mb-4">
                            {{ $content['workshop_card_desc'] ?? 'Nikmati pengalaman unik eduwisata membatik khas Bintan bagi wisatawan dengan durasi ±2 jam. Belajar canting, pola, pewarnaan alami, hingga membawa pulang hasil karya batik milikmu sendiri.' }}
                        </p>
                        <button type="button" class="btn-lihat-kelas border-0" onclick="bookWorkshop('Batik Experience (Kelas Membatik 2 Jam)')">RESERVASI KELAS</button>
                    </div>

                    <!-- Card 2: Kemitraan & Kerjasama -->
                    <div class="workshop-card-bg-2" style="background: linear-gradient(135deg, rgba(20, 24, 30, 0.84) 0%, rgba(12, 14, 18, 0.90) 100%), url('{{ asset($content['media_workshop_bg_2'] ?? '/assets/workshop_event.png') }}'); background-size: cover; background-position: center;">
                        <h3 class="fw-bold mb-3" style="letter-spacing: 1px; text-transform: uppercase; font-size: 22px; text-shadow: 0 2px 8px rgba(0,0,0,0.5);">{{ $content['partnership_card_title'] ?? 'KERJASAMA & KEMITRAAN' }}</h3>
                        <p style="color: rgba(255,255,255,0.92); font-size: 14.5px;" class="mb-4">
                            {{ $content['partnership_card_desc'] ?? 'Kami terbuka bekerja sama dengan travel agent, instansi, hotel, serta komunitas dalam melestarikan eduwisata batik di Kepulauan Riau.' }}
                        </p>
                        <a href="https://wa.me/{{ str_replace(['+', ' ', '-'], '', $content['whatsapp_number'] ?? '6283165359785') }}?text=Halo%20Rumah%20Batik%20Bintan,%20saya%20tertarik%20bekerja%20sama" target="_blank" class="btn-tanya-kami">HUBUNGI KAMI</a>
                    </div>
                </div>

                <!-- Right Column: Values & Accordion (Clean, Non-Redundant) -->
                <div class="col-lg-6 reveal">
                    <h3 class="fw-bold mb-4" style="letter-spacing: 0.5px; font-size: 22px; color: var(--primary);">{{ $content['values_section_title'] ?? 'NILAI & FILOSOFI SANGGAR' }}</h3>

                    <!-- Accordion Visi Misi & HAKI Batik Manes -->
                    <div class="accordion" id="accordionVisiMisi">
                        <div class="accordion-item border-0 mb-3 border-bottom pb-2">
                            <h2 class="accordion-header" id="headingVisi">
                                <button class="accordion-button collapsed fw-bold bg-transparent text-dark shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseVisi" aria-expanded="false" aria-controls="collapseVisi" style="font-size: 17px; letter-spacing: 0.5px;">
                                    {{ $content['visi_title'] ?? 'VISI SANGGAR' }}
                                </button>
                            </h2>
                            <div id="collapseVisi" class="accordion-collapse collapse" aria-labelledby="headingVisi" data-bs-parent="#accordionVisiMisi">
                                <div class="accordion-body text-muted" style="font-size: 14.5px; line-height: 1.7;">
                                    "{{ $content['visi_desc'] ?? 'Menjadi pusat pembelajaran batik yang inovatif, berkelanjutan, dan berdaya lingkungan yang menginspirasi masyarakat untuk melestarikan seni batik Indonesia sambil mempromosikan praktik ramah lingkungan.' }}"
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-0 mb-3 border-bottom pb-2">
                            <h2 class="accordion-header" id="headingMisi">
                                <button class="accordion-button collapsed fw-bold bg-transparent text-dark shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMisi" aria-expanded="false" aria-controls="collapseMisi" style="font-size: 17px; letter-spacing: 0.5px;">
                                    {{ $content['misi_title'] ?? 'MISI SANGGAR' }}
                                </button>
                            </h2>
                            <div id="collapseMisi" class="accordion-collapse collapse" aria-labelledby="headingMisi" data-bs-parent="#accordionVisiMisi">
                                <div class="accordion-body text-muted" style="font-size: 14.5px; line-height: 1.7;">
                                    "{{ $content['misi_desc'] ?? 'Menyediakan program pendidikan dan pelatihan berkualitas untuk mengajarkan teknik-teknik pembuatan batik kepada masyarakat, baik pemula maupun yang berpengalaman dan memproduksi kain kain yang memiliki selera semua kalangan khususnya untuk anak muda.' }}"
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-0 mb-3">
                            <h2 class="accordion-header" id="headingManesIG">
                                <button class="accordion-button collapsed fw-bold bg-transparent text-dark shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseManesIG" aria-expanded="false" aria-controls="collapseManesIG" style="font-size: 17px; letter-spacing: 0.5px;">
                                    {{ $content['haki_title'] ?? 'MOTIF BATIK MANES & INDIKASI GEOGRAFIS (IG)' }}
                                </button>
                            </h2>
                            <div id="collapseManesIG" class="accordion-collapse collapse" aria-labelledby="headingManesIG" data-bs-parent="#accordionVisiMisi">
                                <div class="accordion-body text-muted" style="font-size: 14.5px; line-height: 1.7;">
                                    "{!! $content['haki_desc'] ?? 'Rumah Batik Bintan secara aktif mengembangkan dan mendorong motif khas <strong>Batik Manes</strong> untuk memperoleh perlindungan hukum <strong>Indikasi Geografis (IG)</strong> dari pemerintah sebagai warisan budaya dan kekayaan intelektual resmi khas Kabupaten Bintan.' !!}"
                                </div>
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
                <h2 class="section-header-title text-center" style="font-size: 32px; font-weight: 600; color: var(--dark); letter-spacing: 0.5px;">{{ $content['events_section_title'] ?? 'EVENT & KEGIATAN' }}</h2>
                <p class="text-muted mx-auto mb-0" style="font-size: 14px; color: #666; max-width: 620px;">{{ $content['events_section_subtitle'] ?? 'Di sini kami menyelenggarakan berbagai acara menarik serta kegiatan eduwisata membatik yang diikuti oleh banyak orang.' }}</p>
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
            <div class="about-section-header mb-5">
                <h2 class="about-main-title">{{ $content['gallery_section_title'] ?? 'GALERI & DOKUMENTASI' }}</h2>
                <div class="about-title-underline mx-auto"></div>
            </div>

            <!-- Gallery Uniform Grid -->
            <div class="row g-4" id="galleryGrid">
                @forelse($galleries as $g)
                @php
                    $updatedAt = $g->updated_at ? $g->updated_at->format('d M Y, H:i') : ($g->created_at ? $g->created_at->format('d M Y, H:i') : '-');
                @endphp
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="gallery-clean-card" onclick="openGalleryModal('{{ asset($g->image_url) }}', '{{ $updatedAt }}')">
                        <img src="{{ asset($g->image_url) }}" alt="Foto Galeri" class="gallery-clean-img" loading="lazy">
                        <div class="gallery-clean-overlay">
                            <span class="gallery-clean-date">
                                {{ $updatedAt }}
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
                <!-- Left Column: Form Kontak & Feedback -->
                <div class="col-lg-6 reveal">
                    <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm h-100 border">
                        <div class="mb-4">
                            <span class="badge bg-warning bg-opacity-10 text-dark border px-3 py-1 rounded-pill fw-bold text-uppercase mb-2" style="font-size: 11px; letter-spacing: 1px;">Formulir Pesan</span>
                            <h3 class="fw-bold text-dark mb-1" style="font-size: 24px;">{{ $content['contact_section_title'] ?? 'KIRIM PESAN & FEEDBACK' }}</h3>
                            <p class="text-secondary small">Sampaikan pertanyaan, pemesanan kustom, atau saran Anda kepada kami.</p>
                        </div>
                        <form id="feedbackForm">
                            <div class="mb-3">
                                <input type="text" id="fullname" class="form-control form-control-lg bg-light" placeholder="NAMA LENGKAP...*" required style="font-size: 14px;">
                            </div>
                            <div class="mb-3">
                                <input type="email" id="email" class="form-control form-control-lg bg-light" placeholder="ALAMAT EMAIL...*" required style="font-size: 14px;">
                            </div>
                            <div class="mb-3">
                                <input type="text" id="subject" class="form-control form-control-lg bg-light" placeholder="SUBJEK PESAN...*" required style="font-size: 14px;">
                            </div>
                            <div class="mb-4">
                                <textarea id="message" class="form-control form-control-lg bg-light" rows="4" placeholder="TULIS PESAN ANDA KEPADA SANGGAR...*" required style="font-size: 14px;"></textarea>
                            </div>
                            <button type="submit" class="btn-kirim w-100 justify-content-center" id="submitBtn">
                                <span id="btnText">KIRIM PESAN SEKARANG</span>
                                <span id="btnSpinner" class="spinner" style="display:none;"></span>
                                <i id="btnIcon" class="fas fa-paper-plane ms-2"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Right Column: Accordion FAQ (Pertanyaan Umum) -->
                <div class="col-lg-6 reveal" id="faq">
                    <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm h-100 border">
                        <div class="mb-4">
                            <span class="badge bg-warning bg-opacity-10 text-dark border px-3 py-1 rounded-pill fw-bold text-uppercase mb-2" style="font-size: 11px; letter-spacing: 1px;">Pusat Bantuan & Bimbingan</span>
                            <h3 class="fw-bold text-dark mb-1" style="font-size: 24px;">{{ $content['faq_section_title'] ?? 'PERTANYAAN UMUM (FAQ)' }}</h3>
                            <p class="text-secondary small mb-0">Jawaban singkat atas pertanyaan yang sering diajukan pengunjung eduwisata.</p>
                        </div>
                        
                        <div class="accordion accordion-custom" id="faqAccordion">
                            @forelse($faqs as $index => $faq)
                            <div class="accordion-item border rounded-3 mb-3 shadow-sm">
                                <h2 class="accordion-header" id="faqHeading{{ $faq->id ?? $index }}">
                                    <button class="accordion-button {{ $index !== 0 ? 'collapsed' : '' }} fw-bold text-dark py-3" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse{{ $faq->id ?? $index }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="faqCollapse{{ $faq->id ?? $index }}" style="font-size: 14px;">
                                        <div class="faq-icon-wrap"><i class="{{ $index === 0 ? 'fas fa-clock' : ($index === 1 ? 'fas fa-users' : ($index === 2 ? 'fab fa-whatsapp' : 'fas fa-gift')) }}"></i></div>
                                        <span>{{ $faq->question }}</span>
                                    </button>
                                </h2>
                                <div id="faqCollapse{{ $faq->id ?? $index }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" aria-labelledby="faqHeading{{ $faq->id ?? $index }}" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-secondary small pt-1">
                                        {!! nl2br(e($faq->answer)) !!}
                                    </div>
                                </div>
                            </div>
                            @empty
                            <p class="text-muted small">Belum ada FAQ yang ditampilkan.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div><!-- /.row -->

            <!-- Clean Contact Info Bar (Alamat, WA & Email Resmi) -->
            <div class="mt-5 pt-4 border-top border-secondary border-opacity-10 text-center">
                <div class="row g-4 justify-content-center">
                    <div class="col-md-4">
                        <div class="d-flex align-items-center justify-content-center gap-3">
                            <div class="faq-icon-wrap my-0"><i class="fab fa-whatsapp"></i></div>
                            <div class="text-start">
                                <small class="text-muted d-block fw-semibold" style="font-size: 11px; letter-spacing: 0.5px;">WHATSAPP RESMI</small>
                                <a href="https://wa.me/{{ str_replace(['+', ' ', '-'], '', $content['whatsapp_number'] ?? '6283165359785') }}" target="_blank" class="fw-bold text-dark text-decoration-none" style="font-size: 14px;">{{ $content['whatsapp_number'] ?? '+62 831-6535-9785' }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center justify-content-center gap-3">
                            <div class="faq-icon-wrap my-0"><i class="far fa-envelope"></i></div>
                            <div class="text-start">
                                <small class="text-muted d-block fw-semibold" style="font-size: 11px; letter-spacing: 0.5px;">EMAIL SANGGAR</small>
                                <a href="mailto:{{ $content['contact_email'] ?? 'officialrumahbatik@gmail.com' }}" class="fw-bold text-dark text-decoration-none" style="font-size: 14px;">{{ $content['contact_email'] ?? 'officialrumahbatik@gmail.com' }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center justify-content-center gap-3">
                            <div class="faq-icon-wrap my-0"><i class="fas fa-map-marker-alt"></i></div>
                            <div class="text-start">
                                <small class="text-muted d-block fw-semibold" style="font-size: 11px; letter-spacing: 0.5px;">LOKASI SANGGAR</small>
                                <span class="fw-bold text-dark d-block" style="font-size: 13px;">{{ $content['address'] ?? 'Desa Wisata Ekang Anculai, Kec. Teluk Sebong, Kabupaten Bintan, Kepulauan Riau 29152' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- INTERACTIVE GOOGLE MAPS SECTION              -->
    <!-- ============================================ -->
    <section class="section-map-full">
        <div class="map-overlay-badge d-none d-md-flex align-items-center gap-2">
            <i class="fas fa-map-marked-alt text-warning"></i>
            <div>
                <strong class="d-block text-white" style="font-size: 13px;">Peta Lokasi Sanggar Batik</strong>
                <small class="text-white-50" style="font-size: 11px;">Desa Wisata Ekang Anculai, Bintan</small>
            </div>
            <a href="https://maps.google.com/?q=Rumah+Batik+Bintan+Desa+Wisata+Ekang+Anculai+Bintan" target="_blank" class="btn btn-sm btn-outline-light rounded-pill ms-2 px-3" style="font-size: 11px;">Petunjuk Arah</a>
        </div>
        <iframe 
            src="{{ $content['maps_embed_url'] ?? 'https://maps.google.com/maps?q=Rumah+Batik+Bintan+Desa+Wisata+Ekang+Anculai+Bintan&t=&z=14&ie=UTF8&iwloc=&output=embed' }}" 
            width="100%" 
            height="320" 
            style="border:0; filter: grayscale(15%) contrast(105%); display: block;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade"
            title="Peta Lokasi Rumah Batik Bintan di Google Maps">
        </iframe>
    </section>

    <!-- ============================================ -->
    <!-- FOOTER (Clean & Professional)                -->
    <!-- ============================================ -->
    <footer class="main-footer">
        <div class="container">
            <div class="text-center mb-4">
                <img src="/assets/logo_rbb_cropped.png" alt="Rumah Batik Bintan" class="footer-logo-img">
                <h3 class="footer-logo-title mt-3">Rumah Batik Bintan</h3>
            </div>

            <div class="footer-social-icons">
                <a href="{{ $content['instagram_url'] ?? 'https://www.instagram.com/rumahbatik_bintan?utm_source=ig_web_button_share_sheet&igsi=ZDNlZDc0MzIxNw==' }}" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="{{ $content['youtube_url'] ?? 'https://youtube.com/@rumahbatikbintan?si=iLgcUodFtjie7UJV' }}" target="_blank" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                <a href="https://wa.me/{{ str_replace(['+', ' ', '-'], '', $content['whatsapp_number'] ?? '6283165359785') }}" target="_blank" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                <a href="mailto:{{ $content['contact_email'] ?? 'officialrumahbatik@gmail.com' }}" aria-label="Email"><i class="far fa-envelope"></i></a>
                <a href="{{ $content['facebook_url'] ?? 'https://facebook.com' }}" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            </div>

            <div class="footer-nav-links">
                <a href="#home">Beranda</a>
                <a href="#profile">Tentang Kami</a>
                <a href="#batik-manes">Batik Manes</a>
                <a href="#workshop">Workshop</a>
                <a href="#shop">Produk</a>
                <a href="#events">Event</a>
                <a href="#gallery">Galeri</a>
                <a href="#contact">Kontak</a>
            </div>

            <div class="pt-4 mt-4 border-top border-white border-opacity-10 text-center">
                <p class="mb-0 text-white-50 small">
                    © 2026 Rumah Batik Bintan. Seluruh hak cipta dilindungi undang-undang.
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
        var officialWaNumber = "{{ preg_replace('/[^0-9]/', '', $content['whatsapp_number'] ?? '6283165359785') }}";
        var form = document.getElementById('feedbackForm');
        var submitBtn = document.getElementById('submitBtn');
        var btnText = document.getElementById('btnText');
        var btnSpinner = document.getElementById('btnSpinner');
        var btnIcon = document.getElementById('btnIcon');
        var modal = document.getElementById('successModal');
        var modalClose = document.getElementById('modalCloseBtn');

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
                btnText.textContent = 'Menyimpan & Mengirim...';
                btnSpinner.style.display = 'inline-block';
                btnIcon.style.display = 'none';

                fetch('/api/message', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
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
                    btnText.textContent = 'KIRIM PESAN SEKARANG';
                    btnSpinner.style.display = 'none';
                    btnIcon.style.display = 'inline';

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
                    btnText.textContent = 'KIRIM PESAN SEKARANG';
                    btnSpinner.style.display = 'none';
                    btnIcon.style.display = 'inline';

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
        // 7.5. BATIK MANES MOTIF SWITCHER
        // ===========================
        var currentMotifIndex = 0;
        var totalMotifs = 5;

        window.switchMotif = function(index) {
            currentMotifIndex = index;
            for (var i = 0; i < totalMotifs; i++) {
                var slide = document.getElementById('motifSlide' + i);
                if (slide) {
                    if (i === index) {
                        slide.classList.remove('d-none');
                    } else {
                        slide.classList.add('d-none');
                    }
                }
            }

            var buttons = document.querySelectorAll('.motif-tab-btn');
            buttons.forEach(function(btn, idx) {
                if (idx === index) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            });
        };

        window.nextMotif = function() {
            var nextIndex = (currentMotifIndex + 1) % totalMotifs;
            window.switchMotif(nextIndex);
        };

        window.prevMotif = function() {
            var prevIndex = (currentMotifIndex - 1 + totalMotifs) % totalMotifs;
            window.switchMotif(prevIndex);
        };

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
                    'Accept': 'application/json'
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
                    submitBtn.innerHTML = '<i class="fab fa-whatsapp me-2"></i> Kirim Pendaftaran via WhatsApp & Simpan';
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
                    submitBtn.innerHTML = '<i class="fab fa-whatsapp me-2"></i> Kirim Pendaftaran via WhatsApp & Simpan';
                }
                var textMsg = encodeURIComponent("Halo Rumah Batik Bintan, saya mendaftar workshop " + pkg + ".\n\n• Nama: " + name + "\n• No WA: " + phone + "\n• Tanggal Datang: " + date + "\n• Peserta: " + participants + " orang.\n\nMohon konfirmasi reservasi tempat.");
                window.open("https://wa.me/" + officialWaNumber + "?text=" + textMsg, "_blank");
            });
        };

        // ===========================
        // 8. GALLERY LIGHTBOX & CATEGORY FILTER
        // ===========================
        window.filterGalleryItems = function(category, btn) {
            var buttons = document.querySelectorAll('.gallery-filter-btn');
            buttons.forEach(function(b) { b.classList.remove('active'); });
            if (btn) btn.classList.add('active');

            var items = document.querySelectorAll('.gallery-item-wrap');
            items.forEach(function(item) {
                var itemCat = item.getAttribute('data-cat') || 'eduwisata';
                if (category === 'all' || itemCat === category) {
                    item.style.display = '';
                    item.style.animation = 'fadeInUp 0.4s ease forwards';
                } else {
                    item.style.display = 'none';
                }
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
                        <i class="fas fa-history text-primary"></i>
                        <span>Diupdate: <strong id="galleryModalUpdated" class="text-white"></strong></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating WhatsApp Button (Pemesanan & Tanya Jawab) -->
    <a href="https://wa.me/{{ str_replace(['+', ' ', '-'], '', $content['whatsapp_number'] ?? '6283165359785') }}?text=Halo%20Rumah%20Batik%20Bintan,%20saya%20tertarik%20bertanya%20mengenai%20produk%20dan%20workshop" target="_blank" class="btn-wa-float" aria-label="Chat WhatsApp Pemesanan">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Modal Form Pendaftaran Workshop -->
    <div class="modal fade" id="workshopBookingModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0">
                    <div>
                        <span class="badge bg-warning bg-opacity-10 text-dark border px-3 py-1 rounded-pill fw-bold text-uppercase mb-1" style="font-size: 10.5px;">Batik Experience (±2 Jam)</span>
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
                                <input type="date" id="ws_date" class="form-control" required>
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
                                <i class="fab fa-whatsapp me-2"></i> Kirim Pendaftaran via WhatsApp & Simpan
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
            <div class="modal-icon-wrap">
                <i class="fas fa-check-circle"></i>
            </div>
            <h4 class="fw-bold mb-2" style="color: var(--primary);">Pesan Terkirim!</h4>
            <p class="text-muted mb-4" style="font-size: 14px; line-height: 1.6;">Terima kasih telah menghubungi Rumah Batik Bintan. Obrolan WhatsApp resmi telah dibuka untuk mengonfirmasi pemesanan Anda.</p>
            <button class="btn rounded-pill px-4 text-white fw-bold" id="modalCloseBtn" style="background: var(--accent); border: none;">Tutup</button>
        </div>
    </div>
</body>
</html>
