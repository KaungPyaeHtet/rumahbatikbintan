<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — Rumah Batik Bintan</title>
    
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
            --primary: #1e2229;
            --primary-dark: #14171c;
            --accent: #d97706;
            --accent-dark: #b45309;
            --accent-warm: #fbbf24;
            --dark: #1c1e21;
            --bg-cool: #f4f6f8;
            --white: #ffffff;
            --gray-100: #f7f8f9;
            --gray-200: #e9ecef;
            --gray-300: #dee2e6;
            --text-secondary: #57606a;
            --radius-md: 14px;
            --shadow-card: 0 4px 20px rgba(0, 0, 0, 0.05);
            --transition: all 0.25s ease-in-out;
        }

        body {
            font-family: 'Montserrat', 'Poppins', sans-serif !important;
            background: var(--bg-cool);
            color: var(--dark);
            min-height: 100vh;
        }

        /* Sidebar Navigation */
        .admin-sidebar {
            width: 270px;
            background: var(--primary-dark);
            color: rgba(255, 255, 255, 0.85);
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 25px rgba(0, 0, 0, 0.15);
        }

        .sidebar-brand {
            padding: 24px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-brand img {
            height: 38px;
            width: auto;
        }

        .sidebar-brand span {
            font-size: 14.5px;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #ffffff;
        }

        .sidebar-menu {
            padding: 16px 12px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex-grow: 1;
            overflow-y: auto;
        }

        .sidebar-menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 16px;
            border-radius: 10px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
            cursor: pointer;
        }

        .sidebar-menu-item:hover, .sidebar-menu-item.active {
            background: rgba(217, 119, 6, 0.16);
            color: var(--accent-warm);
            border-left: 3.5px solid var(--accent);
        }

        .sidebar-menu-item i {
            font-size: 15px;
            width: 20px;
            text-align: center;
        }

        /* Main Content */
        .admin-main {
            margin-left: 270px;
            padding: 30px;
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            background: #ffffff;
            padding: 18px 28px;
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-card);
            border: 1px solid var(--gray-200);
        }

        .admin-header h4 {
            font-size: 19px;
            font-weight: 800;
            margin: 0;
            color: var(--primary);
        }

        /* Section Display Tabs */
        .dashboard-tab-content {
            display: none;
        }

        .dashboard-tab-content.active {
            display: block;
            animation: fadeIn 0.25s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Stat Cards */
        .stat-card {
            background: #ffffff;
            border-radius: var(--radius-md);
            padding: 22px 24px;
            border: 1px solid var(--gray-200);
            box-shadow: var(--shadow-card);
            transition: var(--transition);
            height: 100%;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            border-color: var(--accent);
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            margin-bottom: 12px;
        }

        .stat-icon.gold { background: rgba(217, 119, 6, 0.12); color: var(--accent); }
        .stat-icon.dark { background: rgba(30, 34, 41, 0.1); color: var(--primary); }
        .stat-icon.green { background: rgba(16, 185, 129, 0.1); color: #10b981; }

        .stat-number {
            font-size: 26px;
            font-weight: 800;
            color: var(--dark);
            line-height: 1.2;
        }

        .stat-label {
            font-size: 12.5px;
            color: var(--text-secondary);
            font-weight: 500;
        }

        /* Custom Cards */
        .card-custom {
            background: #ffffff;
            border-radius: var(--radius-md);
            border: 1px solid var(--gray-200);
            box-shadow: var(--shadow-card);
            margin-bottom: 30px;
            overflow: hidden;
        }

        .card-header-custom {
            padding: 18px 24px;
            background: #ffffff;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header-custom h5 {
            font-size: 16px;
            font-weight: 700;
            margin: 0;
            color: var(--primary);
        }

        /* Media Card Preview */
        .media-preview-card {
            background: #f8f9fa;
            border: 1px solid var(--gray-200);
            border-radius: 12px;
            padding: 14px;
            transition: var(--transition);
        }

        .media-preview-card:hover {
            border-color: var(--accent);
            background: #ffffff;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        }

        .media-thumb-img {
            width: 100%;
            height: 130px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
            border: 1px solid var(--gray-200);
        }

        /* Tables */
        .table-custom {
            margin: 0;
            font-size: 13.5px;
        }

        .table-custom th {
            background: var(--gray-100);
            color: var(--text-secondary);
            font-weight: 700;
            text-transform: uppercase;
            font-size: 11.5px;
            letter-spacing: 0.8px;
            padding: 14px 20px;
            border-bottom: 1px solid var(--gray-200);
        }

        .table-custom td {
            padding: 16px 20px;
            vertical-align: middle;
            color: var(--dark);
            border-bottom: 1px solid var(--gray-200);
        }

        .product-thumb {
            width: 45px;
            height: 45px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid var(--gray-200);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--accent) !important;
            box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.15) !important;
            background-color: #ffffff !important;
        }

        /* Buttons */
        .btn-accent {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            color: #ffffff !important;
            border: none;
            padding: 9px 20px;
            border-radius: 50px;
            font-size: 12.5px;
            font-weight: 600;
            transition: var(--transition);
            box-shadow: 0 4px 12px rgba(217, 119, 6, 0.25);
        }

        .btn-accent:hover {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(217, 119, 6, 0.4);
        }

        .btn-action {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--gray-300);
            background: #ffffff;
            color: var(--text-secondary);
            font-size: 12px;
            transition: var(--transition);
            text-decoration: none;
        }

        .btn-action:hover {
            background: var(--primary);
            color: #ffffff;
            border-color: var(--primary);
        }

        @media (max-width: 991.98px) {
            .admin-sidebar { width: 80px; }
            .sidebar-brand span, .sidebar-menu-item span { display: none; }
            .admin-main { margin-left: 80px; padding: 20px; }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        <div class="sidebar-brand">
            <img src="/assets/logo_rbb_cropped.png" alt="Rumah Batik Bintan">
            <span>Rumah Batik Bintan</span>
        </div>
        <nav class="sidebar-menu">
            <a onclick="switchTab('overview')" id="menu-overview" class="sidebar-menu-item active">
                <i class="fas fa-chart-pie"></i>
                <span>Ringkasan Overview</span>
            </a>
            <a onclick="switchTab('media-manager')" id="menu-media-manager" class="sidebar-menu-item">
                <i class="fas fa-images"></i>
                <span>Kelola Gambar & Media</span>
            </a>
            <a onclick="switchTab('content-editor')" id="menu-content-editor" class="sidebar-menu-item">
                <i class="fas fa-pen-nib"></i>
                <span>Kelola Teks & Konten</span>
            </a>
            <a onclick="switchTab('faqs-manager')" id="menu-faqs-manager" class="sidebar-menu-item">
                <i class="fas fa-question-circle"></i>
                <span>Kelola FAQ (Pertanyaan)</span>
            </a>
            <a onclick="switchTab('events-manager')" id="menu-events-manager" class="sidebar-menu-item">
                <i class="fas fa-calendar-star"></i>
                <span>Event & Kegiatan</span>
            </a>
            <a onclick="switchTab('products-table')" id="menu-products-table" class="sidebar-menu-item">
                <i class="fas fa-tshirt"></i>
                <span>Katalog Produk</span>
            </a>
            <a onclick="switchTab('reservations-table')" id="menu-reservations-table" class="sidebar-menu-item">
                <i class="fas fa-user-check"></i>
                <span>Reservasi Workshop</span>
            </a>
            <a onclick="switchTab('messages-table')" id="menu-messages-table" class="sidebar-menu-item">
                <i class="fas fa-envelope-open-text"></i>
                <span>Pesan Masuk</span>
            </a>
            <a onclick="switchTab('security-settings')" id="menu-security-settings" class="sidebar-menu-item">
                <i class="fas fa-shield-alt"></i>
                <span>Keamanan & Password</span>
            </a>
            <a href="/" class="sidebar-menu-item mt-auto text-warning">
                <i class="fas fa-external-link-alt"></i>
                <span>Ke Website Utama</span>
            </a>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="admin-main">
        <!-- HEADER TOPBAR -->
        <header class="admin-header">
            <div>
                <h4 id="page-title">RINGKASAN OVERVIEW</h4>
                <small class="text-muted" id="page-subtitle">Kelola Seluruh Konten, Gambar, Produk & Event Sanggar Rumah Batik Bintan</small>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="/" target="_blank" class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-semibold" style="font-size: 12px;">
                    <i class="fas fa-globe me-1"></i> Lihat Frontend
                </a>
                <div class="d-flex align-items-center gap-2 border-start ps-3 me-2">
                    <div class="rounded-circle bg-dark text-white d-flex align-items-center justify-content-center fw-bold" style="width: 36px; height: 36px; font-size: 13px;">
                        M
                    </div>
                    <div>
                        <strong class="d-block text-dark" style="font-size: 12.5px;">Pak Miko</strong>
                        <small class="text-muted d-block" style="font-size: 10.5px;">Admin Sanggar</small>
                    </div>
                </div>
                <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-semibold" style="font-size: 12px;" title="Keluar dari Admin Dashboard">
                        <i class="fas fa-sign-out-alt me-1"></i> Keluar
                    </button>
                </form>
            </div>
        </header>

        <!-- TAB 1: OVERVIEW & STATS -->
        <div id="tab-overview" class="dashboard-tab-content active">
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon gold"><i class="fas fa-tshirt"></i></div>
                        <div class="stat-number">{{ $stats['total_products'] }}</div>
                        <div class="stat-label">Produk Batik Aktif</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon dark"><i class="fas fa-calendar-star"></i></div>
                        <div class="stat-number">{{ $stats['total_events'] }}</div>
                        <div class="stat-label">Event & Kegiatan</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon gold"><i class="fas fa-question-circle"></i></div>
                        <div class="stat-number">{{ $stats['total_faqs'] }}</div>
                        <div class="stat-label">Item FAQ Aktif</div>
                    </div>
                </div>
            </div>

            <!-- Quick Action Cards Grid -->
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="card-custom p-4 text-center h-100">
                        <i class="fas fa-images fs-1 mb-3" style="color: var(--accent);"></i>
                        <h6 class="fw-bold text-dark">Kelola Gambar & Banner</h6>
                        <p class="small text-muted mb-3">Ganti foto hero, mosaic profil, dan latar belakang section sanggar.</p>
                        <button type="button" class="btn btn-sm btn-outline-dark rounded-pill px-4" onclick="switchTab('media-manager')">Buka Media Manager</button>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-custom p-4 text-center h-100">
                        <i class="fas fa-pen-nib fs-1 mb-3" style="color: var(--accent);"></i>
                        <h6 class="fw-bold text-dark">Kelola Teks & Konten</h6>
                        <p class="small text-muted mb-3">Ubah judul banner, slogan khas sanggar, profil sanggar, dan kontak resmi.</p>
                        <button type="button" class="btn btn-sm btn-outline-dark rounded-pill px-4" onclick="switchTab('content-editor')">Buka CMS Text Editor</button>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-custom p-4 text-center h-100">
                        <i class="fas fa-question-circle fs-1 mb-3" style="color: var(--accent);"></i>
                        <h6 class="fw-bold text-dark">Kelola Pertanyaan FAQ</h6>
                        <p class="small text-muted mb-3">Tambah, edit, atau hapus pertanyaan umum eduwisata membatik.</p>
                        <button type="button" class="btn btn-sm btn-outline-dark rounded-pill px-4" onclick="switchTab('faqs-manager')">Buka FAQ Manager</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: KELOLA GAMBAR & MEDIA -->
        <div id="tab-media-manager" class="dashboard-tab-content">
            <div class="card-custom mb-4">
                <div class="card-header-custom">
                    <h5><i class="fas fa-images me-2" style="color: var(--accent);"></i>Kelola Gambar & Media (Banner, Mosaic Profil & Logo)</h5>
                    <button type="button" class="btn-accent" onclick="showToast('Berhasil! Foto banner dan mosaic profil telah diperbarui.')">
                        <i class="fas fa-save me-1"></i> Simpan Perubahan Media
                    </button>
                </div>
                <div class="p-4">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="media-preview-card">
                                <label class="form-label small fw-bold text-dark mb-2">1. Logo Resmi Sanggar (Navbar & Footer)</label>
                                <img src="{{ $mediaAssets['site_logo'] }}" alt="Site Logo" class="media-thumb-img" style="object-fit: contain; background: #ffffff;">
                                <input type="text" class="form-control form-control-sm mb-2" value="{{ $mediaAssets['site_logo'] }}">
                                <input type="file" class="form-control form-control-sm" accept="image/*">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="media-preview-card">
                                <label class="form-label small fw-bold text-dark mb-2">2. Foto Banner Utama (Hero Background)</label>
                                <img src="{{ $mediaAssets['hero_bg'] }}" alt="Hero Background" class="media-thumb-img">
                                <input type="text" class="form-control form-control-sm mb-2" value="{{ $mediaAssets['hero_bg'] }}">
                                <input type="file" class="form-control form-control-sm" accept="image/*">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="media-preview-card">
                                <label class="form-label small fw-bold text-dark mb-2">3. Frame Motif Batik Line-Art</label>
                                <img src="{{ $mediaAssets['about_frame'] }}" alt="Pattern Frame" class="media-thumb-img">
                                <input type="text" class="form-control form-control-sm mb-2" value="{{ $mediaAssets['about_frame'] }}">
                                <input type="file" class="form-control form-control-sm" accept="image/*">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="media-preview-card">
                                <label class="form-label small fw-bold text-dark mb-2">4. Mosaic 1 (Profil Sanggar)</label>
                                <img src="{{ $mediaAssets['about_mosaic_1'] }}" alt="Mosaic 1" class="media-thumb-img">
                                <input type="text" class="form-control form-control-sm mb-2" value="{{ $mediaAssets['about_mosaic_1'] }}">
                                <input type="file" class="form-control form-control-sm" accept="image/*">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="media-preview-card">
                                <label class="form-label small fw-bold text-dark mb-2">5. Mosaic 2 (Proses Canting)</label>
                                <img src="{{ $mediaAssets['about_mosaic_2'] }}" alt="Mosaic 2" class="media-thumb-img">
                                <input type="text" class="form-control form-control-sm mb-2" value="{{ $mediaAssets['about_mosaic_2'] }}">
                                <input type="file" class="form-control form-control-sm" accept="image/*">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="media-preview-card">
                                <label class="form-label small fw-bold text-dark mb-2">6. Mosaic 3 (Kelas Inklusif)</label>
                                <img src="{{ $mediaAssets['about_mosaic_3'] }}" alt="Mosaic 3" class="media-thumb-img">
                                <input type="text" class="form-control form-control-sm mb-2" value="{{ $mediaAssets['about_mosaic_3'] }}">
                                <input type="file" class="form-control form-control-sm" accept="image/*">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="media-preview-card">
                                <label class="form-label small fw-bold text-dark mb-2">7. Mosaic 4 (Hasil Karya)</label>
                                <img src="{{ $mediaAssets['about_mosaic_4'] }}" alt="Mosaic 4" class="media-thumb-img">
                                <input type="text" class="form-control form-control-sm mb-2" value="{{ $mediaAssets['about_mosaic_4'] }}">
                                <input type="file" class="form-control form-control-sm" accept="image/*">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="media-preview-card">
                                <label class="form-label small fw-bold text-dark mb-2">8. Background Kartu Wisata Budaya (Batik Experience ±2 Jam)</label>
                                <img src="{{ $mediaAssets['workshop_bg_1'] }}" alt="Background Kartu Workshop 1" class="media-thumb-img" style="height: 140px; object-fit: cover;">
                                <div class="mt-2">
                                    <label class="form-label small text-muted mb-1" style="font-size: 11px;">URL Foto / File Gambar Baru:</label>
                                    <input type="text" class="form-control form-control-sm mb-2" value="{{ $mediaAssets['workshop_bg_1'] }}" placeholder="URL Gambar Background...">
                                    <input type="file" class="form-control form-control-sm" accept="image/*">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="media-preview-card">
                                <label class="form-label small fw-bold text-dark mb-2">9. Background Kartu Kerjasama & Kemitraan</label>
                                <img src="{{ $mediaAssets['workshop_bg_2'] }}" alt="Background Kartu Workshop 2" class="media-thumb-img" style="height: 140px; object-fit: cover;">
                                <div class="mt-2">
                                    <label class="form-label small text-muted mb-1" style="font-size: 11px;">URL Foto / File Gambar Baru:</label>
                                    <input type="text" class="form-control form-control-sm mb-2" value="{{ $mediaAssets['workshop_bg_2'] }}" placeholder="URL Gambar Background...">
                                    <input type="file" class="form-control form-control-sm" accept="image/*">
                                </div>
                            </div>
                        </div>

                        <!-- Card 10: Background Latar Belakang Utama Seksi Workshop & Filosofi Sanggar -->
                        <div class="col-md-4">
                            <div class="media-preview-card">
                                <label class="form-label small fw-bold text-dark mb-2">10. Foto Latar Seksi Workshop & Filosofi</label>
                                <img src="{{ $mediaAssets['workshop_main_bg'] }}" alt="Background Seksi Workshop" class="media-thumb-img" style="height: 140px; object-fit: cover;">
                                <div class="mt-2">
                                    <label class="form-label small text-muted mb-1" style="font-size: 11px;">URL Foto Latar Utama:</label>
                                    <input type="text" class="form-control form-control-sm mb-2" value="{{ $mediaAssets['workshop_main_bg'] }}" placeholder="URL Gambar Latar Seksi...">
                                    <input type="file" class="form-control form-control-sm" accept="image/*">
                                </div>
                            </div>
                        </div>

                        <!-- Card 11: Latar Belakang Motif Megamendung Katalog Produk -->
                        <div class="col-md-4">
                            <div class="media-preview-card">
                                <label class="form-label small fw-bold text-dark mb-2">11. Latar Motif Megamendung Katalog Produk</label>
                                <img src="{{ $mediaAssets['products_bg'] }}" alt="Background Megamendung Produk" class="media-thumb-img" style="height: 140px; object-fit: cover; background: #1a1e24;">
                                <div class="mt-2">
                                    <label class="form-label small text-muted mb-1" style="font-size: 11px;">URL Motif Megamendung:</label>
                                    <input type="text" class="form-control form-control-sm mb-2" value="{{ $mediaAssets['products_bg'] }}" placeholder="URL Motif Megamendung...">
                                    <input type="file" class="form-control form-control-sm" accept="image/*">
                                </div>
                            </div>
                        </div>

                        <!-- Card 12: Background Seksi Kontak & FAQ -->
                        <div class="col-md-4">
                            <div class="media-preview-card">
                                <label class="form-label small fw-bold text-dark mb-2">12. Foto Latar Seksi FAQ & Form Kontak</label>
                                <img src="{{ $mediaAssets['contact_bg'] }}" alt="Background Seksi Kontak" class="media-thumb-img" style="height: 140px; object-fit: cover;">
                                <div class="mt-2">
                                    <label class="form-label small text-muted mb-1" style="font-size: 11px;">URL Foto Latar Kontak:</label>
                                    <input type="text" class="form-control form-control-sm mb-2" value="{{ $mediaAssets['contact_bg'] }}" placeholder="URL Foto Latar Kontak...">
                                    <input type="file" class="form-control form-control-sm" accept="image/*">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 3: KELOLA TEKS & KONTEN -->
        <div id="tab-content-editor" class="dashboard-tab-content">
            <div class="card-custom mb-4">
                <div class="card-header-custom">
                    <h5><i class="fas fa-pen-nib me-2" style="color: var(--accent);"></i>Kelola Teks & Copywriting Website</h5>
                    <button type="button" class="btn-accent" onclick="showToast('Berhasil! Teks dan copywriting website telah diperbarui.')">
                        <i class="fas fa-save me-1"></i> Simpan Perubahan Teks
                    </button>
                </div>
                <div class="p-4">
                    <form id="cmsContentForm">
                        <div class="mb-4 pb-3 border-bottom">
                            <h6 class="fw-bold text-dark mb-3"><i class="fas fa-heading me-2 text-muted"></i>1. Bagian Banner Utama (Hero Section)</h6>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Judul Utama Hero (Heading)</label>
                                <input type="text" class="form-control mb-1" value="{{ $content['hero_title'] }}">
                                <small class="text-muted d-block" style="font-size: 11px;">Judul terbesar yang dibaca pengunjung saat pertama kali membuka web.</small>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Tagline Slogan</label>
                                    <input type="text" class="form-control mb-1" value="{{ $content['hero_tagline'] }}">
                                    <small class="text-muted d-block" style="font-size: 11px;">Slogan khas sanggar (contoh: Ingat ya, Batik itu dicanting bukan diprint!).</small>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">Teks Tombol CTA Utama</label>
                                    <input type="text" class="form-control mb-1" value="{{ $content['hero_cta_primary'] }}">
                                    <small class="text-muted d-block" style="font-size: 11px;">Tombol utama (contoh: Jelajahi Eduwisata).</small>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">Teks Tombol CTA Kedua</label>
                                    <input type="text" class="form-control mb-1" value="{{ $content['hero_cta_secondary'] }}">
                                    <small class="text-muted d-block" style="font-size: 11px;">Tombol sekunder (contoh: Belanja Batik Tulis).</small>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4 pb-3 border-bottom">
                            <h6 class="fw-bold text-dark mb-3"><i class="fas fa-user-tie me-2 text-muted"></i>2. Profil Sanggar & Pendiri</h6>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Judul Profil</label>
                                    <input type="text" class="form-control mb-1" value="{{ $content['profile_title'] }}">
                                    <small class="text-muted d-block" style="font-size: 11px;">Judul seksi tentang kami / profil sanggar.</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Nama Pendiri / Dirintis Oleh</label>
                                    <input type="text" class="form-control mb-1" value="{{ $content['profile_founder'] }}">
                                    <small class="text-muted d-block" style="font-size: 11px;">Nama pendiri resmi sanggar (contoh: Bapak Trimajniko Miko).</small>
                                </div>
                            </div>
                            <div>
                                <label class="form-label small fw-bold">Deskripsi Sejarah & Eduwisata Sanggar</label>
                                <textarea class="form-control mb-1" rows="3">{{ $content['profile_desc'] }}</textarea>
                                <small class="text-muted d-block" style="font-size: 11px;">Penjelasan lengkap sejarah perintisan 2019, produksi 2025, dan lokasi Ekang Anculai.</small>
                            </div>
                        </div>

                        <div>
                            <h6 class="fw-bold text-dark mb-3"><i class="fas fa-address-book me-2 text-muted"></i>3. Kontak Resmi, Sosial Media & Maps</h6>
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Nomor WhatsApp Resmi</label>
                                    <input type="text" class="form-control mb-1" value="{{ $content['whatsapp_number'] }}">
                                    <small class="text-muted d-block" style="font-size: 11px;">Format nomor resmi sanggar (contoh: +62 831-6535-9785).</small>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Email Resmi Sanggar</label>
                                    <input type="email" class="form-control mb-1" value="{{ $content['contact_email'] }}">
                                    <small class="text-muted d-block" style="font-size: 11px;">Alamat email resmi untuk pengiriman pesan.</small>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">URL Instagram Sanggar</label>
                                    <input type="text" class="form-control mb-1" value="{{ $content['instagram_url'] }}">
                                    <small class="text-muted d-block" style="font-size: 11px;">Link profil Instagram sanggar.</small>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Alamat Sanggar</label>
                                    <input type="text" class="form-control mb-1" value="{{ $content['address'] }}">
                                    <small class="text-muted d-block" style="font-size: 11px;">Alamat fisik di Desa Wisata Ekang Anculai Bintan.</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Link Embed Google Maps</label>
                                    <input type="text" class="form-control mb-1" value="{{ $content['maps_embed_url'] }}">
                                    <small class="text-muted d-block" style="font-size: 11px;">Link peta lokasi interaktif Google Maps.</small>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- TAB 4: KELOLA FAQ (PERTANYAAN UMUM) -->
        <div id="tab-faqs-manager" class="dashboard-tab-content">
            <div class="card-custom mb-4">
                <div class="card-header-custom">
                    <h5><i class="fas fa-question-circle me-2" style="color: var(--accent);"></i>Kelola FAQ (Pertanyaan Umum & Jawaban)</h5>
                    <button type="button" class="btn-accent" data-bs-toggle="modal" data-bs-target="#addFaqModal">
                        <i class="fas fa-plus me-1"></i> Tambah Pertanyaan FAQ
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th style="width: 300px;">Pertanyaan FAQ</th>
                                <th>Jawaban FAQ</th>
                                <th class="text-end" style="width: 100px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($faqs as $f)
                            <tr>
                                <td class="fw-bold">{{ $f['id'] }}</td>
                                <td><strong>{{ $f['question'] }}</strong></td>
                                <td>{{ $f['answer'] }}</td>
                                <td class="text-end">
                                    <button type="button" class="btn-action bg-dark text-white" title="Edit Pertanyaan & Jawaban FAQ" onclick="openEditFaqModal({{ $f['id'] }}, '{{ addslashes($f['question']) }}', '{{ addslashes($f['answer']) }}')"><i class="fas fa-edit"></i></button>
                                    <button type="button" class="btn-action" title="Hapus FAQ" onclick="alert('FAQ #{{ $f['id'] }} dihapus!')"><i class="fas fa-trash text-danger"></i></button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 5: EVENT & KEGIATAN -->
        <div id="tab-events-manager" class="dashboard-tab-content">
            <div class="card-custom mb-4">
                <div class="card-header-custom">
                    <div>
                        <h5 class="mb-1"><i class="fas fa-calendar-star me-2" style="color: var(--accent);"></i>Kelola Event & Kegiatan Eduwisata Sanggar</h5>
                        <small class="text-muted">Ganti foto kegiatan, ubah judul event, atau tambah dokumentasi kegiatan baru sanggar.</small>
                    </div>
                    <button type="button" class="btn-accent" data-bs-toggle="modal" data-bs-target="#addEventModal">
                        <i class="fas fa-plus me-1"></i> Tambah Event Baru
                    </button>
                </div>
                <div class="p-4">
                    <div id="saveEventToast" class="alert alert-success border-0 shadow-sm rounded-3 mb-4 align-items-center gap-2" style="display: none; background: rgba(16, 185, 129, 0.12); color: #065f46; font-size: 13.5px;">
                        <i class="fas fa-check-circle text-success fs-5 me-2"></i>
                        <strong>Berhasil!</strong> Data event dan foto kegiatan telah diperbarui.
                    </div>

                    <div class="row g-4">
                        @foreach($events as $e)
                        <div class="col-md-6">
                            <div class="card border rounded-3 p-3 bg-light shadow-sm h-100">
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                    <strong class="text-dark"><i class="fas fa-calendar-alt text-warning me-2"></i>Event #{{ $e['id'] }}</strong>
                                    <span class="badge bg-warning text-dark">{{ $e['year'] }}</span>
                                </div>
                                <div class="row g-3">
                                    <!-- Foto Event & Input Ganti Gambar -->
                                    <div class="col-md-5">
                                        <label class="form-label small fw-bold">Foto Event Saat Ini</label>
                                        <img src="{{ $e['image'] }}" alt="{{ $e['title'] }}" class="img-fluid rounded-3 border mb-2" style="height: 130px; width: 100%; object-fit: cover;">
                                        <label class="form-label small text-muted mb-1" style="font-size: 11px;">URL Foto Baru:</label>
                                        <input type="text" class="form-control form-control-sm mb-2" value="{{ $e['image'] }}" placeholder="Ganti URL gambar...">
                                        <input type="file" class="form-control form-control-sm" accept="image/*">
                                    </div>
                                    <!-- Detail Teks Event -->
                                    <div class="col-md-7">
                                        <div class="mb-2">
                                            <label class="form-label small fw-bold mb-1">Judul Event / Kegiatan</label>
                                            <input type="text" class="form-control form-control-sm" value="{{ $e['title'] }}">
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label small fw-bold mb-1">Lokasi Kegiatan</label>
                                            <input type="text" class="form-control form-control-sm" value="{{ $e['location'] }}">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold mb-1">Deskripsi Singkat</label>
                                            <textarea class="form-control form-control-sm" rows="2">{{ $e['desc'] }}</textarea>
                                        </div>
                                        <div class="d-flex justify-content-end gap-2">
                                            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill" onclick="alert('Event dihapus!')"><i class="fas fa-trash me-1"></i> Hapus</button>
                                            <button type="button" class="btn btn-sm btn-dark rounded-pill px-3" onclick="showToast('Perubahan Event #{{ $e['id'] }} berhasil disimpan!')"><i class="fas fa-save me-1"></i> Simpan</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>        <!-- TAB 6: KATALOG PRODUK BATIK -->
        <div id="tab-products-table" class="dashboard-tab-content">
            <div class="card-custom mb-4">
                <div class="card-header-custom">
                    <div>
                        <h5 class="mb-1"><i class="fas fa-tshirt me-2" style="color: var(--accent);"></i>Katalog Produk Batik Sanggar</h5>
                        <small class="text-muted">Klik ikon pensil untuk mengubah harga, nama, kategori, atau foto produk batik sanggar.</small>
                    </div>
                    <button type="button" class="btn-accent" data-bs-toggle="modal" data-bs-target="#addProductModal">
                        <i class="fas fa-plus me-1"></i> Tambah Produk Baru
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Rating</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $p)
                            <tr>
                                <td><img src="{{ $p['image'] }}" alt="{{ $p['name'] }}" class="product-thumb"></td>
                                <td><strong>{{ $p['name'] }}</strong></td>
                                <td><span class="badge bg-light text-dark border">{{ $p['category'] }}</span></td>
                                <td class="fw-bold text-accent">{{ $p['price'] }}</td>
                                <td><span class="small fw-semibold text-secondary"><i class="fas fa-star text-warning me-1"></i>{{ $p['rating'] }}</span></td>
                                <td><span class="badge bg-success bg-opacity-10 text-success fw-bold">Tersedia</span></td>
                                <td class="text-end">
                                    <button type="button" class="btn-action bg-dark text-white" title="Edit Produk (Klik untuk Ubah Data)" onclick="openEditProductModal({{ $p['id'] }}, '{{ addslashes($p['name']) }}', '{{ $p['price'] }}', '{{ $p['category'] }}', '{{ $p['image'] }}')"><i class="fas fa-edit"></i></button>
                                    <button type="button" class="btn-action" title="Hapus Produk" onclick="alert('Produk {{ addslashes($p['name']) }} dihapus!')"><i class="fas fa-trash text-danger"></i></button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 7: RESERVASI WORKSHOP -->
        <div id="tab-reservations-table" class="dashboard-tab-content">
            <div class="card-custom mb-4">
                <div class="card-header-custom">
                    <div>
                        <h5 class="mb-1"><i class="fas fa-users me-2" style="color: var(--accent);"></i>Daftar Reservasi Workshop (Batik Experience 2 Jam)</h5>
                        <small class="text-muted">Daftar pendaftar kelas eduwisata membatik dari pengunjung website.</small>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>ID Reservasi</th>
                                <th>Nama Pemesan</th>
                                <th>Nomor Kontak</th>
                                <th>Paket Workshop</th>
                                <th>Tanggal Datang</th>
                                <th>Peserta</th>
                                <th>Status Reservasi</th>
                                <th class="text-end">Hapus</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reservations as $r)
                            <tr>
                                <td><code>{{ $r['id'] }}</code></td>
                                <td><strong>{{ $r['name'] }}</strong><br><small class="text-muted">{{ $r['email'] }}</small></td>
                                <td><span class="fw-semibold text-dark">{{ $r['phone'] }}</span></td>
                                <td><span class="badge bg-light text-dark border">{{ $r['package'] }}</span></td>
                                <td>{{ $r['date'] }}</td>
                                <td><span class="fw-semibold">{{ $r['participants'] }}</span></td>
                                <td>
                                    <select class="form-select form-select-sm fw-semibold" onchange="updateReservationStatus('{{ $r['id'] }}', this)" style="font-size: 12.5px; width: 160px;">
                                        <option value="Menunggu Konfirmasi" {{ $r['status'] == 'Menunggu' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                                        <option value="Terkonfirmasi" {{ $r['status'] == 'Terkonfirmasi' ? 'selected' : '' }}>Terkonfirmasi</option>
                                        <option value="Selesai" {{ $r['status'] == 'Selesai' ? 'selected' : '' }}>Selesai / Hadir</option>
                                    </select>
                                </td>
                                <td class="text-end">
                                    <button type="button" class="btn-action" title="Hapus Data Reservasi" onclick="alert('Data reservasi {{ $r['id'] }} dihapus!')"><i class="fas fa-trash text-danger"></i></button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 8: PESAN MASUK -->
        <div id="tab-messages-table" class="dashboard-tab-content">
            <div class="card-custom">
                <div class="card-header-custom">
                    <h5><i class="fas fa-inbox me-2" style="color: var(--accent);"></i>Kotak Pesan Masuk & Feedback</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>Pengirim</th>
                                <th>Subjek</th>
                                <th>Isi Pesan</th>
                                <th>Waktu</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($messages as $m)
                            <tr>
                                <td><strong>{{ $m['name'] }}</strong><br><small class="text-muted">{{ $m['email'] }}</small></td>
                                <td><span class="fw-semibold text-dark">{{ $m['subject'] }}</span></td>
                                <td style="max-width: 300px;" class="text-truncate">{{ $m['message'] }}</td>
                                <td><small class="text-muted">{{ $m['date'] }}</small></td>
                                <td class="text-end">
                                    <a href="mailto:{{ $m['email'] }}" class="btn-action" title="Balas Email"><i class="fas fa-reply"></i></a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 9: PENGATURAN KEAMANAN & PASSWORD ADMIN -->
        <div id="tab-security-settings" class="dashboard-tab-content">
            <div class="card-custom mb-4" style="max-width: 680px;">
                <div class="card-header-custom">
                    <h5><i class="fas fa-shield-alt me-2" style="color: var(--accent);"></i>Pengaturan Keamanan (Ubah Email & Password Admin)</h5>
                </div>
                <div class="p-4">
                    <p class="small text-muted mb-4">
                        Kelola alamat email resmi dan password akses admin Anda. Hanya 1 email terdaftar yang dapat masuk ke Admin Dashboard.
                    </p>

                    <form action="{{ route('admin.security.update') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Alamat Email Resmi Admin</label>
                            <input type="email" name="new_email" class="form-control mb-1" value="{{ env('ADMIN_EMAIL', 'rumahbatikbintan8@gmail.com') }}" required>
                            <small class="text-muted d-block" style="font-size: 11px;">Email ini akan digunakan sebagai kredensial tunggal untuk login admin.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Password Lama (Verifikasi Keamanan)</label>
                            <input type="password" name="current_password" class="form-control mb-1" placeholder="Masukkan password lama Anda untuk konfirmasi..." required>
                            <small class="text-muted d-block" style="font-size: 11px;">Wajib diisi untuk memverifikasi bahwa Anda adalah pemilik sah akun ini.</small>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Password Baru (Opsional)</label>
                                <input type="password" name="new_password" class="form-control mb-1" placeholder="Kosongkan jika tidak ubah password...">
                                <small class="text-muted d-block" style="font-size: 11px;">Minimal 6 karakter.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Konfirmasi Password Baru</label>
                                <input type="password" name="confirm_password" class="form-control mb-1" placeholder="Ulangi password baru Anda...">
                                <small class="text-muted d-block" style="font-size: 11px;">Harus sama persis dengan password baru.</small>
                            </div>
                        </div>

                        <button type="submit" class="btn-accent border-0">
                            <i class="fas fa-save me-1"></i> Simpan Perubahan Email & Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <!-- MODAL TAMBAH FAQ BARU -->
    <div class="modal fade" id="addFaqModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold" style="color: var(--primary);"><i class="fas fa-question-circle me-2" style="color: var(--accent);"></i>Tambah Pertanyaan FAQ Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="addFaqForm">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Pertanyaan FAQ</label>
                            <input type="text" class="form-control" placeholder="Contoh: Apakah ada diskon untuk rombongan sekolah?" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Jawaban FAQ</label>
                            <textarea class="form-control" rows="4" placeholder="Tuliskan penjelasan jawaban selengkap mungkin..." required></textarea>
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="button" class="btn-accent" onclick="alert('Pertanyaan FAQ berhasil ditambahkan!')">Simpan FAQ</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH EVENT BARU -->
    <div class="modal fade" id="addEventModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold" style="color: var(--primary);"><i class="fas fa-calendar-plus me-2" style="color: var(--accent);"></i>Tambah Event / Kegiatan Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="addEventForm">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Judul Event / Kegiatan</label>
                            <input type="text" class="form-control" placeholder="Contoh: Pameran Batik Manes Bintan 2026" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Tahun Event (Badge)</label>
                            <input type="text" class="form-control" placeholder="Contoh: Tahun 2026" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Lokasi / Mitra Kegiatan</label>
                            <input type="text" class="form-control" placeholder="Contoh: Hotel Nirwana Bintan" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">URL Foto Event</label>
                            <input type="text" class="form-control" placeholder="Contoh: /assets/workshop_event.png" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Deskripsi Singkat Kegiatan</label>
                            <textarea class="form-control" rows="3" placeholder="Tuliskan gambaran acara dan pencapaian kegiatan..."></textarea>
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="button" class="btn-accent" onclick="alert('Event baru berhasil ditambahkan!')">Simpan Event</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH PRODUK BARU -->
    <div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold" style="color: var(--primary);"><i class="fas fa-plus-circle me-2" style="color: var(--accent);"></i>Tambah Produk Batik Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="addProductForm">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nama Produk</label>
                            <input type="text" class="form-control" placeholder="Contoh: Kemeja Batik Manes Bintan" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Kategori Produk</label>
                            <select class="form-select" required>
                                <option value="">Pilih Kategori...</option>
                                <option value="Kemeja Pria">Kemeja Pria</option>
                                <option value="Pakaian Kimono">Pakaian Kimono</option>
                                <option value="Kain Batik Tulis">Kain Batik Tulis</option>
                                <option value="Aksesoris">Aksesoris Batik</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Harga Produk (Rp)</label>
                            <input type="text" class="form-control" placeholder="Contoh: Rp 350.000" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">URL Foto / Gambar Produk</label>
                            <input type="text" class="form-control" placeholder="Contoh: /assets/product_kemeja_black.png" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Deskripsi Produk</label>
                            <textarea class="form-control" rows="3" placeholder="Tuliskan detail motif, bahan kain, dan keunggulan produk..."></textarea>
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="button" class="btn-accent" onclick="alert('Produk berhasil ditambahkan ke katalog!')">Simpan Produk</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT PRODUK -->
    <div class="modal fade" id="editProductModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-dark"><i class="fas fa-edit me-2 text-warning"></i>Edit Data Produk Batik Tulis</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="editProductForm">
                        <input type="hidden" id="edit_product_id">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nama Produk Batik</label>
                            <input type="text" class="form-control" id="edit_product_name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Kategori Produk</label>
                            <select class="form-select" id="edit_product_category">
                                <option value="Kemeja Pria">Kemeja Pria</option>
                                <option value="Pakaian Kimono">Pakaian Kimono</option>
                                <option value="Aksesoris">Aksesoris</option>
                                <option value="Kain Tulis Exclusive">Kain Tulis Exclusive</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Harga Produk (Rp)</label>
                            <input type="text" class="form-control" id="edit_product_price" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Foto Produk Saat Ini</label>
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <img id="edit_product_img_preview" src="" alt="Preview" class="rounded-3 border" style="width: 65px; height: 65px; object-fit: cover;">
                                <div class="flex-grow-1">
                                    <input type="text" class="form-control form-control-sm mb-1" id="edit_product_image" placeholder="URL Gambar Produk...">
                                    <input type="file" class="form-control form-control-sm" accept="image/*">
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="button" class="btn-accent" onclick="saveProductEdit()">Simpan Perubahan Produk</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT FAQ -->
    <div class="modal fade" id="editFaqModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-dark"><i class="fas fa-edit me-2 text-warning"></i>Edit Pertanyaan & Jawaban FAQ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="editFaqForm">
                        <input type="hidden" id="edit_faq_id">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Pertanyaan FAQ</label>
                            <input type="text" class="form-control" id="edit_faq_question" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Jawaban FAQ</label>
                            <textarea class="form-control" id="edit_faq_answer" rows="4" required></textarea>
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="button" class="btn-accent" onclick="saveFaqEdit()">Simpan Perubahan FAQ</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- TOAST NOTIFICATION GLOBAL -->
    <div id="globalToast" class="toast align-items-center text-white bg-dark border-0 position-fixed bottom-0 end-0 m-4 shadow-lg rounded-3" role="alert" aria-live="assertive" aria-atomic="true" style="z-index: 1100;">
        <div class="d-flex">
            <div class="toast-body py-3 px-4" id="toastMessage">
                Notification message
            </div>
            <button type="button" class="btn-close btn-close-white me-3 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JS TAB SWITCHER LOGIC -->
    <script>
        const titles = {
            'overview': { title: 'RINGKASAN OVERVIEW', subtitle: 'Ringkasan Statistik & Akses Cepat Fitur Sanggar' },
            'media-manager': { title: 'KELOLA GAMBAR & MEDIA', subtitle: 'Atur Foto Hero, Logo, Galeri Mosaic Profil & Frame Motif Batik' },
            'content-editor': { title: 'KELOLA TEKS & KONTEN', subtitle: 'Edit Copywriting Banner, Slogan, Profil Sanggar, Visi-Misi, HAKI & Maps' },
            'faqs-manager': { title: 'KELOLA FAQ (PERTANYAAN)', subtitle: 'Tambah, Edit & Atur Jawaban Pertanyaan Umum Eduwisata Membatik' },
            'events-manager': { title: 'EVENT & KEGIATAN SANGGAR', subtitle: 'Kelola Dokumentasi Workshop, Pameran & Kolaborasi Mitramu' },
            'products-table': { title: 'KATALOG PRODUK BATIK', subtitle: 'Kelola Stok, Harga, Rating & Foto Katalog Produk Batik Tulis' },
            'reservations-table': { title: 'RESERVASI WORKSHOP', subtitle: 'Daftar Pendaftar Kelas Membatik 2 Jam & Konfirmasi WhatsApp' },
            'messages-table': { title: 'KOTAK PESAN MASUK', subtitle: 'Pesan & Pertanyaan Pengunjung dari Form Kontak Website' }
        };

        function switchTab(tabId) {
            // Hide all tabs
            document.querySelectorAll('.dashboard-tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            // Remove active class from menu items
            document.querySelectorAll('.sidebar-menu-item').forEach(item => {
                item.classList.remove('active');
            });

            // Show target tab
            const targetTab = document.getElementById('tab-' + tabId);
            if (targetTab) {
                targetTab.classList.add('active');
            }

            // Highlight target menu
            const targetMenu = document.getElementById('menu-' + tabId);
            if (targetMenu) {
                targetMenu.classList.add('active');
            }

            // Update Header Title & Subtitle
            if (titles[tabId]) {
                document.getElementById('page-title').innerText = titles[tabId].title;
                document.getElementById('page-subtitle').innerText = titles[tabId].subtitle;
            }

            // Smooth Scroll to Top of Content
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function openEditFaqModal(id, question, answer) {
            document.getElementById('edit_faq_id').value = id;
            document.getElementById('edit_faq_question').value = question;
            document.getElementById('edit_faq_answer').value = answer;

            const modal = new bootstrap.Modal(document.getElementById('editFaqModal'));
            modal.show();
        }

        function saveFaqEdit() {
            const id = document.getElementById('edit_faq_id').value;
            const modalEl = document.getElementById('editFaqModal');
            const modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) modal.hide();
            showToast('Pertanyaan FAQ #' + id + ' berhasil diperbarui!');
        }

        function openEditProductModal(id, name, price, category, image) {
            document.getElementById('edit_product_id').value = id;
            document.getElementById('edit_product_name').value = name;
            document.getElementById('edit_product_price').value = price;
            document.getElementById('edit_product_category').value = category;
            document.getElementById('edit_product_image').value = image;
            document.getElementById('edit_product_img_preview').src = image;

            const modal = new bootstrap.Modal(document.getElementById('editProductModal'));
            modal.show();
        }

        function saveProductEdit() {
            const name = document.getElementById('edit_product_name').value;
            const modalEl = document.getElementById('editProductModal');
            const modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) modal.hide();
            showToast('Produk "' + name + '" berhasil diperbarui!');
        }

        function updateReservationStatus(id, selectEl) {
            const status = selectEl.value;
            showToast('Status Reservasi ' + id + ' berhasil diubah menjadi: ' + status);
        }

        function showToast(msg) {
            document.getElementById('toastMessage').innerHTML = '<i class="fas fa-check-circle text-warning me-2"></i>' + msg;
            const toastEl = document.getElementById('globalToast');
            const toast = new bootstrap.Toast(toastEl);
            toast.show();
        }
    </script>
</body>
</html>
