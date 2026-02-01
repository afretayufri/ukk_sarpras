<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SARPRASKU | Sistem Pengaduan Sarana Prasarana</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --blue-primary: #bfdbfe;
            --blue-medium: #93c5fd;
            --blue-dark: #60a5fa;
            --blue-darker: #3b82f6;
            --blue-light: #dbeafe;
            --bg-white: #ffffff;
            --bg-gray: #f8fafc;
            --text-dark: #1e293b;
            --text-gray: #475569;
            --text-light: #64748b;
            --border-color: #e2e8f0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-white);
            color: var(--text-dark);
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* ==================== NAVBAR ==================== */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-color);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 0.875rem;
        }

        .logo-icon {
            width: 48px;
            height: 48px;
        }

        .logo-text-container {
            display: flex;
            flex-direction: column;
        }

        .logo-text {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.375rem;
            font-weight: 800;
            color: var(--blue-darker);
            letter-spacing: -0.5px;
            line-height: 1.2;
        }

        .logo-subtitle {
            font-size: 0.625rem;
            color: var(--text-light);
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-top: -2px;
        }

        .btn-login {
            padding: 0.625rem 1.75rem;
            background: var(--blue-darker);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9375rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(59, 130, 246, 0.2);
        }

        .btn-login:hover {
            background: #2563eb;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        /* ==================== HERO SECTION ==================== */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8rem 2rem 4rem;
            position: relative;
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        }

        .hero-content {
            max-width: 1200px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .hero-text {
            max-width: 600px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: var(--blue-light);
            border: 1px solid var(--blue-primary);
            border-radius: 50px;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--blue-darker);
            margin-bottom: 1.5rem;
        }

        .hero-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(2.25rem, 5vw, 3.5rem);
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 1.25rem;
            color: var(--text-dark);
            letter-spacing: -1px;
        }

        .hero-title .highlight {
            color: var(--blue-darker);
        }

        .hero-subtitle {
            font-size: 1.125rem;
            line-height: 1.7;
            color: var(--text-gray);
            margin-bottom: 2rem;
        }

        .hero-cta {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn-primary {
            padding: 1rem 2rem;
            background: var(--blue-darker);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
        }

        .btn-primary:hover {
            background: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.35);
        }

        .btn-secondary {
            padding: 1rem 2rem;
            background: white;
            color: var(--blue-darker);
            border: 2px solid var(--blue-primary);
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: var(--blue-light);
            border-color: var(--blue-medium);
        }

        /* Hero Image/Illustration */
        .hero-visual {
            position: relative;
        }

        .hero-image {
            width: 100%;
            max-width: 500px;
            background: var(--blue-light);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 20px 60px rgba(59, 130, 246, 0.15);
            border: 1px solid var(--blue-primary);
        }

        .mockup-browser {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .browser-header {
            background: #f1f5f9;
            padding: 0.75rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .browser-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #cbd5e1;
        }

        .browser-content {
            padding: 2rem;
            background: linear-gradient(135deg, var(--blue-light) 0%, white 100%);
            min-height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .content-preview {
            text-align: center;
        }

        .preview-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1rem;
            background: var(--blue-darker);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
        }

        .preview-text {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .preview-subtext {
            font-size: 0.875rem;
            color: var(--text-gray);
        }

        /* ==================== FEATURES SECTION ==================== */
        .features {
            padding: 6rem 2rem;
            background: var(--bg-gray);
        }

        .features-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            background: var(--blue-light);
            border: 1px solid var(--blue-primary);
            border-radius: 50px;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--blue-darker);
            margin-bottom: 1rem;
        }

        .section-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(2rem, 5vw, 3rem);
            font-weight: 800;
            margin-bottom: 1rem;
            color: var(--text-dark);
            letter-spacing: -0.5px;
        }

        .section-subtitle {
            font-size: 1.125rem;
            color: var(--text-gray);
            max-width: 600px;
            margin: 0 auto;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .feature-card {
            padding: 2rem;
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(59, 130, 246, 0.12);
            border-color: var(--blue-primary);
        }

        .feature-icon {
            width: 56px;
            height: 56px;
            background: var(--blue-light);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            font-size: 1.75rem;
        }

        .feature-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
            color: var(--text-dark);
        }

        .feature-description {
            font-size: 0.9375rem;
            line-height: 1.7;
            color: var(--text-gray);
        }

        /* ==================== CTA SECTION ==================== */
        .cta {
            padding: 6rem 2rem;
            background: white;
        }

        .cta-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 3rem;
            background: linear-gradient(135deg, var(--blue-light) 0%, white 100%);
            border: 2px solid var(--blue-primary);
            border-radius: 24px;
            text-align: center;
            box-shadow: 0 10px 40px rgba(59, 130, 246, 0.1);
        }

        .cta-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(1.75rem, 4vw, 2.5rem);
            font-weight: 800;
            margin-bottom: 1rem;
            color: var(--text-dark);
            letter-spacing: -0.5px;
        }

        .cta-description {
            font-size: 1.125rem;
            color: var(--text-gray);
            margin-bottom: 2rem;
        }

        /* ==================== FOOTER ==================== */
        .footer {
            padding: 3rem 2rem 2rem;
            background: var(--bg-gray);
            border-top: 1px solid var(--border-color);
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
        }

        .footer-logo {
            margin-bottom: 1.5rem;
        }

        .footer-text {
            font-size: 0.9375rem;
            color: var(--text-gray);
            margin-bottom: 1rem;
        }

        .footer-tagline {
            font-size: 0.875rem;
            color: var(--text-light);
            font-style: italic;
            margin-bottom: 1.5rem;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 2rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }

        .footer-link {
            color: var(--text-gray);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .footer-link:hover {
            color: var(--blue-darker);
        }

        .footer-copyright {
            font-size: 0.875rem;
            color: var(--text-light);
            padding-top: 1.5rem;
            border-top: 1px solid var(--border-color);
        }

        /* ==================== RESPONSIVE ==================== */
        @media (max-width: 1024px) {
            .hero-content {
                grid-template-columns: 1fr;
                gap: 3rem;
            }

            .hero-visual {
                order: -1;
            }

            .hero-text {
                text-align: center;
            }

            .hero-cta {
                justify-content: center;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 1rem 1.5rem;
            }

            .logo-text {
                font-size: 1.125rem;
            }

            .logo-subtitle {
                font-size: 0.5625rem;
            }

            .btn-login {
                padding: 0.5rem 1.25rem;
                font-size: 0.875rem;
            }

            .hero {
                padding: 6rem 1.5rem 3rem;
            }

            .hero-cta {
                flex-direction: column;
            }

            .btn-primary,
            .btn-secondary {
                width: 100%;
            }

            .features {
                padding: 4rem 1.5rem;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }
            .cta-container {
                padding: 2rem;
            }
        }

        /* ==================== ANIMATIONS ==================== */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo-container">
            <div class="logo-icon">
                <!-- Logo SVG SARPRASKU -->
                <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" width="48" height="48">
                    <defs>
                        <linearGradient id="blueGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" style="stop-color:#bfdbfe;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#93c5fd;stop-opacity:1" />
                        </linearGradient>
                        <linearGradient id="darkBlueGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" style="stop-color:#60a5fa;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#3b82f6;stop-opacity:1" />
                        </linearGradient>
                    </defs>

                    <circle cx="100" cy="100" r="95" fill="url(#blueGrad)" opacity="0.2" />

                    <g transform="translate(100, 90)">
                        <rect x="-35" y="-30" width="70" height="60" rx="4" fill="url(#darkBlueGrad)" />
                        <rect x="-26" y="-20" width="12" height="10" rx="2" fill="white" opacity="0.9" />
                        <rect x="-8" y="-20" width="12" height="10" rx="2" fill="white" opacity="0.9" />
                        <rect x="10" y="-20" width="12" height="10" rx="2" fill="white" opacity="0.9" />
                        <rect x="-26" y="-5" width="12" height="10" rx="2" fill="white" opacity="0.9" />
                        <rect x="-8" y="-5" width="12" height="10" rx="2" fill="white" opacity="0.9" />
                        <rect x="10" y="-5" width="12" height="10" rx="2" fill="white" opacity="0.9" />
                        <rect x="-9" y="10" width="18" height="20" rx="2" fill="url(#blueGrad)" />
                        <circle cx="0" cy="20" r="1.5" fill="#3b82f6" />
                        <polygon points="-40,-32 0,-50 40,-32" fill="url(#darkBlueGrad)" />
                        <circle cx="42" cy="-42" r="10" fill="#3b82f6" />
                        <text x="42" y="-38" font-family="Arial, sans-serif" font-size="12" font-weight="bold" fill="white" text-anchor="middle">S</text>
                        <g transform="translate(-48, 0) scale(0.6)" opacity="0.9">
                            <rect x="-3" y="-12" width="6" height="20" rx="2" fill="#60a5fa" />
                            <circle cx="0" cy="-12" r="5" fill="#60a5fa" />
                            <circle cx="0" cy="8" r="6" fill="#60a5fa" />
                            <circle cx="0" cy="8" r="3" fill="white" />
                        </g>
                        <g transform="translate(48, 0) scale(0.6) rotate(15)" opacity="0.9">
                            <circle cx="0" cy="0" r="8" fill="#60a5fa" />
                            <circle cx="0" cy="0" r="4" fill="white" />
                            <rect x="-2" y="-10" width="4" height="20" rx="1" fill="#60a5fa" />
                            <rect x="-10" y="-2" width="20" height="4" rx="1" fill="#60a5fa" />
                        </g>
                    </g>
                </svg>
            </div>
            <div class="logo-text-container">
                <span class="logo-text">SARPRASKU</span>
                <span class="logo-subtitle">SARana PRASarana KU</span>
            </div>
        </div>
        <button class="btn-login" onclick="window.location.href='/login'">Login</button>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-text">
                <div class="hero-badge">
                    🏫 Fasilitas Sekolah, Tanggung Jawab Bersama
                </div>
                
                <h1 class="hero-title">
                    <span class="highlight">Laporan Tanpa Takut</span>,<br>
                    Solusi Lebih Cepat
                </h1>
                
                <p class="hero-subtitle">
                    SARPRASKU adalah sistem aspirasi siswa untuk melaporkan kerusakan sarana dan prasarana sekolah 
                    secara cepat, mudah, dan transparan.
                </p>
                
                <div class="hero-cta">
                    <button class="btn-primary" onclick="window.location.href='/login'">Mulai Sekarang</button>
                    <button class="btn-secondary" onclick="document.querySelector('.features').scrollIntoView({behavior: 'smooth'})">Pelajari Lebih Lanjut</button>
                </div>
            </div>

            <div class="hero-visual">
                <div class="hero-image">
                    <div class="mockup-browser">
                        <div class="browser-header">
                            <div class="browser-dot"></div>
                            <div class="browser-dot"></div>
                            <div class="browser-dot"></div>
                        </div>
                        <div class="browser-content">
                            <div class="content-preview">
                                <div class="preview-icon">📝</div>
                                <div class="preview-text">Buat Laporan</div>
                                <div class="preview-subtext">Laporkan kerusakan dalam hitungan detik</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- Features Section -->
    <section class="features">
        <div class="features-container">
            <div class="section-header">
                <span class="section-badge">Kenapa SARPRASKU?</span>
                <h2 class="section-title">Fitur Unggulan</h2>
                <p class="section-subtitle">
                    Solusi modern untuk pengelolaan sarana prasarana sekolah yang lebih baik
                </p>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">⚡</div>
                    <h3 class="feature-title">Cepat & Mudah</h3>
                    <p class="feature-description">
                        Buat laporan hanya dalam hitungan detik. Interface yang intuitif 
                        memudahkan siapa saja untuk melaporkan masalah fasilitas.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🔍</div>
                    <h3 class="feature-title">Transparan</h3>
                    <p class="feature-description">
                        Pantau status laporan secara real-time. Setiap progress tercatat 
                        dan bisa diakses kapan saja untuk transparansi maksimal.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🛡️</div>
                    <h3 class="feature-title">Terpercaya</h3>
                    <p class="feature-description">
                        Data terenkripsi dan tersimpan dengan aman. Setiap laporan 
                        terdokumentasi dengan baik dan dapat dipertanggungjawabkan.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="cta-container">
            <h2 class="cta-title">Siap Membuat Perubahan?</h2>
            <p class="cta-description">
                Bergabunglah dengan ribuan siswa yang sudah merasakan kemudahan SARPRASKU
            </p>
            <button class="btn-primary" onclick="window.location.href='/login'">Mulai Laporkan Sekarang</button>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-logo">
                <div class="logo-container" style="justify-content: center;">
                    <div class="logo-icon">
                        <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" width="48" height="48">
                            <defs>
                                <linearGradient id="blueGrad2" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" style="stop-color:#bfdbfe;stop-opacity:1" />
                                    <stop offset="100%" style="stop-color:#93c5fd;stop-opacity:1" />
                                </linearGradient>
                                <linearGradient id="darkBlueGrad2" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" style="stop-color:#60a5fa;stop-opacity:1" />
                                    <stop offset="100%" style="stop-color:#3b82f6;stop-opacity:1" />
                                </linearGradient>
                            </defs>
                            <circle cx="100" cy="100" r="95" fill="url(#blueGrad2)" opacity="0.2" />
                            <g transform="translate(100, 90)">
                                <rect x="-35" y="-30" width="70" height="60" rx="4" fill="url(#darkBlueGrad2)" />
                                <rect x="-26" y="-20" width="12" height="10" rx="2" fill="white" opacity="0.9" />
                                <rect x="-8" y="-20" width="12" height="10" rx="2" fill="white" opacity="0.9" />
                                <rect x="10" y="-20" width="12" height="10" rx="2" fill="white" opacity="0.9" />
                                <rect x="-26" y="-5" width="12" height="10" rx="2" fill="white" opacity="0.9" />
                                <rect x="-8" y="-5" width="12" height="10" rx="2" fill="white" opacity="0.9" />
                                <rect x="10" y="-5" width="12" height="10" rx="2" fill="white" opacity="0.9" />
                                <rect x="-9" y="10" width="18" height="20" rx="2" fill="url(#blueGrad2)" />
                                <circle cx="0" cy="20" r="1.5" fill="#3b82f6" />
                                <polygon points="-40,-32 0,-50 40,-32" fill="url(#darkBlueGrad2)" />
                                <circle cx="42" cy="-42" r="10" fill="#3b82f6" />
                                <text x="42" y="-38" font-family="Arial, sans-serif" font-size="12" font-weight="bold" fill="white" text-anchor="middle">S</text>
                                <g transform="translate(-48, 0) scale(0.6)" opacity="0.9">
                                    <rect x="-3" y="-12" width="6" height="20" rx="2" fill="#60a5fa" />
                                    <circle cx="0" cy="-12" r="5" fill="#60a5fa" />
                                    <circle cx="0" cy="8" r="6" fill="#60a5fa" />
                                    <circle cx="0" cy="8" r="3" fill="white" />
                                </g>
                                <g transform="translate(48, 0) scale(0.6) rotate(15)" opacity="0.9">
                                    <circle cx="0" cy="0" r="8" fill="#60a5fa" />
                                    <circle cx="0" cy="0" r="4" fill="white" />
                                    <rect x="-2" y="-10" width="4" height="20" rx="1" fill="#60a5fa" />
                                    <rect x="-10" y="-2" width="20" height="4" rx="1" fill="#60a5fa" />
                                </g>
                            </g>
                        </svg>
                    </div>
                    <div class="logo-text-container">
                        <span class="logo-text">SARPRASKU</span>
                        <span class="logo-subtitle">SARana PRASarana KU</span>
                    </div>
                </div>
            </div>
            
            <p class="footer-text">
                Sistem Informasi Pengaduan Sarana Prasarana
            </p>
            <p class="footer-tagline">
                Fasilitas Sekolah adalah Tanggung Jawab Bersama
            </p>
            
            <div class="footer-links">
                <a href="#" class="footer-link">Tentang</a>
                <a href="#" class="footer-link">Panduan</a>
                <a href="#" class="footer-link">FAQ</a>
                <a href="#" class="footer-link">Kontak</a>
            </div>
            
            <p class="footer-copyright">
                © 2026 SARPRASKU. All rights reserved.
            </p>
        </div>
    </footer>

</body>
</html>