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
    <link rel="stylesheet" href="assets/css/tokens.css">
    <link rel="stylesheet" href="assets/css/app.css">
    <style>
        body, h1, h2, h3, h4, p, a, button, input, select, textarea, li {
            font-family: "Segoe UI Light", "Segoe UI", -apple-system, BlinkMacSystemFont, sans-serif;
            font-weight: 300;
        }
        strong, b, th { font-weight: 600; }
        .hero-title { letter-spacing: -0.02em; font-weight: 300; }
    </style>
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
            <a href="#roadmap-section">Roadmap</a>
            <a href="#dataset-section">Dataset &amp; Role</a>
            <a href="<?= page_url('visual_studio') ?>">Visual Studio</a>
            <a href="<?= page_url('catalog') ?>">Katalog</a>
            <a href="#paket-section">Paket &amp; Private</a>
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
                <span>MEMBUAT LAPORAN DARI KACAMATA USER &amp; PENGAMBIL KEPUTUSAN</span>
            </div>
            <h1 class="hero-title">
                Ubah Data Mentah Menjadi <span class="text-cyan">Laporan Jelas</span> yang Siap Diputuskan <span class="text-lime">User &amp; Manajemen</span>.
            </h1>
            <p class="hero-lead">
                Bukan sekadar menghafal rumus atau kode. Pelajari cara merancang laporan yang benar-benar dibutuhkan pembaca melalui <strong>Excel</strong>, <strong>SQL</strong>, dan <strong>Power BI</strong> — mulai dari merapikan data hingga dashboard eksekutif.
            </p>
            <div class="hero-buttons">
                <a class="button button-primary button-lg" href="<?= page_url('register') ?>">
                    Daftar Email · Mulai Trial Gratis
                </a>
                <a class="button button-secondary button-lg" href="#paket-section">
                    Lihat Silabus &amp; Kelas Private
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
                <h3>Fokus Studi Kasus Kerja</h3>
                <p>Setiap penjelasan langsung berorientasi pada tujuan keputusan bisnis di kantor — terstruktur, ringkas, dan langsung bisa dipraktikkan.</p>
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

<!-- Roadmap Menjadi Data Analyst (End-to-End -> BI Tools) -->
<section class="landing-section" id="roadmap-section" style="background: var(--bg-surface-alt, #f8fafc); border-top: 1px solid var(--border-subtle, #e2e8f0); border-bottom: 1px solid var(--border-subtle, #e2e8f0);">
    <div class="landing-container">
        <div class="section-intro">
            <p class="eyebrow text-cyan">ROADMAP DATA ANALYST (DARI KACAMATA USER)</p>
            <h2>Urutan Belajar: Bisa Apa Dulu Sebelum Masuk ke Tools BI</h2>
            <p>Supaya tidak bingung di awal, kuasai fondasi data dan cara memilih visual terlebih dahulu sebelum membangun dashboard di <strong>Power BI, Tableau, atau Looker Studio</strong>.</p>
        </div>

        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap:14px;">
            <div class="pillar-card">
                <div style="font-size:11px;font-weight:600;color:#0284c7;margin-bottom:6px;">TAHAP 1 · MENGERTI DATA</div>
                <h3 style="margin:0 0 6px;font-size:16px;">Excel Fondasi</h3>
                <p style="font-size:13px;margin:0;">Rapikan tabel mentah, validasi input bebas salah ketik, rumus lookup, dan rekap otomatis tanpa copy-paste.</p>
            </div>
            <div class="pillar-card">
                <div style="font-size:11px;font-weight:600;color:#0284c7;margin-bottom:6px;">TAHAP 2 · MENGOLAH DATA</div>
                <h3 style="margin:0 0 6px;font-size:16px;">SQL Query</h3>
                <p style="font-size:13px;margin:0;">Ambil data lintas tabel (<code>JOIN</code>), hitung KPI (<code>GROUP BY</code>), dan temukan anomali langsung dari database.</p>
            </div>
            <div class="pillar-card">
                <div style="font-size:11px;font-weight:600;color:#059669;margin-bottom:6px;">TAHAP 3 · MENGERTI VISUAL</div>
                <h3 style="margin:0 0 6px;font-size:16px;">LensaVisual Studio</h3>
                <p style="font-size:13px;margin:0 0 10px;">Praktik ala RAWGraphs.io: pilih grafik tepat untuk perbandingan, tren, komposisi, &amp; korelasi.</p>
                <a href="<?= page_url('visual_studio') ?>" style="font-size:12.5px;color:#0284c7;font-weight:600;text-decoration:none;">Coba Visual Studio →</a>
            </div>
            <div class="pillar-card">
                <div style="font-size:11px;font-weight:600;color:#6366f1;margin-bottom:6px;">TAHAP 4 · BI TOOLS</div>
                <h3 style="margin:0 0 6px;font-size:16px;">Power BI · Tableau · Looker</h3>
                <p style="font-size:13px;margin:0;">Susun dashboard eksekutif 1 halaman: pilih <strong>Power BI</strong> (ekosistem Microsoft), <strong>Tableau</strong> (eksplorasi visual), atau <strong>Looker Studio</strong> (Google Sheets/web).</p>
            </div>
            <div class="pillar-card">
                <div style="font-size:11px;font-weight:600;color:#d97706;margin-bottom:6px;">TAHAP 5 · STUDI KASUS</div>
                <h3 style="margin:0 0 6px;font-size:16px;">Kelas Private</h3>
                <p style="font-size:13px;margin:0 0 10px;">Bangun laporan nyata sesuai bisnis &amp; jabatan perusahaan Anda bersama Owner.</p>
                <a href="#paket-section" style="font-size:12.5px;color:#0284c7;font-weight:600;text-decoration:none;">Lihat Paket Private →</a>
            </div>
        </div>
    </div>
