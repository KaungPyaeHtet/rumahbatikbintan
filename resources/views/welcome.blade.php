<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rumah Batik Bintan — Eduwisata Batik Experience & Batik Manes Bintan</title>
    <meta name="description" content="Rumah Batik Bintan dirintis sejak 2019 dan aktif berproduksi 2025 oleh Bapak Trimajniko (Miko). Menyediakan program Batik Experience (±2 Jam), produk batik tulis kontemporer, dan pelestarian motif Batik Manes Bintan.">
    <meta name="keywords" content="Rumah Batik Bintan, Batik Experience Bintan, Kelas Membatik 2 Jam Bintan, Bapak Trimajniko Miko, Batik Manes Bintan, Eduwisata Batik Bintan, Wisata Ekang Anculai">

    <!-- Google Fonts: Montserrat & Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,500&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <style>
        /* =========================================
           GLOBAL RESET, WIDE LAYOUT & SLEEK COLOR PALETTE
           ========================================= */
        :root {
            /* Sleek Charcoal Obsidian (Replacing Heavy Green) */
            --primary: #1e2229;
            --primary-dark: #14171c;
            --primary-light: rgba(30, 34, 41, 0.08);

            /* Rich Sogan Gold / Warm Amber Accent (Replacing dull terracotta) */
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
        .navbar-brand-logo {
            height: 55px;
            width: auto;
            object-fit: contain;
            display: block;
            margin-right: 14px;
            filter: drop-shadow(0 2px 6px rgba(0, 0, 0, 0.35));
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover .navbar-brand-logo {
            transform: scale(1.05);
        }

        .navbar-brand-text {
            font-size: 17px;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #ffffff !important;
            margin-left: 10px;
            display: inline-block;
            white-space: nowrap !important;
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
        .nav-link-custom {
            color: rgba(255, 255, 255, 0.88) !important;
            font-size: 13.5px;
            font-weight: 500;
            letter-spacing: 0.3px;
            padding: 8px 14px !important;
            margin: 0 2px;
            border-radius: 20px;
            position: relative;
            transition: var(--transition);
            display: inline-block;
            text-transform: none;
            white-space: nowrap !important;
        }

        .nav-link-custom:hover {
            color: #ffffff !important;
            background: rgba(255, 255, 255, 0.1);
        }

        .nav-cta-btn {
            padding: 9px 24px;
            border-radius: 50px;
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            border: 1px solid rgba(251, 191, 36, 0.5);
            color: #ffffff !important;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.6px;
            transition: var(--transition);
            box-shadow: 0 4px 16px rgba(217, 119, 6, 0.35);
            margin-left: 12px;
            display: inline-flex;
            align-items: center;
            white-space: nowrap !important;
        }

        .nav-cta-btn:hover {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            border-color: rgba(251, 191, 36, 0.85);
            transform: translateY(-2px);
            box-shadow: 0 6px 22px rgba(217, 119, 6, 0.5);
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
            min-height: 82vh;
            max-height: 760px;
            display: flex;
            align-items: center;
            overflow: hidden;
            padding: 40px 0;
        }

        .hero-bg {
            position: absolute;
            inset: 0;
            z-index: 0;
            overflow: hidden;
        }

        .hero-bg-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 25%;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                160deg,
                rgba(16, 18, 22, 0.82) 0%,
                rgba(28, 32, 38, 0.70) 50%,
                rgba(14, 16, 20, 0.88) 100%
            );
            z-index: 1;
        }

        .hero-section .container {
            position: relative;
            z-index: 10;
        }

        .hero-content-left {
            max-width: 720px;
            color: #ffffff;
            padding: 10px 0;
            margin-top: -55px;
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
            font-size: 42px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            line-height: 1.2;
            margin-bottom: 16px;
        }

        .hero-lead-text {
            font-size: 16px;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 400;
            line-height: 1.7;
            margin-bottom: 24px;
            max-width: 680px;
        }

        .hero-tagline-accent {
            display: inline;
            color: #fde68a;
            font-style: italic;
            font-weight: 500;
            margin-left: 4px;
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
           C. MENGAPA KAMI (Line-Art Batik Banner & Dynamic 4-Photo Stack)
           ========================================= */
        .mosaic-collage-container {
            position: relative;
            width: 100%;
            height: 420px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Line-Art Outline Batik Banner (Tanpa Diwarnai, Garis Outline Bersih) */
        .mosaic-batik-frame {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 100%;
            max-width: 540px;
            height: 380px;
            z-index: 1;
            opacity: 0.95;
            mix-blend-mode: multiply;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }

        .mosaic-frame-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        /* Spacious 4-Photo Energetic Stack Container */
        .mosaic-cluster {
            position: relative;
            width: 390px;
            height: 290px;
            z-index: 10;
        }

        /* Clean Photo Items with Energetic Rotations */
        .mosaic-item {
            position: absolute;
            border-radius: 8px !important;
            overflow: hidden;
            border: 3px solid #ffffff;
            box-shadow: 0 10px 26px rgba(0, 0, 0, 0.22);
            transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .mosaic-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .mosaic-item:hover {
            z-index: 30 !important;
            transform: scale(1.08) translateY(-5px) rotate(0deg) !important;
            box-shadow: 0 16px 38px rgba(0, 0, 0, 0.32);
        }

        /* 4 Energetic Stacked Positions */
        .item-1 {
            top: 15px;
            left: 15px;
            width: 185px;
            height: 145px;
            z-index: 3;
            transform: rotate(-2.5deg);
        }

        .item-2 {
            top: 5px;
            right: 15px;
            width: 175px;
            height: 140px;
            z-index: 4;
            transform: rotate(2.5deg);
        }

        .item-3 {
            bottom: 15px;
            left: 25px;
            width: 170px;
            height: 135px;
            z-index: 5;
            transform: rotate(1.5deg);
        }

        .item-4 {
            bottom: 5px;
            right: 20px;
            width: 180px;
            height: 135px;
            z-index: 6;
            transform: rotate(-2deg);
        }

        .about-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            border-radius: 50px;
            background: var(--primary-light);
            color: var(--primary);
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 18px;
        }

        .about-badge .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--primary);
        }



        .about-text {
            font-size: 16px;
            color: var(--text-secondary);
            line-height: 1.8;
            margin-bottom: 20px;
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
            padding: 85px 0 120px;
            position: relative;
        }

        /* Staggered Offset Layout for Event Cards (Kartu Kanan Berselang-Seling Turun Ke Bawah) */
        @media (min-width: 992px) {
            .events-section .row > div:nth-child(even) {
                transform: translateY(55px);
            }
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
            padding: 0 24px 22px 74px;
            font-size: 14.5px;
            color: var(--text-secondary);
            line-height: 1.8;
        }

        .event-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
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
            transition: transform 0.5s ease;
        }

        .event-card:hover .event-img-wrap img {
            transform: scale(1.04);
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
            background: var(--primary-dark);
            color: rgba(255, 255, 255, 0.8);
            padding: 60px 0 30px;
            text-align: center;
        }

        .footer-logo-title {
            font-size: 24px;
            font-weight: 800;
            color: var(--white);
            letter-spacing: 3px;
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
                <a href="https://instagram.com" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="https://youtube.com" target="_blank" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                <a href="mailto:rumahbatikbintan8@gmail.com" aria-label="Email"><i class="far fa-envelope"></i></a>
            </div>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- A. NAVIGATION                                -->
    <!-- ============================================ -->
    <nav class="navbar navbar-expand-lg main-navbar" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#home">
                <img src="/assets/logo_rbb_cropped.png" alt="Rumah Batik Bintan" class="navbar-brand-logo">
                <span class="navbar-brand-text">Rumah Batik Bintan</span>
            </a>

            <div class="d-none d-lg-flex align-items-center ms-auto">
                <a href="#home" class="nav-link-custom">Beranda</a>
                <a href="#profile" class="nav-link-custom">Profil</a>
                <a href="#workshop" class="nav-link-custom">Workshop</a>
                <a href="#shop" class="nav-link-custom">Produk</a>
                <a href="#events" class="nav-link-custom">Event</a>
                <a href="#faq" class="nav-link-custom">FAQ</a>
                <a href="#contact" class="nav-link-custom">Kontak</a>
                <button type="button" class="nav-cta-btn border-0" onclick="bookWorkshop('Batik Experience (Kelas Membatik 2 Jam)')">Daftar Workshop</button>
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
            <a href="#profile" class="sidebar-link">Profil Sanggar</a>
            <a href="#workshop" class="sidebar-link">Kelas Workshop</a>
            <a href="#shop" class="sidebar-link">Koleksi Produk</a>
            <a href="#events" class="sidebar-link">Event & Kegiatan</a>
            <a href="#faq" class="sidebar-link">FAQ & Bantuan</a>
            <a href="#contact" class="sidebar-link">Hubungi Kami</a>
        </nav>
        <div class="mobile-login">
            <button type="button" class="nav-cta-btn w-100 justify-content-center border-0" onclick="bookWorkshop('Batik Experience (Kelas Membatik 2 Jam)')">Daftar Workshop</button>
        </div>
        <div class="sidebar-social">
            <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="https://wa.me/6283165359785" target="_blank"><i class="fab fa-whatsapp"></i></a>
            <a href="https://youtube.com" target="_blank"><i class="fab fa-youtube"></i></a>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- B. HERO SECTION                             -->
    <!-- ============================================ -->
    <section id="home" class="hero-section">
        <div class="hero-bg">
            <img src="/assets/hero_photo.png" alt="Rumah Batik Bintan" class="hero-bg-img">
        </div>
        <div class="hero-overlay"></div>

        <div class="container">
            <div class="hero-content-left">
                <div class="hero-location-tag mb-3">
                    <span class="dot-gold"></span> DESA WISATA EKANG ANCULAI • KABUPATEN BINTAN
                </div>
                <h1 class="hero-main-title">Melestarikan Warisan Seni Batik Tulis Kontemporer Indonesia</h1>
                
                <p class="hero-lead-text">
                    Melestarikan seni batik tulis khas Bintan melalui eduwisata budaya inklusif. <span class="hero-tagline-accent">“Ingat ya, Batik itu dicanting bukan diprint!”</span>
                </p>

                <div class="d-flex flex-wrap gap-3 align-items-center mt-4">
                    <button type="button" class="btn-hero-primary border-0" onclick="bookWorkshop('Batik Experience (Kelas Membatik 2 Jam)')">
                        Daftar Workshop
                    </button>
                    <a href="#shop" class="btn-hero-secondary">
                        Lihat Produk
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- C. MENGAPA KAMI                              -->
    <!-- ============================================ -->
    <section id="profile" class="section-padding" style="background: var(--bg-cool);">
        <div class="container">
            <h2 class="section-header-title text-center mb-5">Mengapa Kami?</h2>
            
            <div class="row g-5 align-items-center">
                <!-- Left: Mosaic Photo Cluster on Batik Pattern Frame (Match Reference Screenshot) -->
                <!-- Left: Line-Art Batik Frame with Dynamic 4-Photo Stack -->
                <div class="col-lg-6 reveal">
                    <div class="mosaic-collage-container">
                        <!-- Line-Art Batik Frame Banner Background (Garis-garis Outline Tanpa Diwarnai) -->
                        <div class="mosaic-batik-frame">
                            <img src="/assets/batik_pattern_frame.png" alt="Batik Line Art Pattern" class="mosaic-frame-img">
                        </div>

                        <!-- Energetic 4-Photo Overlapping Stack (Simpel, Lapang & Bersemangat) -->
                        <div class="mosaic-cluster">
                            <div class="mosaic-item item-1">
                                <img src="/assets/brand_profile.png" alt="Workshop Membatik">
                            </div>
                            <div class="mosaic-item item-2">
                                <img src="/assets/activity_1.png" alt="Proses Canting Batik">
                            </div>
                            <div class="mosaic-item item-3">
                                <img src="/assets/activity_2.png" alt="Kelas Membatik Inklusif">
                            </div>
                            <div class="mosaic-item item-4">
                                <img src="/assets/activity_3.png" alt="Hasil Batik Tulis">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Clean Text Narrative -->
                <div class="col-lg-6">
                    <span class="d-block text-accent fw-bold small mb-2" style="letter-spacing: 1.5px; text-transform: uppercase; font-size: 12px; color: var(--accent);">SEJARAH & REKAM JEJAK (2019 — 2025)</span>
                    <p style="font-size: 16px; color: var(--text-secondary); line-height: 1.8;" class="mb-4">
                        <strong>Rumah Batik Bintan</strong> dirintis sejak tahun <strong>2019</strong> dan mulai aktif berproduksi penuh pada tahun <strong>2025</strong> oleh <strong>Bapak Trimajniko (Miko)</strong>, perantau berbakat asal Yogyakarta. Pak Miko membawa dedikasi seni canting Jawa untuk dipadukan secara eksklusif dengan ragam corak budaya Melayu Kabupaten Bintan.
                    </p>
                    <p style="font-size: 16px; color: var(--text-secondary); line-height: 1.8;" class="mb-0">
                        Konsep yang kami tawarkan tidak hanya sekadar menjual produk pakaian batik berkualitas, melainkan menyajikan <strong>Batik Experience</strong> — pengalaman membatik interaktif eduwisata budaya inklusif yang melibatkan kawan disabilitas, pejuang kanker, serta para ibu lokal di Bintan.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- D. PRODUK TERLARIS                           -->
    <!-- ============================================ -->
    <section id="shop" class="products-section section-padding">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <h2 class="section-header-title mb-0" style="color: var(--white);">PRODUK TERLARIS</h2>
            </div>

            <div class="position-relative">
                <button class="swiper-nav-btn btn-prev" id="productPrev" aria-label="Previous">&#8249;</button>
                <button class="swiper-nav-btn btn-next" id="productNext" aria-label="Next">&#8250;</button>

            <div class="swiper productSwiper reveal">
                <div class="swiper-wrapper">

                    <!-- Product 1 -->
                    <div class="swiper-slide">
                        <div class="product-card">
                            <div class="product-image-wrap">
                                <img src="/assets/product_kimono_orange.png" alt="Kimono Batik Kontemporer Orange">
                            </div>
                            <div class="product-info-box">
                                <h5>Kimono Batik Tulis Orange</h5>
                                <div class="product-rating-price">
                                    <span class="small fw-semibold text-secondary"><i class="fas fa-star text-warning me-1"></i>5.0</span>
                                    <div class="product-price-tag">Rp 350.000</div>
                                </div>
                                <button type="button" class="btn btn-sm rounded-pill btn-order-product mt-3 w-100 fw-bold py-2" onclick="orderProduct('Kimono Batik Tulis Orange', 'Rp 350.000')" style="background: var(--accent); color: #fff; border: none; font-size: 13px;">Pesan Sekarang</button>
                            </div>
                        </div>
                    </div>

                    <!-- Product 2 -->
                    <div class="swiper-slide">
                        <div class="product-card">
                            <div class="product-image-wrap">
                                <img src="/assets/product_pouch.png" alt="Pouch Batik Kontemporer">
                            </div>
                            <div class="product-info-box">
                                <h5>Pouch Batik Tulis Kontemporer</h5>
                                <div class="product-rating-price">
                                    <span class="small fw-semibold text-secondary"><i class="fas fa-star text-warning me-1"></i>4.8</span>
                                    <div class="product-price-tag">Rp 75.000</div>
                                </div>
                                <button type="button" class="btn btn-sm rounded-pill btn-order-product mt-3 w-100 fw-bold py-2" onclick="orderProduct('Pouch Batik Tulis Kontemporer', 'Rp 75.000')" style="background: var(--accent); color: #fff; border: none; font-size: 13px;">Pesan Sekarang</button>
                            </div>
                        </div>
                    </div>

                    <!-- Product 3 -->
                    <div class="swiper-slide">
                        <div class="product-card">
                            <div class="product-image-wrap">
                                <img src="/assets/product_kemeja_blue.png" alt="Kemeja Batik Kontemporer Biru Dongker">
                            </div>
                            <div class="product-info-box">
                                <h5>Kemeja Batik Biru Dongker</h5>
                                <div class="product-rating-price">
                                    <span class="small fw-semibold text-secondary"><i class="fas fa-star text-warning me-1"></i>4.9</span>
                                    <div class="product-price-tag">Rp 350.000</div>
                                </div>
                                <button type="button" class="btn btn-sm rounded-pill btn-order-product mt-3 w-100 fw-bold py-2" onclick="orderProduct('Kemeja Batik Biru Dongker', 'Rp 350.000')" style="background: var(--accent); color: #fff; border: none; font-size: 13px;">Pesan Sekarang</button>
                            </div>
                        </div>
                    </div>

                    <!-- Product 4 -->
                    <div class="swiper-slide">
                        <div class="product-card">
                            <div class="product-image-wrap">
                                <img src="/assets/product_kemeja_black.png" alt="Kemeja Batik Kontemporer Hitam">
                            </div>
                            <div class="product-info-box">
                                <h5>Kemeja Batik Hitam Premium</h5>
                                <div class="product-rating-price">
                                    <span class="small fw-semibold text-secondary"><i class="fas fa-star text-warning me-1"></i>5.0</span>
                                    <div class="product-price-tag">Rp 450.000</div>
                                </div>
                                <button type="button" class="btn btn-sm rounded-pill btn-order-product mt-3 w-100 fw-bold py-2" onclick="orderProduct('Kemeja Batik Hitam Premium', 'Rp 450.000')" style="background: var(--accent); color: #fff; border: none; font-size: 13px;">Pesan Sekarang</button>
                            </div>
                        </div>
                    </div>

                    <!-- Product 5 -->
                    <div class="swiper-slide">
                        <div class="product-card">
                            <div class="product-image-wrap">
                                <img src="/assets/product_kemeja_pink.png" alt="Kemeja Batik Kontemporer Pink">
                            </div>
                            <div class="product-info-box">
                                <h5>Kemeja Batik Tulis Pink</h5>
                                <div class="product-rating-price">
                                    <span class="small fw-semibold text-secondary"><i class="fas fa-star text-warning me-1"></i>4.8</span>
                                    <div class="product-price-tag">Rp 350.000</div>
                                </div>
                                <button type="button" class="btn btn-sm rounded-pill btn-order-product mt-3 w-100 fw-bold py-2" onclick="orderProduct('Kemeja Batik Tulis Pink', 'Rp 350.000')" style="background: var(--accent); color: #fff; border: none; font-size: 13px;">Pesan Sekarang</button>
                            </div>
                        </div>
                    </div>

                    <!-- Product 6 -->
                    <div class="swiper-slide">
                        <div class="product-card">
                            <div class="product-image-wrap">
                                <img src="/assets/product_kimono_black.png" alt="Kimono Batik Kontemporer Hitam Premium">
                            </div>
                            <div class="product-info-box">
                                <h5>Kimono Batik Hitam Premium</h5>
                                <div class="product-rating-price">
                                    <span class="small fw-semibold text-secondary"><i class="fas fa-star text-warning me-1"></i>4.9</span>
                                    <div class="product-price-tag">Rp 550.000</div>
                                </div>
                                <button type="button" class="btn btn-sm rounded-pill btn-order-product mt-3 w-100 fw-bold py-2" onclick="orderProduct('Kimono Batik Hitam Premium', 'Rp 550.000')" style="background: var(--accent); color: #fff; border: none; font-size: 13px;">Pesan Sekarang</button>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="swiper-pagination mt-4"></div>
            </div>
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- E. WORKSHOP & VISI MISI                      -->
    <!-- ============================================ -->
    <section id="workshop" class="section-padding" style="background: linear-gradient(rgba(247,243,238,0.92), rgba(247,243,238,0.88)), url('/assets/activity_3.png'); background-size: cover; background-position: center;">
        <div class="container">
            <div class="row g-5">
                <!-- Left Column: Workshop & Partnership Cards -->
                <div class="col-lg-6 reveal">
                    <!-- Card 1: Batik Experience 2 Jam -->
                    <div class="workshop-card-bg-1 mb-4">
                        <span class="badge bg-warning text-dark px-3 py-1 rounded-pill mb-2 fw-bold" style="font-size: 11px; letter-spacing: 1px;">WISATA BUDAYA</span>
                        <h3 class="fw-bold mb-2" style="letter-spacing: 1px; text-transform: uppercase; font-size: 22px; text-shadow: 0 2px 8px rgba(0,0,0,0.5);">BATIK EXPERIENCE (DURASI ±2 JAM)</h3>
                        <p style="color: rgba(255,255,255,0.92); font-size: 14.5px;" class="mb-4">
                            Nikmati pengalaman unik eduwisata membatik khas Bintan bagi wisatawan dengan durasi ±2 jam. Belajar canting, pola, pewarnaan alami, hingga membawa pulang hasil karya batik milikmu sendiri.
                        </p>
                        <button type="button" class="btn-lihat-kelas border-0" onclick="bookWorkshop('Batik Experience (Kelas Membatik 2 Jam)')">RESERVASI KELAS</button>
                    </div>

                    <!-- Card 2: Kemitraan & Kerjasama -->
                    <div class="workshop-card-bg-2">
                        <h3 class="fw-bold mb-3" style="letter-spacing: 1px; text-transform: uppercase; font-size: 22px; text-shadow: 0 2px 8px rgba(0,0,0,0.5);">KERJASAMA & KEMITRAAN</h3>
                        <p style="color: rgba(255,255,255,0.92); font-size: 14.5px;" class="mb-4">
                            Kami terbuka bekerja sama dengan travel agent, instansi, hotel, serta komunitas dalam melestarikan eduwisata batik di Kepulauan Riau.
                        </p>
                        <a href="https://wa.me/6283165359785?text=Halo%20Rumah%20Batik%20Bintan,%20saya%20tertarik%20bekerja%20sama" target="_blank" class="btn-tanya-kami">HUBUNGI KAMI</a>
                    </div>
                </div>

                <!-- Right Column: Values & Accordion (Clean, Non-Redundant) -->
                <div class="col-lg-6 reveal">
                    <h3 class="fw-bold mb-4" style="letter-spacing: 0.5px; font-size: 22px; color: var(--primary);">NILAI & FILOSOFI SANGGAR</h3>

                    <!-- Accordion Visi Misi & HAKI Batik Manes -->
                    <div class="accordion" id="accordionVisiMisi">
                        <div class="accordion-item border-0 mb-3 border-bottom pb-2">
                            <h2 class="accordion-header" id="headingVisi">
                                <button class="accordion-button collapsed fw-bold bg-transparent text-dark shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseVisi" aria-expanded="false" aria-controls="collapseVisi" style="font-size: 17px; letter-spacing: 0.5px;">
                                    VISI SANGGAR
                                </button>
                            </h2>
                            <div id="collapseVisi" class="accordion-collapse collapse" aria-labelledby="headingVisi" data-bs-parent="#accordionVisiMisi">
                                <div class="accordion-body text-muted" style="font-size: 14.5px; line-height: 1.7;">
                                    "Menjadi pusat pembelajaran batik yang inovatif, berkelanjutan, dan berdaya lingkungan yang menginspirasi masyarakat untuk melestarikan seni batik Indonesia sambil mempromosikan praktik ramah lingkungan."
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-0 mb-3 border-bottom pb-2">
                            <h2 class="accordion-header" id="headingMisi">
                                <button class="accordion-button collapsed fw-bold bg-transparent text-dark shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMisi" aria-expanded="false" aria-controls="collapseMisi" style="font-size: 17px; letter-spacing: 0.5px;">
                                    MISI SANGGAR
                                </button>
                            </h2>
                            <div id="collapseMisi" class="accordion-collapse collapse" aria-labelledby="headingMisi" data-bs-parent="#accordionVisiMisi">
                                <div class="accordion-body text-muted" style="font-size: 14.5px; line-height: 1.7;">
                                    "Menyediakan program pendidikan dan pelatihan berkualitas untuk mengajarkan teknik-teknik pembuatan batik kepada masyarakat, baik pemula maupun yang berpengalaman dan memproduksi kain kain yang memiliki selera semua kalangan khususnya untuk anak muda."
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-0 mb-3">
                            <h2 class="accordion-header" id="headingManesIG">
                                <button class="accordion-button collapsed fw-bold bg-transparent text-dark shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseManesIG" aria-expanded="false" aria-controls="collapseManesIG" style="font-size: 17px; letter-spacing: 0.5px;">
                                    MOTIF BATIK MANES & INDIKASI GEOGRAFIS (IG)
                                </button>
                            </h2>
                            <div id="collapseManesIG" class="accordion-collapse collapse" aria-labelledby="headingManesIG" data-bs-parent="#accordionVisiMisi">
                                <div class="accordion-body text-muted" style="font-size: 14.5px; line-height: 1.7;">
                                    "Rumah Batik Bintan secara aktif mengembangkan dan mendorong motif khas <strong>Batik Manes</strong> untuk memperoleh perlindungan hukum <strong>Indikasi Geografis (IG)</strong> dari pemerintah sebagai warisan budaya dan kekayaan intelektual resmi khas Kabupaten Bintan."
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
                <h2 class="section-header-title text-center" style="font-size: 32px; font-weight: 600; color: var(--dark); letter-spacing: 0.5px;">EVENT & KEGIATAN</h2>
                <p class="text-muted mx-auto mb-0" style="font-size: 14px; color: #666; max-width: 620px;">Di sini kami menyelenggarakan berbagai acara menarik serta kegiatan eduwisata membatik yang diikuti oleh banyak orang.</p>
            </div>

            <div class="row g-4">
                <!-- Event Card 1 -->
                <div class="col-lg-6">
                    <div class="event-card">
                        <div class="event-img-wrap">
                            <img src="/assets/activity_1.png" alt="Workshop di Kostu">
                            <span class="event-year-badge">Tahun 2024</span>
                        </div>
                        <div class="event-content-box">
                            <div class="event-date-col">
                                <span class="event-month">MAY</span>
                                <span class="event-day">01</span>
                            </div>
                            <div class="event-info-col">
                                <h4>Workshop di Kostu</h4>
                                <p>Batik Workshop bersama dengan teman-teman muda yang telah berkarya dan membuat batik di kostu M Bloc</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Event Card 2 -->
                <div class="col-lg-6">
                    <div class="event-card">
                        <div class="event-img-wrap">
                            <img src="/assets/activity_2.png" alt="Workshop Hotel Darmawangsa">
                            <span class="event-year-badge">Tahun 2024</span>
                        </div>
                        <div class="event-content-box">
                            <div class="event-date-col">
                                <span class="event-month">APRIL</span>
                                <span class="event-day">30</span>
                            </div>
                            <div class="event-info-col">
                                <h4>Workshop Hotel Darmawangsa</h4>
                                <p>Workshop bersama dengan PT.MERCK dan mitra komunitas budaya Indonesia</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Event Card 3 -->
                <div class="col-lg-6">
                    <div class="event-card">
                        <div class="event-img-wrap">
                            <img src="/assets/activity_3.png" alt="Kelas Membatik Inklusif Bintan">
                            <span class="event-year-badge">Tahun 2024</span>
                        </div>
                        <div class="event-content-box">
                            <div class="event-date-col">
                                <span class="event-month">MARCH</span>
                                <span class="event-day">15</span>
                            </div>
                            <div class="event-info-col">
                                <h4>Kelas Membatik Inklusif Bintan</h4>
                                <p>Pelatihan dan edukasi batik tulis bagi teman disabilitas dan pejuang kanker di Bintan</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Event Card 4 -->
                <div class="col-lg-6">
                    <div class="event-card">
                        <div class="event-img-wrap">
                            <img src="/assets/workshop_event.png" alt="Pameran & Workshop Kebudayaan">
                            <span class="event-year-badge">Tahun 2023</span>
                        </div>
                        <div class="event-content-box">
                            <div class="event-date-col">
                                <span class="event-month">DEC</span>
                                <span class="event-day">20</span>
                            </div>
                            <div class="event-info-col">
                                <h4>Pameran & Workshop Kebudayaan</h4>
                                <p>Pameran mahakarya batik kontemporer dan kegiatan apresiasi seni batik Indonesia</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- G. FEEDBACK & FAQ (SIDE-BY-SIDE HARMONIOUS)  -->
    <!-- ============================================ -->
    <section id="contact" class="section-padding" style="background: linear-gradient(rgba(247,243,238,0.93), rgba(247,243,238,0.90)), url('/assets/activity_1.png'); background-size: cover; background-position: center;">
        <div class="container">
            <div class="row g-5 align-items-stretch">
                <!-- Left Column: Form Kontak & Feedback -->
                <div class="col-lg-6 reveal">
                    <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm h-100 border">
                        <div class="mb-4">
                            <span class="badge bg-warning bg-opacity-10 text-dark border px-3 py-1 rounded-pill fw-bold text-uppercase mb-2" style="font-size: 11px; letter-spacing: 1px;">Formulir Pesan</span>
                            <h3 class="fw-bold text-dark mb-1" style="font-size: 24px;">KIRIM PESAN & FEEDBACK</h3>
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
                            <h3 class="fw-bold text-dark mb-1" style="font-size: 24px;">PERTANYAAN UMUM (FAQ)</h3>
                            <p class="text-secondary small">Jawaban singkat atas pertanyaan yang sering diajukan pengunjung eduwisata.</p>
                        </div>

                        <div class="accordion accordion-custom" id="faqAccordion">
                            <div class="accordion-item border rounded-3 mb-3 shadow-sm">
                                <h2 class="accordion-header" id="faqHeading1">
                                    <button class="accordion-button fw-bold text-dark py-3" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse1" aria-expanded="true" aria-controls="faqCollapse1" style="font-size: 14px;">
                                        <div class="faq-icon-wrap"><i class="fas fa-clock"></i></div>
                                        <span>Berapa lama durasi program Batik Experience?</span>
                                    </button>
                                </h2>
                                <div id="faqCollapse1" class="accordion-collapse collapse show" aria-labelledby="faqHeading1" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-secondary small pt-1">
                                        Program Batik Experience berlangsung kurang lebih selama <strong>2 Jam (±2 Jam)</strong>. Peserta akan diajarkan teori singkat batik tulis, membuat pola, mencanting dengan lilin malam hangat, pewarnaan, hingga proses pelorodan.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item border rounded-3 mb-3 shadow-sm">
                                <h2 class="accordion-header" id="faqHeading2">
                                    <button class="accordion-button collapsed fw-bold text-dark py-3" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse2" aria-expanded="false" aria-controls="faqCollapse2" style="font-size: 14px;">
                                        <div class="faq-icon-wrap"><i class="fas fa-users"></i></div>
                                        <span>Apakah pemula & anak-anak bisa ikut?</span>
                                    </button>
                                </h2>
                                <div id="faqCollapse2" class="accordion-collapse collapse" aria-labelledby="faqHeading2" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-secondary small pt-1">
                                        Sangat bisa! Program eduwisata membatik kami dirancang inklusif dan ramah untuk semua usia, mulai dari anak sekolah, wisatawan keluarga, hingga rombongan perusahaan. Instruktur kami akan mendampingi langkah demi langkah.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item border rounded-3 mb-3 shadow-sm">
                                <h2 class="accordion-header" id="faqHeading3">
                                    <button class="accordion-button collapsed fw-bold text-dark py-3" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse3" aria-expanded="false" aria-controls="faqCollapse3" style="font-size: 14px;">
                                        <div class="faq-icon-wrap"><i class="fab fa-whatsapp"></i></div>
                                        <span>Bagaimana cara memesan produk batik?</span>
                                    </button>
                                </h2>
                                <div id="faqCollapse3" class="accordion-collapse collapse" aria-labelledby="faqHeading3" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-secondary small pt-1">
                                        Anda dapat mengeklik tombol "Pesan via WhatsApp" pada katalog produk. Tim kami akan langsung mengonfirmasi ketersediaan stok, ukuran, dan opsi pengiriman ke lokasi Anda.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item border rounded-3 mb-3 shadow-sm">
                                <h2 class="accordion-header" id="faqHeading4">
                                    <button class="accordion-button collapsed fw-bold text-dark py-3" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse4" aria-expanded="false" aria-controls="faqCollapse4" style="font-size: 14px;">
                                        <div class="faq-icon-wrap"><i class="fas fa-gift"></i></div>
                                        <span>Apakah hasil karya boleh dibawa pulang?</span>
                                    </button>
                                </h2>
                                <div id="faqCollapse4" class="accordion-collapse collapse" aria-labelledby="faqHeading4" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-secondary small pt-1">
                                        Ya, 100% karya batik tulis buatan tangan Anda selama kelas Batik Experience dapat langsung dibawa pulang sebagai kenang-kenangan edukatif khas Bintan.
                                    </div>
                                </div>
                            </div>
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
                                <a href="https://wa.me/6283165359785" target="_blank" class="fw-bold text-dark text-decoration-none" style="font-size: 14px;">+62 831-6535-9785</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center justify-content-center gap-3">
                            <div class="faq-icon-wrap my-0"><i class="far fa-envelope"></i></div>
                            <div class="text-start">
                                <small class="text-muted d-block fw-semibold" style="font-size: 11px; letter-spacing: 0.5px;">EMAIL SANGGAR</small>
                                <a href="mailto:rumahbatikbintan.official@gmail.com" class="fw-bold text-dark text-decoration-none" style="font-size: 14px;">rumahbatikbintan.official@gmail.com</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center justify-content-center gap-3">
                            <div class="faq-icon-wrap my-0"><i class="fas fa-map-marker-alt"></i></div>
                            <div class="text-start">
                                <small class="text-muted d-block fw-semibold" style="font-size: 11px; letter-spacing: 0.5px;">LOKASI SANGGAR</small>
                                <span class="fw-bold text-dark d-block" style="font-size: 13px;">Desa Wisata Ekang Anculai, Kec. Teluk Sebong, Kabupaten Bintan, Kepulauan Riau 29152</span>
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
            src="https://maps.google.com/maps?q=Rumah+Batik+Bintan+Desa+Wisata+Ekang+Anculai+Bintan&t=&z=14&ie=UTF8&iwloc=&output=embed" 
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
    <!-- FOOTER (100% Referensi)                     -->
    <!-- ============================================ -->
    <footer class="main-footer">
        <div class="container">
            <div class="text-center mb-4">
                <img src="/assets/logo_rbb_cropped.png" alt="Rumah Batik Bintan" class="footer-logo-img">
                <h3 class="footer-logo-title mt-2">Rumah Batik Bintan</h3>
            </div>

            <div class="footer-social-icons">
                <a href="https://instagram.com" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="https://youtube.com" target="_blank" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                <a href="https://wa.me/6283165359785" target="_blank" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                <a href="mailto:rumahbatikbintan.official@gmail.com" aria-label="Email"><i class="far fa-envelope"></i></a>
                <a href="https://facebook.com" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            </div>

            <div class="footer-nav-links">
                <a href="#home">Beranda</a>
                <a href="#profile">Profil</a>
                <a href="#workshop">Workshop</a>
                <a href="#shop">Produk</a>
                <a href="#events">Event</a>
                <a href="#contact">Kontak</a>
            </div>

            <p class="mb-0 text-white-50" style="font-size: 13.5px;">
                Rumah Batik Bintan Copyright © 2026
            </p>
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
        var form = document.getElementById('feedbackForm');
        var submitBtn = document.getElementById('submitBtn');
        var btnText = document.getElementById('btnText');
        var btnSpinner = document.getElementById('btnSpinner');
        var btnIcon = document.getElementById('btnIcon');
        var modal = document.getElementById('successModal');
        var modalClose = document.getElementById('modalCloseBtn');

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            var name = document.getElementById('fullname').value.trim();
            var email = document.getElementById('email').value.trim();
            var subjectEl = document.getElementById('subject');
            var subject = subjectEl ? subjectEl.value.trim() : '';
            var msg = document.getElementById('message').value.trim();

            if (!name || !email || !subject || !msg) {
                alert('Mohon lengkapi semua field.');
                return;
            }

            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                alert('Mohon masukkan email yang valid.');
                return;
            }

            submitBtn.disabled = true;
            btnText.textContent = 'Mengirim...';
            btnSpinner.style.display = 'inline-block';
            btnIcon.style.display = 'none';

            setTimeout(function () {
                submitBtn.disabled = false;
                btnText.textContent = 'KIRIM';
                btnSpinner.style.display = 'none';
                btnIcon.style.display = 'inline';
                
                var textMessage = encodeURIComponent("Halo Rumah Batik Bintan, nama saya " + name + " (" + email + "). Subjek: " + subject + ". Pesan: " + msg);
                window.open("https://wa.me/6283165359785?text=" + textMessage, "_blank");

                form.reset();
                if (modal) {
                    modal.classList.add('show');
                    document.body.style.overflow = 'hidden';
                }
            }, 1000);
        });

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
            window.open("https://wa.me/6283165359785?text=" + textMsg, "_blank");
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
                window.open("https://wa.me/6283165359785?text=" + textMsg, "_blank");
            }
        };

        window.handleWorkshopSubmit = function(e) {
            e.preventDefault();
            var name = document.getElementById('ws_name').value;
            var phone = document.getElementById('ws_phone').value;
            var date = document.getElementById('ws_date').value;
            var participants = document.getElementById('ws_participants').value;
            var pkg = document.getElementById('ws_package').value;

            var textMsg = encodeURIComponent("Halo Rumah Batik Bintan, saya mendaftar workshop " + pkg + ".\n\n• Nama: " + name + "\n• No WA: " + phone + "\n• Tanggal Datang: " + date + "\n• Peserta: " + participants + " orang.\n\nMohon konfirmasi reservasi tempat.");
            
            var modalEl = document.getElementById('workshopBookingModal');
            if (modalEl && typeof bootstrap !== 'undefined') {
                var modal = bootstrap.Modal.getInstance(modalEl);
                if (modal) modal.hide();
            }

            window.open("https://wa.me/6283165359785?text=" + textMsg, "_blank");
        };

    })();
    </script>

    <!-- Floating WhatsApp Button (Pemesanan & Tanya Jawab) -->
    <a href="https://wa.me/6283165359785?text=Halo%20Rumah%20Batik%20Bintan,%20saya%20tertarik%20bertanya%20mengenai%20produk%20dan%20workshop" target="_blank" class="btn-wa-float" aria-label="Chat WhatsApp Pemesanan">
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
