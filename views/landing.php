<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0284c7">
    <title><?= e($pageTitle ?? 'LensaLaporan · Platform Praktik Data Analytics & Business Intelligence') ?></title>
    <script>
        (function() {
            var theme = localStorage.getItem('lensa_theme') || 'light';
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/tokens.css">
    <link rel="stylesheet" href="assets/css/app.css">
</head>
<body class="landing-body">

<!-- Public Navbar -->
<header class="public-nav">
    <div class="public-nav-container">
        <a class="public-brand" href="<?= page_url('landing') ?>" aria-label="LensaLaporan">
            <img src="assets/img/logo-full.svg" alt="LensaLaporan" class="logo-light" height="44">
            <img src="assets/img/logo-white.svg" alt="LensaLaporan" class="logo-dark" height="44">
        </a>

        <nav class="public-nav-links">
            <a href="#hero-section">Beranda</a>
            <a href="#modul-section">Semua Modul</a>
            <a href="#metode-section">Metodologi</a>
            <a href="#quest-section">SQL Quest Arena</a>
            <a href="<?= page_url('catalog') ?>">Katalog Kursus</a>
        </nav>

        <div class="public-nav-actions">
            <button class="theme-toggle-btn" type="button" data-theme-toggle aria-label="Ganti tema tampilan (Terang / Gelap)" title="Ganti mode tampilan">
                <span class="theme-icon-moon" aria-hidden="true">🌙 Mode Gelap</span>
                <span class="theme-icon-sun" aria-hidden="true">☀️ Mode Terang</span>
            </button>
            <a class="button button-quiet" href="<?= page_url('dashboard') ?>">Ruang Belajar</a>
            <a class="button button-primary" href="<?= page_url('course', ['slug' => 'power-bi-tutorial']) ?>">Mulai Belajar</a>
        </div>
    </div>
</header>

<!-- Hero Section -->
<section class="landing-hero" id="hero-section">
    <div class="landing-container hero-grid">
        <div class="hero-content">
            <div class="hero-badge">
                <span class="badge-dot"></span>
                <span>PLATFORM PRAKTIK BUSINESS INTELLIGENCE & DATA ANALYTICS</span>
            </div>
            <h1 class="hero-title">
                Kuasai Pengolahan Data Bisnis dari <span class="text-cyan">Tabel Dasar</span> hingga <span class="text-lime">Visual Keputusan</span>.
            </h1>
            <p class="hero-lead">
                Pelajari <strong>Power BI</strong>, <strong>Excel</strong>, <strong>SQL</strong>, <strong>Java OOP</strong>, hingga <strong>HTML, CSS & Bootstrap</strong> langsung pada kasus kerja nyata. Terstruktur rapi, tanpa teori berbelit, dan 100% aplikatif.
            </p>
            <div class="hero-buttons">
                <a class="button button-primary button-lg" href="#modul-section">
                    Jelajahi Semua Modul (<?= (int)$totalLessonsCount ?> Materi)
                </a>
                <a class="button button-secondary button-lg" href="<?= page_url('quest') ?>">
                    ⚡ Coba SQL Quest Arena
                </a>
            </div>

            <!-- Stats Bar -->
            <div class="hero-stats">
                <div class="stat-item">
                    <strong><?= count($courses) ?></strong>
                    <span>Program Unggulan</span>
                </div>
                <div class="stat-item">
                    <strong><?= (int)$totalModulesCount ?></strong>
                    <span>Modul Lengkap</span>
                </div>
                <div class="stat-item">
                    <strong><?= (int)$totalLessonsCount ?></strong>
                    <span>Lesson Terstruktur</span>
                </div>
                <div class="stat-item">
                    <strong>100%</strong>
                    <span>Kasus Riil Industri</span>
                </div>
            </div>
        </div>

        <div class="hero-visual">
            <div class="hero-card-preview">
                <div class="preview-header">
                    <span class="preview-dot dot-red"></span>
                    <span class="preview-dot dot-yellow"></span>
                    <span class="preview-dot dot-green"></span>
                    <span class="preview-title">Lensa Analytics Engine</span>
                </div>
                <div class="preview-body">
                    <div class="preview-tag">STUDI KASUS AKTIF</div>
                    <h4>Tutorial Power BI: 8 Modul Lengkap</h4>
                    <p class="preview-sub">Upload Data → Power Query → Pemodelan DAX → Visualisasi Interaktif → Publish Cloud</p>
                    <div class="preview-checklist">
                        <div class="preview-check-item">✓ <span>Upload 1 File & Multi-File Folder Serial</span></div>
                        <div class="preview-check-item">✓ <span>Tabel Kalender & Relasi Star Schema</span></div>
                        <div class="preview-check-item">✓ <span>Formula DAX: CALCULATE, SUM, IF, SWITCH</span></div>
                        <div class="preview-check-item">✓ <span>KPI Card, Slicer Filter, & Peta Sebaran</span></div>
                    </div>
                    <div class="preview-footer-action" style="display: flex; flex-direction: column; gap: 8px;">
                        <a class="button button-signal button-block" href="<?= page_url('course', ['slug' => 'power-bi-tutorial']) ?>">
                            Buka Silabus Power BI Lengkap →
                        </a>
                        <a class="button button-quiet button-block" style="font-size: 13px; min-height: 44px; color: var(--slate-300); border-color: rgba(255,255,255,0.2);" href="<?= page_url('download_syllabus', ['slug' => 'power-bi-tutorial']) ?>" download>
                            📥 Unduh Silabus PPT (.pptx)
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Metodologi Section -->
<section class="landing-section bg-darker" id="metode-section">
    <div class="landing-container">
        <div class="section-intro">
            <p class="eyebrow text-cyan">METODOLOGI INSIGHT LENS</p>
            <h2>5 Langkah Standar Analisis Data Profesional</h2>
            <p>Setiap analis data yang handal mengikuti alur kerja sistematis untuk mengubah data mentah yang berantakan menjadi keputusan strategis yang bernilai.</p>
        </div>

        <div class="method-cards-grid">
            <div class="method-card">
                <div class="method-num">01</div>
                <h3>Susun</h3>
                <p>Membangun struktur tabel tabular. Satu kolom satu informasi atomik, header unik, dan tanpa ada sel yang digabungkan (no merge cells).</p>
            </div>
            <div class="method-card">
                <div class="method-num">02</div>
                <h3>Bersihkan</h3>
                <p>Mengeliminasi spasi liar dengan TRIM, mendeteksi tipe data angka vs tanggal, serta unpivot kolom horizontal via Power Query.</p>
            </div>
            <div class="method-card">
                <div class="method-num">03</div>
                <h3>Modelkan</h3>
                <p>Membangun skema relasi Star Schema, tabel kalender standar, dan formula ukuran analitik dinamis (DAX / Agregasi SQL).</p>
            </div>
            <div class="method-card">
                <div class="method-num">04</div>
                <h3>Visualkan</h3>
                <p>Menentukan visual yang tepat: Bar/Column komparasi, Matrix hierarkis, Line tren waktu, Card metrik KPI, dan Slicer kendali.</p>
            </div>
            <div class="method-card">
                <div class="method-num">05</div>
                <h3>Sampaikan</h3>
                <p>Menyajikan dashboard interaktif kepada pemangku kepentingan, ekspor laporan berkala, dan jadwal refresh otomatis via cloud.</p>
            </div>
        </div>
    </div>
</section>

<!-- Program & Modul Section -->
<section class="landing-section" id="modul-section">
    <div class="landing-container">
        <div class="section-intro">
            <p class="eyebrow text-cyan">KURIKULUM & DAFTAR MODUL</p>
            <h2>Semua Modul Pembelajaran Siap Praktik</h2>
            <p>Pilih program yang ingin Anda kuasai. Setiap program dilengkapi dengan modul langkah-demi-langkah, contoh data aplikatif, dan latihan verifikasi mandiri.</p>
        </div>

        <div class="courses-detailed-grid">
            <?php foreach ($courses as $cIndex => $course): ?>
                <div class="course-detail-box">
                    <div class="course-box-header">
                        <div>
                            <span class="course-eyebrow-pill"><?= e($course['eyebrow']) ?></span>
                            <h3><?= e($course['title']) ?></h3>
                        </div>
                        <div class="course-box-meta">
                            <span class="badge-status-completed">✓ 100% SELESAI</span>
                            <span>📚 <?= count($course['module_list'] ?? []) ?> Modul</span>
                            <span>⏱ <?= e($course['duration']) ?></span>
                        </div>
                    </div>

                    <p class="course-box-desc"><?= e($course['summary']) ?></p>

                    <div class="course-route-badge">
                        <span>Alur Belajar:</span> <strong><?= e($course['route']) ?></strong>
                    </div>

                    <!-- Accordion Modules list inside course card -->
                    <div class="course-modules-accordion">
                        <div class="accordion-head-label">
                            <strong>Daftar Modul (<?= count($course['module_list'] ?? []) ?> Modul Pembelajaran · Semua Selesai):</strong>
                        </div>
                        <div class="modules-compact-list">
                            <?php foreach ($course['module_list'] as $m): ?>
                                <div class="mod-compact-item" style="border-left: 3px solid var(--signal);">
                                    <div class="mod-compact-num" style="color: var(--signal);">✓</div>
                                    <div class="mod-compact-body">
                                        <strong><?= e($m['title']) ?></strong>
                                        <small><span style="color: var(--signal); font-weight: 700;">Selesai</span> · <?= count($m['lesson_steps'] ?? []) ?> lesson · <?= e($m['duration']) ?></small>
                                    </div>
                                    <a class="mod-compact-link" href="<?= page_url('lesson', ['slug' => $course['slug'], 'step_id' => $m['lesson_steps'][0]['id'] ?? 0]) ?>">
                                        Buka →
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="course-box-footer">
                        <a class="button button-primary" href="<?= page_url('course', ['slug' => $course['slug']]) ?>">
                            Lihat Silabus & Pelajari Program Ini →
                        </a>
                        <?php if ($course['slug'] === 'sql-analyst'): ?>
                            <a class="button button-secondary" href="<?= page_url('quest') ?>">
                                Masuk SQL Quest
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- SQL Quest Interactive Feature Teaser -->
<section class="landing-section bg-darker" id="quest-section">
    <div class="landing-container quest-teaser-grid">
        <div class="quest-teaser-copy">
            <div class="hero-badge">
                <span class="badge-dot"></span>
                <span>INTERACTIVE DATABASE PLAYGROUND</span>
            </div>
            <h2>Uji Logika SQL Anda Langsung di SQL Quest Arena</h2>
            <p>
                Tidak perlu instalasi database atau software rumit. SQL Quest Arena menyediakan simulator database relasional nyata dengan 6 tabel operasional bisnis: armada mobil, driver operasional, karyawan HR, struktur divisi, vendor, dan invoice tagihan.
            </p>
            <ul class="quest-features-list">
                <li>
                    <strong>Tabel Bisnis Riil:</strong> Bekerja dengan dataset Indonesia (plat nomor, NIK HR, invoice vendor).
                </li>
                <li>
                    <strong>Feedback Hasil Instan:</strong> Tulis kueri SELECT, JOIN, GROUP BY, dan lihat tabel output seketika.
                </li>
                <li>
                    <strong>Skenario Studi Kasus:</strong> Selesaikan misi bisnis nyata yang sering muncul di dunia kerja.
                </li>
            </ul>
            <div style="margin-top: 2rem;">
                <a class="button button-primary button-lg" href="<?= page_url('quest') ?>">
                    Buka SQL Quest Workspace Sekarang →
                </a>
            </div>
        </div>

        <div class="quest-teaser-terminal">
            <div class="terminal-window">
                <div class="terminal-bar">
                    <span class="preview-dot dot-red"></span>
                    <span class="preview-dot dot-yellow"></span>
                    <span class="preview-dot dot-green"></span>
                    <span class="terminal-title">mysql> SQL Quest Terminal (lensa_lms)</span>
                </div>
                <div class="terminal-body">
                    <p class="term-comment">-- Mencari armada siap jalan beserta driver operasional</p>
                    <p class="term-query">
                        <span class="kw-sql">SELECT</span> m.plat_nomor, m.merek_model, m.tipe_bbm, m.status_armada<br>
                        <span class="kw-sql">FROM</span> armada_mobil m<br>
                        <span class="kw-sql">WHERE</span> m.status_armada = <span class="kw-val">'Tersedia'</span><br>
                        <span class="kw-sql">ORDER BY</span> m.tahun <span class="kw-sql">DESC</span>;
                    </p>
                    <div class="term-result-box">
                        <p class="term-success">✓ 2 rows in set (0.002 sec)</p>
                        <table class="term-table">
                            <thead>
                                <tr>
                                    <th>plat_nomor</th>
                                    <th>merek_model</th>
                                    <th>tipe_bbm</th>
                                    <th>status_armada</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>B 3344 GA</td>
                                    <td>Honda CR-V 1.5 Turbo</td>
                                    <td>Pertamax</td>
                                    <td><span class="badge-status-ok">Tersedia</span></td>
                                </tr>
                                <tr>
                                    <td>B 1234 GA</td>
                                    <td>Toyota Hilux 2.4 D</td>
                                    <td>Solar Dex</td>
                                    <td><span class="badge-status-ok">Tersedia</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Kenapa Memilih Lensa LMS -->
<section class="landing-section">
    <div class="landing-container">
        <div class="section-intro">
            <p class="eyebrow text-cyan">KEUNGGULAN LENSA</p>
            <h2>Belajar Data yang Efektif dan Berdampak Nyata</h2>
            <p>Prinsip utama kami: mengajarkan apa yang benar-benar dipakai di kantor, bukan sekadar teori hafalan.</p>
        </div>

        <div class="pillars-grid">
            <div class="pillar-card">
                <div class="pillar-icon">🎯</div>
                <h3>Bebas Teori Berbelit (Anti-AI Slop)</h3>
                <p>Setiap penjelasan langsung berorientasi pada tujuan keputusan bisnis. Tidak ada ornamen visual palsu atau materi basa-basi.</p>
            </div>
            <div class="pillar-card">
                <div class="pillar-icon">📂</div>
                <h3>Sesuai Silabus Nyata</h3>
                <p>Silabus Power BI diturunkan langsung dari modul pelatihan komprehensif, mencakup 8 modul penting dari setup hingga cloud publish.</p>
            </div>
            <div class="pillar-card">
                <div class="pillar-icon">⚡</div>
                <h3>Interaktif & Berjenjang</h3>
                <p>Setiap modul memiliki checkpoint pemahaman mandiri dan Lesson Player yang dapat melacak progres pembelajaran Anda secara rapi.</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Banner -->
<section class="landing-cta-banner">
    <div class="landing-container">
        <div class="cta-inner">
            <p class="eyebrow text-lime">MULAI SEKARANG</p>
            <h2>Siap Menjadi Analis Data yang Kompeten?</h2>
            <p>Akses seluruh modul Power BI, Excel Fondasi, dan latihan SQL Quest secara mandiri sekarang juga.</p>
            <div class="cta-buttons">
                <a class="button button-primary button-lg" href="<?= page_url('course', ['slug' => 'power-bi-tutorial']) ?>">
                    Mulai Belajar Modul 1 Power BI
                </a>
                <a class="button button-secondary button-lg" href="<?= page_url('dashboard') ?>">
                    Buka Ruang Belajar Siswa
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Public Footer -->
<footer class="public-footer">
    <div class="landing-container footer-grid">
        <div class="footer-brand-col">
            <img src="assets/img/logo-full.svg" alt="LensaLaporan" class="logo-light" height="40" style="margin-bottom: 18px;">
            <img src="assets/img/logo-white.svg" alt="LensaLaporan" class="logo-dark" height="40" style="margin-bottom: 18px;">
            <p>Platform pembelajaran data analytics, business intelligence, dan pemodelan laporan bisnis berbasis praktik nyata di Indonesia.</p>
            <small>© 2026 LensaLaporan LMS. Hak cipta dilindungi.</small>
        </div>

        <div class="footer-nav-col">
            <h4>Program Pembelajaran</h4>
            <ul>
                <li><a href="<?= page_url('course', ['slug' => 'power-bi-tutorial']) ?>">Tutorial Power BI Komprehensif (8 Modul)</a></li>
                <li><a href="<?= page_url('course', ['slug' => 'excel-fondasi']) ?>">Excel untuk Laporan yang Rapi (5 Modul)</a></li>
                <li><a href="<?= page_url('course', ['slug' => 'sql-analyst']) ?>">SQL untuk Data Analyst (4 Modul)</a></li>
                <li><a href="<?= page_url('catalog') ?>">Lihat Semua Katalog</a></li>
            </ul>
        </div>

        <div class="footer-nav-col">
            <h4>Fitur Platform</h4>
            <ul>
                <li><a href="<?= page_url('quest') ?>">SQL Quest Arena Interactive</a></li>
                <li><a href="<?= page_url('dashboard') ?>">Ruang Belajar Siswa</a></li>
                <li><a href="<?= page_url('admin_courses') ?>">Manajemen Kursus (Admin)</a></li>
                <li><a href="#metode-section">Metodologi Insight Lens</a></li>
            </ul>
        </div>
    </div>
</footer>

<script src="assets/js/app.js"></script>
</body>
</html>