</section>

<!-- Dataset & Silabus per Bisnis & Jabatan -->
<section class="landing-section" id="dataset-section">
    <div class="landing-container">
        <div class="section-intro">
            <p class="eyebrow text-cyan">RELEVAN DENGAN PEKERJAAN ANDA</p>
            <h2>Pilih Dataset &amp; Silabus Sesuai Bisnis &amp; Jabatan</h2>
            <p>Setiap jabatan melihat laporan dari sudut pandang berbeda. Pilih bidang bisnis dan peran Anda untuk melihat contoh dataset, modul latihan awal (Trial), hingga pendampingan Kelas Private.</p>
        </div>

        <div style="background: var(--bg-surface, #ffffff); border: 1px solid var(--border-subtle, #e2e8f0); border-radius: 14px; padding: 24px; box-shadow: 0 6px 24px rgba(15, 23, 42, 0.04);">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 20px;">
                <div>
                    <label for="ds-biz" style="display:block; font-size:12px; font-weight:700; text-transform:uppercase; color:var(--fg-muted, #64748b); margin-bottom:6px;">Bidang Bisnis</label>
                    <select id="ds-biz" style="width:100%; padding:10px 12px; border-radius:8px; border:1px solid var(--border-subtle, #cbd5e1); background:var(--bg-surface, #fff); font-weight:600;">
                        <option value="agro">Agribisnis, Pabrik &amp; Manufaktur</option>
                        <option value="retail">Retail, Distribusi &amp; Penjualan</option>
                        <option value="hrga">HRGA, Umum &amp; Operasional Kantor</option>
                        <option value="finance">Finance, Accounting &amp; Kas</option>
                    </select>
                </div>
                <div>
                    <label for="ds-role" style="display:block; font-size:12px; font-weight:700; text-transform:uppercase; color:var(--fg-muted, #64748b); margin-bottom:6px;">Jabatan / Kacamata User</label>
                    <select id="ds-role" style="width:100%; padding:10px 12px; border-radius:8px; border:1px solid var(--border-subtle, #cbd5e1); background:var(--bg-surface, #fff); font-weight:600;">
                        <option value="staff">Staff / Admin Pelaksana</option>
                        <option value="spv">Supervisor / Data Analyst</option>
                        <option value="mgr">Manager / Pengambil Keputusan</option>
                    </select>
                </div>
            </div>

            <div id="ds-preview" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 18px; padding: 18px; border-radius: 10px; background: var(--bg-surface-alt, #f8fafc); border: 1px solid var(--border-subtle, #e2e8f0);">
                <div>
                    <div style="font-size:11px; font-weight:700; color:#0284c7; text-transform:uppercase; margin-bottom:6px;">Contoh Dataset Latihan</div>
                    <h3 id="ds-title" style="margin:0 0 8px; font-size:17px;"></h3>
                    <p id="ds-cols" style="font-size:13px; color:var(--fg-muted, #64748b); margin:0 0 10px;"></p>
                    <div id="ds-goal" style="font-size:13px; padding:10px 12px; border-radius:8px; background:var(--bg-surface, #fff); border-left:3px solid #0284c7;"></div>
                </div>
                <div style="display:flex; flex-direction:column; justify-content:space-between; gap:14px;">
                    <div>
                        <div style="font-size:11px; font-weight:700; color:#059669; text-transform:uppercase; margin-bottom:6px;">Silabus &amp; Modul Awal (Trial)</div>
                        <ul id="ds-syllabus" style="margin:0; padding-left:18px; font-size:13.5px; line-height:1.7;"></ul>
                    </div>
                    <div style="display:flex; flex-wrap:wrap; gap:10px;">
                        <a id="ds-csv-btn" class="button button-secondary" href="<?= page_url('download_sample', ['biz' => 'agro', 'role' => 'staff', 'type' => 'csv']) ?>">Download Dataset (.csv)</a>
                        <a id="ds-sql-btn" class="button button-secondary" href="<?= page_url('download_sample', ['biz' => 'agro', 'role' => 'staff', 'type' => 'sql']) ?>">Download SQL Trial (.sql)</a>
                        <a id="ds-private-btn" class="button button-primary" href="<?= page_url('cv') ?>">Lanjut Kelas Private →</a>
                    </div>
                    <small style="color:var(--fg-muted, #64748b); font-size:12px;">Catatan: Download dataset &amp; SQL Trial wajib login email. Download <strong>file PPT asli</strong> khusus member <strong>PRO / Private</strong>.</small>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    var DATA = {
        agro: {
            name: 'Agribisnis, Pabrik & Manufaktur',
            dataset: 'Laporan Produksi Harian, Rendemen & Downtime Mesin (CSV/Excel)',
            cols: 'Kolom utama: tanggal, shift, unit_mesin, tonase_masuk, hasil_produksi, jam_downtime, status_target'
        },
        retail: {
            name: 'Retail, Distribusi & Penjualan',
            dataset: 'Transaksi Penjualan Cabang, Margin & Perputaran Stok (CSV/SQL)',
            cols: 'Kolom utama: no_faktur, tanggal, cabang, kategori_sku, qty_terjual, omzet, hpp, stok_akhir'
        },
        hrga: {
            name: 'HRGA, Umum & Operasional Kantor',
            dataset: 'Rekap Kehadiran, Permintaan ATK, Kendaraan & Fasilitas (Excel/SQL)',
            cols: 'Kolom utama: nik, departemen, jenis_layanan, tanggal_pengajuan, sla_jam, biaya_operasional, status'
        },
        finance: {
            name: 'Finance, Accounting & Kas',
            dataset: 'Mutasi Kas Harian, Realisasi Budget vs Aktual & Aging Piutang',
            cols: 'Kolom utama: kode_akun, cost_center, periode, anggaran, realisasi, selisih_pct, status_jatuh_tempo'
        }
    };
    var ROLES = {
        staff: {
            label: 'Staff / Admin Pelaksana',
            goal: 'Fokus Kacamata User: Mengolah input harian yang berantakan menjadi tabel bersih bebas salah ketik & siap rekap cepat.',
            syl: [
                'Modul 1 (Trial): Standarisasi Tabel & Validasi Data Excel',
                'Modul 2 (Trial): Lookup & Rekap Otomatis Tanpa Copy-Paste',
                'Lanjutan (Private): Template Kerja Harian Khusus Jabatan Anda'
            ]
        },
        spv: {
            label: 'Supervisor / Data Analyst',
            goal: 'Fokus Kacamata User: Menggabungkan banyak sumber data (Excel + SQL) dan menemukan anomali sebelum dilaporkan ke atasan.',
            syl: [
                'Modul 1 (Trial): Query SQL Dasar & Penggabungan Tabel (JOIN)',
                'Modul 2 (Trial): Pemodelan Relasi & Pivot KPI Mingguan',
                'Lanjutan (Private): Otomasi Laporan & Studi Kasus Tim Anda'
            ]
        },
        mgr: {
            label: 'Manager / Pengambil Keputusan',
            goal: 'Fokus Kacamata User: Membaca ringkasan eksekutif 1 halaman (KPI, tren, deviasi target) dalam 30 detik.',
            syl: [
                'Modul 1 (Trial): Membaca Struktur Dashboard & KPI Bisnis',
                'Modul 2 (Trial): Drill-Down Masalah di Power BI Desktop',
                'Lanjutan (Private): Desain Dashboard Eksekutif Perusahaan Anda'
            ]
        }
    };
    function renderDs() {
        var b = document.getElementById('ds-biz').value;
        var r = document.getElementById('ds-role').value;
        var d = DATA[b], ro = ROLES[r];
        document.getElementById('ds-title').textContent = d.dataset;
        document.getElementById('ds-cols').textContent = d.cols;
        document.getElementById('ds-goal').innerHTML = '<strong>' + ro.label + ':</strong> ' + ro.goal;
        document.getElementById('ds-syllabus').innerHTML = ro.syl.map(function (s) { return '<li>' + s + '</li>'; }).join('');
        document.getElementById('ds-csv-btn').href = '<?= page_url('download_sample') ?>&biz=' + encodeURIComponent(b) + '&role=' + encodeURIComponent(r) + '&type=csv';
        document.getElementById('ds-sql-btn').href = '<?= page_url('download_sample') ?>&biz=' + encodeURIComponent(b) + '&role=' + encodeURIComponent(r) + '&type=sql';
        document.getElementById('ds-private-btn').href = '<?= page_url('cv') ?>&biz=' + encodeURIComponent(d.name) + '&role=' + encodeURIComponent(ro.label);
    }
    document.getElementById('ds-biz').addEventListener('change', renderDs);
    document.getElementById('ds-role').addEventListener('change', renderDs);
    renderDs();
})();
</script>

