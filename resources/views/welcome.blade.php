<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Aset Muhammadiyah</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap CSS (from CDN for independent landing page) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #0b5e28;
            --secondary-color: #f7b731;
            --text-dark: #1e293b;
            --text-light: #f8fafc;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--text-dark);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6, .brand-text {
            font-family: 'Outfit', sans-serif;
        }

        /* Navbar */
        .navbar {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            padding: 15px 0;
            transition: all 0.3s ease;
        }
        
        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color) !important;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-login {
            background-color: var(--primary-color);
            color: white;
            border-radius: 50px;
            padding: 8px 25px;
            font-weight: 600;
            border: none;
            transition: all 0.3s;
            box-shadow: 0 4px 10px rgba(11, 94, 40, 0.2);
        }

        .btn-login:hover {
            background-color: #09471e;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(11, 94, 40, 0.3);
        }

        /* Hero Section */
        .hero {
            position: relative;
            padding: 160px 0 100px;
            background: linear-gradient(135deg, rgba(235, 246, 239, 0.9) 0%, rgba(255, 255, 255, 1) 100%);
            overflow: hidden;
        }

        /* Decorative Background Elements */
        .hero::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(11,94,40,0.05) 0%, rgba(255,255,255,0) 70%);
            top: -200px;
            right: -200px;
            border-radius: 50%;
        }

        .hero::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(247,183,49,0.08) 0%, rgba(255,255,255,0) 70%);
            bottom: 0;
            left: -100px;
            border-radius: 50%;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            line-height: 1.2;
            color: var(--primary-color);
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 1.2rem;
            color: #64748b;
            margin-bottom: 40px;
            line-height: 1.7;
        }

        .hero-img {
            max-width: 100%;
            height: auto;
            position: relative;
            z-index: 2;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }

        /* Features Section */
        .features {
            padding: 100px 0;
            background-color: white;
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-title h2 {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
            position: relative;
            display: inline-block;
            padding-bottom: 15px;
        }

        .section-title h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background-color: var(--secondary-color);
            border-radius: 2px;
        }

        .feature-card {
            background: white;
            padding: 40px 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            text-align: center;
            transition: all 0.3s ease;
            height: 100%;
            border: 1px solid rgba(0,0,0,0.02);
            position: relative;
            z-index: 1;
            overflow: hidden;
        }

        .feature-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--primary-color);
            z-index: -1;
            transition: transform 0.5s ease;
            transform: scaleY(0);
            transform-origin: bottom;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(11, 94, 40, 0.1);
        }

        .feature-card:hover::before {
            transform: scaleY(1);
        }

        .feature-card:hover h4, 
        .feature-card:hover p, 
        .feature-card:hover .icon-box {
            color: white !important;
        }

        .feature-card:hover .icon-box {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .icon-box {
            width: 80px;
            height: 80px;
            background-color: rgba(11, 94, 40, 0.05);
            color: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 25px;
            transition: all 0.3s;
        }

        .feature-card h4 {
            font-weight: 600;
            margin-bottom: 15px;
            transition: all 0.3s;
        }
        
        .feature-card p {
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 0;
            transition: all 0.3s;
        }

        /* Stats Section */
        .stats {
            background: var(--primary-color);
            padding: 60px 0;
            color: white;
            text-align: center;
        }

        .stat-item h3 {
            font-size: 3rem;
            font-weight: 700;
            color: var(--secondary-color);
            margin-bottom: 10px;
        }

        .stat-item p {
            font-size: 1.1rem;
            opacity: 0.9;
            font-weight: 500;
            margin-bottom: 0;
        }

        /* Footer */
        footer {
            background-color: #053b17;
            color: white;
            padding: 40px 0 20px;
            text-align: center;
        }

        footer p {
            margin: 0;
            opacity: 0.7;
            font-size: 0.9rem;
        }

        .btn-glow {
            animation: glowing 2s infinite;
        }

        @keyframes glowing {
            0% { box-shadow: 0 0 5px rgba(247, 183, 49, 0.4); }
            50% { box-shadow: 0 0 20px rgba(247, 183, 49, 0.8); }
            100% { box-shadow: 0 0 5px rgba(247, 183, 49, 0.4); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            .hero {
                padding: 120px 0 60px;
                text-align: center;
            }
            .hero-img {
                margin-top: 50px;
            }
            .stat-item {
                margin-bottom: 30px;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-mosque"></i>
                <span class="brand-text">SIMA Muhammadiyah</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item me-4">
                        <a class="nav-link text-dark fw-medium" href="#fitur">Fitur</a>
                    </li>
                    <li class="nav-item">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/home') }}" class="btn btn-login">Dasbor Utama</a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-login"><i class="fas fa-sign-in-alt me-2"></i> Masuk</a>
                            @endauth
                        @endif
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 z-1">
                    <h1>Digitalisasi Aset Persyarikatan</h1>
                    <p>Sistem Informasi Manajemen Aset (SIMA) Muhammadiyah mempermudah pencatatan, pemantauan, dan pelaporan aset tanah, wakaf, dan gedung secara terintegrasi dan akurat.</p>
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/home') }}" class="btn btn-login btn-lg px-5 py-3 fs-5">Masuk ke Dasbor</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-login btn-lg px-5 py-3 fs-5 btn-glow" style="background-color: var(--secondary-color); color: #0b5e28;">Mulai Mengelola Aset</a>
                        @endauth
                    @endif
                </div>
                <div class="col-lg-6 text-center z-1">
                    <!-- Placeholder SVG for Hero Image -->
                    <svg class="hero-img" viewBox="0 0 500 400" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#0b5e28;stop-opacity:1" />
                                <stop offset="100%" style="stop-color:#198754;stop-opacity:1" />
                            </linearGradient>
                            <linearGradient id="grad2" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#f7b731;stop-opacity:1" />
                                <stop offset="100%" style="stop-color:#e1a017;stop-opacity:1" />
                            </linearGradient>
                            <filter id="shadow" x="-10%" y="-10%" width="120%" height="120%">
                                <feDropShadow dx="0" dy="10" stdDeviation="15" flood-opacity="0.1"/>
                            </filter>
                        </defs>
                        <!-- Stylized Building/Mosque Dashboard representation -->
                        <rect x="50" y="80" width="400" height="260" rx="15" fill="white" filter="url(#shadow)" />
                        <!-- Sidebar -->
                        <rect x="50" y="80" width="100" height="260" rx="15" fill="#f8fafc" />
                        <rect x="150" y="80" width="10" height="260" fill="#f1f5f9" />
                        <!-- Header -->
                        <rect x="160" y="80" width="290" height="50" rx="0" fill="url(#grad1)" />
                        <circle cx="410" cy="105" r="12" fill="white" opacity="0.3" />
                        <!-- Charts / Cards -->
                        <rect x="180" y="150" width="120" height="80" rx="8" fill="url(#grad2)" opacity="0.9" />
                        <rect x="310" y="150" width="120" height="80" rx="8" fill="#e2e8f0" />
                        <!-- Table -->
                        <rect x="180" y="250" width="250" height="15" rx="4" fill="#cbd5e1" />
                        <rect x="180" y="275" width="250" height="15" rx="4" fill="#cbd5e1" opacity="0.6" />
                        <rect x="180" y="300" width="250" height="15" rx="4" fill="#cbd5e1" opacity="0.6" />
                        
                        <!-- Floating graphic -->
                        <circle cx="100" cy="180" r="30" fill="url(#grad1)" />
                        <path d="M90 180 L98 188 L112 172" stroke="white" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" fill="none" />
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="row">
                <div class="col-md-4 stat-item">
                    <h3>Aman</h3>
                    <p>Database tersentralisasi dan terlindungi</p>
                </div>
                <div class="col-md-4 stat-item">
                    <h3>Terstruktur</h3>
                    <p>Data dikategorikan berdasarkan PCM</p>
                </div>
                <div class="col-md-4 stat-item">
                    <h3>Akurat</h3>
                    <p>Laporan yang dapat dipertanggungjawabkan</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="fitur">
        <div class="container">
            <div class="section-title">
                <h2>Fitur Utama</h2>
                <p class="text-muted mt-3">Solusi komprehensif untuk tata kelola aset persyarikatan yang berkemajuan.</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="icon-box">
                            <i class="fas fa-map-marked-alt"></i>
                        </div>
                        <h4>Manajemen Tanah & Wakaf</h4>
                        <p>Pencatatan detail aset tanah milik persyarikatan maupun tanah wakaf, mencakup luas, lokasi, dan status kepemilikan hukum secara valid.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="icon-box">
                            <i class="fas fa-building"></i>
                        </div>
                        <h4>Pencatatan Gedung</h4>
                        <p>Kelola data bangunan, sekolah, panti, dan rumah sakit dengan detail kondisi, peruntukan, serta dokumentasi berkas yang lengkap.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="icon-box">
                            <i class="fas fa-file-contract"></i>
                        </div>
                        <h4>Arsip Digital (E-Filing)</h4>
                        <p>Tidak ada lagi dokumen yang hilang. Unggah dan simpan salinan sertifikat, akta, atau surat penting lainnya dengan aman ke dalam sistem.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="icon-box">
                            <i class="fas fa-sitemap"></i>
                        </div>
                        <h4>Multi-Tingkat Akses</h4>
                        <p>Hak akses berjenjang. Pimpinan Daerah memantau secara makro, sementara Pimpinan Cabang mengelola aset di wilayahnya masing-masing.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="icon-box">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <h4>Laporan Otomatis</h4>
                        <p>Hasilkan laporan rekapitulasi aset per cabang dengan satu klik. Cocok untuk kebutuhan rapat pleno atau laporan pertanggungjawaban.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="icon-box">
                            <i class="fas fa-tachometer-alt"></i>
                        </div>
                        <h4>Dasbor Interaktif</h4>
                        <p>Visualisasi data secara ringkas melalui dasbor untuk mengetahui total luasan tanah dan aset bangunan secara *real-time*.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; {{ date('Y') }} Sistem Manajemen Aset Muhammadiyah (SIMA). Dikembangkan untuk kemajuan Persyarikatan.</p>
        </div>
    </footer>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
