<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password — Rumah Batik Bintan</title>

    <!-- Google Fonts: Montserrat & Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --primary: #0f172a;
            --primary-dark: #090d16;
            --accent: #c59b27;
            --accent-dark: #a6801c;
            --accent-warm: #d4af37;
            --dark: #0f172a;
            --white: #ffffff;
            --gray-400: #94a3b8;
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Montserrat', 'Poppins', sans-serif !important;
            background-color: var(--primary-dark);
            color: #ffffff;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .portal-container {
            min-height: 100vh;
            display: flex;
            width: 100%;
        }

        .portal-brand-pane {
            flex: 1.15;
            background: linear-gradient(135deg, rgba(14, 16, 20, 0.85) 0%, rgba(10, 12, 15, 0.94) 100%), url('/assets/hero_photo.png');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 60px;
            position: relative;
            border-right: 1px solid rgba(217, 119, 6, 0.25);
        }

        .portal-brand-pane::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-image: url('/assets/batik_megamendung_bg.png');
            background-size: 300px auto;
            opacity: 0.12;
            pointer-events: none;
        }

        .brand-pane-top { position: relative; z-index: 2; }
        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(217, 119, 6, 0.16);
            border: 1px solid rgba(217, 119, 6, 0.4);
            color: var(--accent-warm);
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 7px 18px;
            border-radius: 50px;
        }

        .brand-badge span { width: 6px; height: 6px; border-radius: 50%; background: var(--accent-warm); }
        .brand-pane-body { position: relative; z-index: 2; max-width: 520px; }
        .brand-pane-logo { height: 75px; width: auto; object-fit: contain; margin-bottom: 24px; filter: drop-shadow(0 4px 15px rgba(0,0,0,0.6)); }
        .brand-quote-title { font-size: 32px; font-weight: 800; line-height: 1.3; color: #ffffff; margin-bottom: 16px; letter-spacing: -0.5px; }
        .brand-quote-text { font-size: 15px; color: rgba(255, 255, 255, 0.78); line-height: 1.7; font-style: italic; }
        .brand-pane-footer { position: relative; z-index: 2; font-size: 12px; color: rgba(255, 255, 255, 0.45); }

        .portal-form-pane {
            flex: 0.95;
            background: #16191f;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px 50px;
            position: relative;
        }

        .form-box { width: 100%; max-width: 380px; }
        .form-header { margin-bottom: 32px; }
        .mobile-brand-logo { height: 55px; width: auto; object-fit: contain; margin-bottom: 20px; display: none; }
        .form-title { font-size: 24px; font-weight: 800; color: #ffffff; letter-spacing: 0.5px; margin-bottom: 6px; }
        .form-subtitle { font-size: 13px; color: var(--gray-400); font-weight: 400; line-height: 1.6; }

        .field-group { margin-bottom: 22px; }
        .field-label { font-size: 12.5px; font-weight: 600; color: rgba(255, 255, 255, 0.9); margin-bottom: 8px; display: block; }

        .input-container { position: relative; }
        .input-icon-left { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--gray-400); font-size: 14px; pointer-events: none; }

        .form-input {
            width: 100%;
            background: rgba(255, 255, 255, 0.05) !important;
            border: 1.5px solid rgba(255, 255, 255, 0.12) !important;
            color: #ffffff !important;
            border-radius: 12px !important;
            padding: 13px 16px 13px 44px !important;
            font-size: 13.5px !important;
            font-weight: 500 !important;
            transition: var(--transition) !important;
        }

        .form-input:focus {
            border-color: var(--accent) !important;
            background: rgba(255, 255, 255, 0.08) !important;
            box-shadow: 0 0 0 4px rgba(197, 155, 39, 0.2) !important;
        }

        .btn-portal-submit {
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%);
            color: #ffffff !important;
            border: 1px solid rgba(196, 123, 43, 0.35);
            padding: 14px 20px;
            border-radius: 50px;
            font-size: 13.5px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            width: 100%;
            transition: var(--transition);
            box-shadow: 0 6px 20px rgba(196, 123, 43, 0.35);
            margin-top: 10px;
            cursor: pointer;
        }

        .btn-portal-submit:hover {
            background: linear-gradient(135deg, var(--accent-warm) 0%, var(--accent) 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(196, 123, 43, 0.5);
        }

        .alert-box-danger {
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #fca5a5;
            border-radius: 10px;
            font-size: 13px;
            padding: 12px 16px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .back-to-login {
            margin-top: 24px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--gray-400);
            font-size: 13px;
            text-decoration: none;
            transition: var(--transition);
        }

        .back-to-login:hover { color: var(--accent-warm); }

        @media (max-width: 991.98px) {
            .portal-brand-pane { display: none; }
            .portal-form-pane { flex: 1; padding: 40px 24px; }
            .mobile-brand-logo { display: block; }
        }

        @media (max-width: 575.98px) {
            .portal-form-pane { padding: 30px 16px; }
            .portal-form-pane h2 { font-size: 22px; }
            .portal-form-pane p { font-size: 13px; }
            .mobile-brand-logo img { height: 50px; }
            .form-control { font-size: 14px; padding: 12px 14px; }
        }
    </style>
</head>
<body>

    <div class="portal-container">
        <!-- Left Side: Brand Showcase -->
        <div class="portal-brand-pane">
            <div class="brand-pane-top">
                <div class="brand-badge">
                    <span></span> Sanggar Ekang Anculai • Bintan
                </div>
            </div>

            <div class="brand-pane-body">
                <img src="/assets/logo_rbb_cropped.png" alt="Rumah Batik Bintan Logo" class="brand-pane-logo">
                <h1 class="brand-quote-title">Lupa Password Admin</h1>
                <p class="brand-quote-text">“Verifikasi alamat email pengelola resmi yang terdaftar untuk membuat password akses baru.”</p>
            </div>

            <div class="brand-pane-footer">
                &copy; {{ date('Y') }} Rumah Batik Bintan. Systems Secured.
            </div>
        </div>

        <!-- Right Side: Form Pane -->
        <div class="portal-form-pane">
            <div class="form-box">
                <div class="form-header">
                    <img src="/assets/logo_rbb_cropped.png" alt="Rumah Batik Bintan Logo" class="mobile-brand-logo">
                    <h2 class="form-title">Verifikasi Email</h2>
                    <p class="form-subtitle">Masukkan email resmi admin untuk mereset password</p>
                </div>

                @if(session('error'))
                <div class="alert-box-danger">
                    <i class="fas fa-exclamation-circle text-danger fs-5 flex-shrink-0"></i>
                    <div>{{ session('error') }}</div>
                </div>
                @endif

                <form action="{{ route('admin.forgot.submit') }}" method="POST">
                    @csrf
                    <div class="field-group">
                        <label for="email" class="field-label">Email Resmi Admin Terdaftar</label>
                        <div class="input-container">
                            <i class="fas fa-envelope input-icon-left"></i>
                            <input type="email" name="email" id="email" class="form-input" placeholder="contoh: officialrumahbatik@gmail.com" value="{{ old('email') }}" required autofocus>
                        </div>
                    </div>

                    <button type="submit" class="btn-portal-submit">
                        <i class="fas fa-paper-plane me-2"></i> Verifikasi Email & Lanjut
                    </button>
                </form>

                <a href="{{ route('admin.login') }}" class="back-to-login">
                    <i class="fas fa-arrow-left"></i> Kembali ke Halaman Login Admin
                </a>
            </div>
        </div>
    </div>

</body>
</html>