<!-- Paket Belajar & Profil Owner -->
<section class="landing-section" id="paket-section" style="background: var(--bg-surface-alt, #f8fafc); border-top: 1px solid var(--border-subtle, #e2e8f0); border-bottom: 1px solid var(--border-subtle, #e2e8f0);">
    <div class="landing-container">
        <div class="section-intro">
            <p class="eyebrow text-cyan">PILIHAN AKSES &amp; BIMBINGAN</p>
            <h2>Mulai Trial Gratis, Lanjut Subscribe atau Kelas Private</h2>
            <p>Daftar email untuk mencoba silabus dan kuis interaktif secara gratis. Aktifkan akses penuh atau jadwalkan kelas private langsung bersama Owner.</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-bottom: 28px;">
            <div class="pillar-card" style="display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <span class="badge-tier-free" style="display:inline-block;margin-bottom:10px;">TRIAL GRATIS (WAJIB EMAIL)</span>
                    <h3>Eksplorasi Silabus &amp; Kuis</h3>
                    <p style="margin-bottom: 12px;">Cocok untuk mencoba alur belajar dan latihan dasar sebelum berlangganan.</p>
                    <ul style="padding-left: 18px; margin: 0 0 18px; line-height: 1.7; font-size: 14px;">
                        <li>Akses Modul 1 (Power BI, Excel, SQL)</li>
                        <li>Akses Trial SQL Quest &amp; Lab Interaktif</li>
                        <li>Pelacakan progres belajar per akun email</li>
                    </ul>
                </div>
                <a class="button button-secondary" href="<?= page_url('register') ?>">Daftar Email (Trial Gratis)</a>
            </div>

            <div class="pillar-card" style="border: 2px solid #0284c7; display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <span class="badge-tier-pro" style="display:inline-block;margin-bottom:10px;">SUBSCRIBE PRO &amp; PRIVATE</span>
                    <h3>Silabus Penuh + Praktek Online</h3>
                    <p style="margin-bottom: 12px;">Akses seluruh materi intensif maupun bimbingan private 1-on-1 / tim perusahaan.</p>
                    <ul style="padding-left: 18px; margin: 0 0 18px; line-height: 1.7; font-size: 14px;">
                        <li>Terbuka seluruh <?= (int)$totalModulesCount ?> modul &amp; <?= (int)$totalLessonsCount ?> materi lengkap</li>
                        <li>Semua level SQL Quest &amp; Lab Praktik Online</li>
                        <li>Opsi Kelas Private / Corporate Training bersama Owner</li>
                    </ul>
                </div>
                <a class="button button-primary" href="<?= page_url('cv') ?>">Hubungi Owner / Daftar Subscribe →</a>
            </div>
        </div>

        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; padding: 18px 22px; border-radius: 12px; background: var(--bg-surface, #ffffff); border: 1px solid var(--border-subtle, #e2e8f0);">
            <div style="display: flex; align-items: center; gap: 14px;">
                <img src="assets/img/profile.png" alt="Muhammad Miftahul Khoiry" style="width: 56px; height: 56px; border-radius: 50%; object-fit: cover; border: 2px solid #0284c7;">
                <div>
                    <div style="font-size: 12px; font-weight: 700; color: #0284c7; text-transform: uppercase;">Owner &amp; Lead Instructor</div>
                    <div style="font-size: 16px; font-weight: 800;">Kiagus Muhammad Miftahul Khoiry</div>
                    <div style="font-size: 13px; color: var(--fg-muted, #64748b);">Data Analytics, Business Intelligence, Excel Automation &amp; SQL</div>
                </div>
            </div>
            <a class="button button-quiet" href="<?= page_url('cv') ?>">Lihat Profil &amp; Portofolio Owner →</a>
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
