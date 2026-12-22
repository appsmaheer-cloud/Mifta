<?php
declare(strict_types=1);

/**
 * Portofolio Data Analyst & BI Trainer (Versi PHP - VPS Ready)
 * Nama: Kiagus Muhammad Miftahul Khoiry, S.IP
 * Palet Warna: Navy (#081B3D), Biru (#0B57D0), Emas (#FFD42F)
 */

if (!function_exists('e')) {
    function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

$projects = [
    [
        'id' => 'ftth-cost-control',
        'category' => 'telco',
        'category_label' => 'Telekomunikasi & FTTH',
        'title' => 'FTTH Rollout CapEx & Variance Cost Control Cockpit',
        'image' => 'assets/projects/dashboard-1.png',
        'problem' => 'Penggelaran jaringan fiber optik (FTTH) bernilai miliaran rupiah kerap mengalami keterlambatan sipil dan cost overrun material serta upah vendor yang baru disadari saat verifikasi invoice di akhir fase proyek.',
        'solution' => 'Membangun dashboard multi-cluster Power BI terintegrasi dengan data kurva S progress lapangan, pelacak Cost per Homepass (CPHP), dan sistem peringatan deviasi pagu anggaran per Work Breakdown Structure (WBS).',
        'result' => 'Siklus rekonsiliasi pengeluaran dipercepat dari mingguan menjadi harian, menekan deviasi anggaran tak terduga hingga 12%, dan memastikan akurasi data Homepass Ready for Service (RFS).',
        'tools' => ['Power BI', 'DAX', 'Power Query', 'Excel Cost Baseline'],
        'badge' => 'Enterprise CapEx'
    ],
    [
        'id' => 'sugar-mill-recovery',
        'category' => 'agri',
        'category_label' => 'Agribisnis & Pabrik Gula',
        'title' => 'Sugar Mill Cane Delivery & Rendemen Recovery Analysis',
        'image' => 'assets/projects/dashboard-2.png',
        'problem' => 'Realisasi rendemen tebu berfluktuasi tajam akibat jeda waktu antrean truk tebang ke giling (cut-to-crush) yang melebihi 24 jam serta ketidakseimbangan kapasitas giling harian.',
        'solution' => 'Merancang analitik operasional Looker Studio untuk memetakan korelasi durasi tunggu truk tebu terhadap degradasi rendemen riil per afdeling kebun dan menganalisis waktu henti gilingan pabrik.',
        'result' => 'Menemukan titik sumbatan logistik utama di jam 14.00–18.00, memberikan rekomendasi penjadwalan armada tebang-angkut yang merata, dan membantu manajemen memitigasi penurunan rendemen gula.',
        'tools' => ['Looker Studio', 'Google Sheets', 'SQL Operations'],
        'badge' => 'Manufacturing QC'
    ],
    [
        'id' => 'heavy-equipment-sap',
        'category' => 'forestry',
        'category_label' => 'Kehutanan & Logistik SAP',
        'title' => 'Heavy Equipment Fleet Availability & SAP Maintenance Cost Control',
        'image' => 'assets/projects/dashboard-3.png',
        'problem' => 'Biaya perbaikan dan sewa armada alat berat (Excavator, Loader, Dump Truck) di area konsesi hutan membengkak tanpa visibilitas alat mana yang produktif vs unit yang mengalami breakdown berkepanjangan.',
        'solution' => 'Mengembangkan pemodelan data dari ekspor SAP Plant Maintenance (PM) untuk memonitor metrik Physical Availability (PA), jam operasi efektif (HM), serta perbandingan biaya perbaikan preventif vs korektif.',
        'result' => 'Manajemen berhasil mengidentifikasi unit alat berat berbiaya perawatan tinggi (anomali 3x rata-rata), mengoptimalkan rotasi armada, dan memangkas waktu tunggu suku cadang kritis.',
        'tools' => ['Power BI', 'SAP PM/MM Data', 'Excel Power Pivot'],
        'badge' => 'Asset Optimization'
    ],
    [
        'id' => 'field-automation-gas',
        'category' => 'automation',
        'category_label' => 'Otomasi Google Platform',
        'title' => 'Otomasi Disposisi Laporan Lapangan & Rekapitulasi Real-Time',
        'image' => 'assets/projects/automation-1.png',
        'problem' => 'Pencatatan operasional harian di lapangan dilakukan melalui pesan manual yang tidak terstruktur, membebani tim administrasi 2–3 jam per hari hanya untuk kompilasi laporan dan rekap data.',
        'solution' => 'Mengembangkan aplikasi input terstruktur menggunakan Google AppSheet yang terhubung langsung ke Google Sheets, dilengkapi skrip Google Apps Script (GAS) untuk validasi otomatis dan pengiriman notifikasi instan.',
        'result' => 'Menghemat 15+ jam kerja manual per minggu, meminimalisir kesalahan entri data (human error) hingga 0%, dan mempercepat ketersediaan laporan harian bagi manajemen.',
        'tools' => ['Google Apps Script', 'Google AppSheet', 'Google Sheets API'],
        'badge' => 'Process Automation'
    ]
];

$experiences = [
    ['period' => 'Feb 2025 – Sekarang', 'role' => 'Data & BI Trainer / Instructor', 'company' => 'Mentorpowerbi & Peopleshift Academy'],
    ['period' => 'Des 2024 – Sekarang', 'role' => 'General Services Superintendent', 'company' => 'PT Pratama Nusantara Sakti (Pabrik Gula & Perkebunan)'],
    ['period' => 'Des 2022 – Des 2024', 'role' => 'Data Control & Document Control Specialist', 'company' => 'PT Atlantik Internasional Akses (Tower Bersama Group)'],
    ['period' => 'Feb 2022 – Des 2022', 'role' => 'Personnel GA & Logistics Officer', 'company' => 'Sinarmas Forestry'],
    ['period' => 'Agu 2020 – Feb 2022', 'role' => 'Assistant Manager, Provisioning & QA', 'company' => 'PT Garindo Techno Mandiri'],
    ['period' => 'Agu 2019 – Agu 2020', 'role' => 'Supervisor FTTH & QA', 'company' => 'PT Garindo Techno Mandiri'],
    ['period' => 'Okt 2017 – Agu 2019', 'role' => 'Admin Head & Koordinator FTTH', 'company' => 'PT Garindo Techno Mandiri']
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kiagus M. Miftahul Khoiry — Data Analyst & BI Trainer</title>
  <meta name="description" content="Portofolio & CV resmi Kiagus Muhammad Miftahul Khoiry - Data Analyst & BI Trainer (Power BI, Looker Studio, Excel, Apps Script, AppSheet, SAP).">
  <link rel="icon" href="assets/profile.png" type="image/png">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">

  <style>
    :root {
      --navy: #081B3D;
      --navy-card: #0E2650;
      --navy-light: #16366E;
      --blue: #0B57D0;
      --blue-hover: #0842A0;
      --gold: #FFD42F;
      --gold-dark: #B8860B;
      --ink: #1A1A1A;
      --gray: #555555;
      --line: #E1E8F5;
      --soft: #F4F8FD;
      --white: #FFFFFF;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body {
      font-family: 'IBM Plex Sans', system-ui, -apple-system, sans-serif;
      color: var(--ink);
      background: #FAFBFC;
      line-height: 1.65;
    }

    /* Header Nav */
    header.site-header {
      background: var(--navy);
      position: sticky;
      top: 0;
      z-index: 100;
      border-bottom: 2px solid var(--gold);
    }
    .nav-container {
      max-width: 1140px;
      margin: 0 auto;
      padding: 14px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .brand-logo {
      font-family: 'Space Grotesk', sans-serif;
      font-size: 1.15rem;
      font-weight: 700;
      color: #fff;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .brand-logo span { color: var(--gold); }
    .nav-menu {
      display: flex;
      gap: 20px;
      align-items: center;
      list-style: none;
    }
    .nav-menu a {
      color: #E1E8F5;
      text-decoration: none;
      font-size: 0.92rem;
      font-weight: 500;
      transition: color 0.2s;
    }
    .nav-menu a:hover { color: var(--gold); }
    .btn-cta-nav {
      background: var(--gold);
      color: var(--navy) !important;
      font-weight: 700 !important;
      padding: 7px 16px;
      border-radius: 6px;
      transition: transform 0.2s, background 0.2s !important;
    }
    .btn-cta-nav:hover {
      background: #FFE066 !important;
      transform: translateY(-1px);
    }

    /* Hero Section */
    .hero-section {
      background: linear-gradient(180deg, var(--navy) 0%, #061530 100%);
      color: #fff;
      padding: 48px 20px 64px;
      position: relative;
    }
    .hero-container {
      max-width: 1140px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1fr 340px;
      gap: 40px;
      align-items: center;
    }
    .hero-tag {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(255, 212, 47, 0.15);
      border: 1px solid var(--gold);
      color: var(--gold);
      padding: 4px 14px;
      border-radius: 20px;
      font-size: 0.85rem;
      font-weight: 600;
      margin-bottom: 16px;
    }
    .hero-title {
      font-family: 'Space Grotesk', sans-serif;
      font-size: 2.5rem;
      line-height: 1.2;
      margin-bottom: 16px;
    }
    .hero-title span { color: var(--gold); }
    .hero-desc {
      font-size: 1.1rem;
      color: #D8E2F5;
      margin-bottom: 24px;
      max-width: 650px;
    }
    .hero-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
    }
    .btn-primary {
      background: var(--blue);
      color: #fff;
      padding: 12px 24px;
      border-radius: 8px;
      font-weight: 600;
      text-decoration: none;
      transition: 0.2s;
      border: 1px solid rgba(255,255,255,0.1);
      display: inline-block;
    }
    .btn-primary:hover { background: var(--blue-hover); }
    .btn-gold {
      background: var(--gold);
      color: var(--navy);
      padding: 12px 24px;
      border-radius: 8px;
      font-weight: 700;
      text-decoration: none;
      transition: 0.2s;
      display: inline-block;
    }
    .btn-gold:hover { background: #FFE066; }
    .btn-outline {
      background: transparent;
      color: #fff;
      border: 1px solid #D8E2F5;
      padding: 12px 24px;
      border-radius: 8px;
      font-weight: 600;
      text-decoration: none;
      transition: 0.2s;
      display: inline-block;
    }
    .btn-outline:hover {
      border-color: var(--gold);
      color: var(--gold);
    }

    .hero-profile-card {
      background: var(--navy-card);
      border: 1px solid var(--navy-light);
      border-radius: 16px;
      padding: 28px;
      text-align: center;
      box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }
    .hero-profile-img {
      width: 140px;
      height: 140px;
      border-radius: 50%;
      border: 4px solid var(--gold);
      object-fit: cover;
      margin-bottom: 16px;
      background: #fff;
    }
    .profile-name {
      font-family: 'Space Grotesk', sans-serif;
      font-size: 1.25rem;
      font-weight: 700;
      color: #fff;
    }
    .profile-sub {
      color: var(--gold);
      font-size: 0.9rem;
      font-weight: 500;
      margin-bottom: 16px;
    }
    .profile-links {
      display: flex;
      justify-content: center;
      gap: 10px;
      flex-wrap: wrap;
    }
    .badge-link {
      display: inline-block;
      padding: 6px 12px;
      border-radius: 6px;
      font-size: 0.82rem;
      font-weight: 600;
      text-decoration: none;
    }
    .badge-linkedin { background: #0B57D0; color: #fff; }
    .badge-whatsapp { background: #16A34A; color: #fff; }
    .badge-email { background: #475569; color: #fff; }

    /* Metrics Bar */
    .metrics-bar {
      background: var(--white);
      border-bottom: 1px solid var(--line);
      padding: 24px 20px;
    }
    .metrics-grid {
      max-width: 1140px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
      text-align: center;
    }
    .metric-item {
      padding: 8px 12px;
      border-right: 1px solid var(--line);
    }
    .metric-item:last-child { border-right: none; }
    .metric-num {
      font-family: 'Space Grotesk', sans-serif;
      font-size: 2rem;
      font-weight: 700;
      color: var(--navy);
    }
    .metric-label {
      font-size: 0.88rem;
      color: var(--gray);
      margin-top: 2px;
    }

    /* Main Container */
    .container {
      max-width: 1140px;
      margin: 0 auto;
      padding: 56px 20px;
    }
    .section-header {
      margin-bottom: 32px;
    }
    .section-subtitle {
      color: var(--blue);
      font-weight: 700;
      text-transform: uppercase;
      font-size: 0.85rem;
      letter-spacing: 0.05em;
    }
    .section-title {
      font-family: 'Space Grotesk', sans-serif;
      font-size: 1.9rem;
      color: var(--navy);
      margin-top: 4px;
    }

    /* Project Filter */
    .filter-bar {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-bottom: 32px;
    }
    .filter-btn {
      background: var(--white);
      border: 1px solid var(--line);
      padding: 8px 16px;
      border-radius: 20px;
      font-size: 0.88rem;
      font-weight: 500;
      color: var(--ink);
      cursor: pointer;
      transition: 0.2s;
    }
    .filter-btn:hover, .filter-btn.active {
      background: var(--navy);
      color: var(--gold);
      border-color: var(--navy);
    }

    /* Projects Grid */
    .projects-grid {
      display: flex;
      flex-direction: column;
      gap: 32px;
    }
    .project-card {
      background: var(--white);
      border: 1px solid var(--line);
      border-radius: 12px;
      overflow: hidden;
      display: grid;
      grid-template-columns: 460px 1fr;
      box-shadow: 0 4px 16px rgba(8, 27, 61, 0.04);
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .project-card:hover {
      box-shadow: 0 8px 24px rgba(8, 27, 61, 0.08);
      transform: translateY(-2px);
    }
    .project-image-box {
      background: #0E2650;
      position: relative;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .project-image-box img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform 0.3s;
    }
    .project-card:hover .project-image-box img {
      transform: scale(1.03);
    }
    .project-category-tag {
      position: absolute;
      top: 12px;
      left: 12px;
      background: rgba(8, 27, 61, 0.85);
      backdrop-filter: blur(4px);
      color: var(--gold);
      font-size: 0.78rem;
      font-weight: 600;
      padding: 4px 10px;
      border-radius: 4px;
      border: 1px solid rgba(255, 212, 47, 0.4);
    }
    .project-info {
      padding: 28px 32px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .project-title {
      font-family: 'Space Grotesk', sans-serif;
      font-size: 1.35rem;
      color: var(--navy);
      margin-bottom: 16px;
      line-height: 1.3;
    }
    .project-details {
      display: flex;
      flex-direction: column;
      gap: 12px;
      font-size: 0.92rem;
    }
    .detail-item strong {
      display: inline-block;
      width: 75px;
      color: var(--navy);
      font-weight: 600;
    }
    .detail-item.hasil {
      background: var(--soft);
      padding: 10px 14px;
      border-radius: 6px;
      border-left: 3px solid var(--blue);
    }
    .detail-item.hasil strong { color: var(--blue); }
    .project-tools {
      margin-top: 20px;
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
    }
    .tool-badge {
      background: var(--soft);
      border: 1px solid var(--line);
      color: var(--blue);
      font-size: 0.8rem;
      font-weight: 600;
      padding: 3px 10px;
      border-radius: 6px;
    }

    /* Training & CV Promo Box */
    .lms-bridge-box {
      background: linear-gradient(135deg, var(--navy) 0%, #0F3370 100%);
      color: #fff;
      border-radius: 16px;
      padding: 40px;
      margin: 48px 0;
      display: grid;
      grid-template-columns: 1fr auto;
      gap: 28px;
      align-items: center;
      border: 2px solid var(--gold);
    }
    .lms-bridge-content h3 {
      font-family: 'Space Grotesk', sans-serif;
      font-size: 1.6rem;
      color: var(--gold);
      margin-bottom: 8px;
    }
    .lms-bridge-content p {
      color: #E1E8F5;
      font-size: 1rem;
      max-width: 650px;
    }

    /* Experience Table */
    .table-card {
      background: var(--white);
      border: 1px solid var(--line);
      border-radius: 12px;
      overflow: hidden;
    }
    table.data-table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
    }
    table.data-table th {
      background: var(--navy);
      color: #fff;
      padding: 14px 20px;
      font-family: 'Space Grotesk', sans-serif;
      font-size: 0.92rem;
    }
    table.data-table td {
      padding: 14px 20px;
      border-bottom: 1px solid var(--line);
      font-size: 0.95rem;
    }
    table.data-table tr:hover td { background: var(--soft); }

    /* Footer */
    footer.site-footer {
      background: var(--navy);
      color: #D8E2F5;
      text-align: center;
      padding: 40px 20px;
      border-top: 3px solid var(--gold);
      font-size: 0.9rem;
    }
    footer a { color: var(--gold); text-decoration: none; }

    @media (max-width: 900px) {
      .hero-container { grid-template-columns: 1fr; }
      .metrics-grid { grid-template-columns: repeat(2, 1fr); }
      .project-card { grid-template-columns: 1fr; }
      .project-image-box { height: 240px; }
      .lms-bridge-box { grid-template-columns: 1fr; text-align: center; }
    }
    @media (max-width: 600px) {
      .nav-menu { display: none; }
      .metrics-grid { grid-template-columns: 1fr; }
      .metric-item { border-right: none; border-bottom: 1px solid var(--line); padding: 12px 0; }
    }
  </style>
</head>
<body>

<header class="site-header">
  <div class="nav-container">
    <a href="#" class="brand-logo">
      <span>◆</span> Kiagus Miftahul Khoiry
    </a>
    <ul class="nav-menu">
      <li><a href="#proyek">Portfolio Proyek</a></li>
      <li><a href="#trainer">BI Trainer</a></li>
      <li><a href="#pengalaman">Pengalaman</a></li>
      <li><a href="cv.php" class="btn-cta-nav">Lihat &amp; Download CV →</a></li>
    </ul>
  </div>
</header>

<section class="hero-section">
  <div class="hero-container">
    <div>
      <div class="hero-tag">⚡ 8+ Tahun Pengalaman Analitik Operasional</div>
      <h1 class="hero-title">Data Analyst & <span>BI Trainer</span></h1>
      <p class="hero-desc">
        Mengubah kompleksitas data operasional lintas industri (Telekomunikasi FTTH, Kehutanan SAP, & Agribisnis) menjadi dashboard visual berbobot keputusan manajemen, serta melatih talenta korporat menguasai Business Intelligence.
      </p>
      <div class="hero-actions">
        <a href="#proyek" class="btn-primary">Jelajahi Proyek Analitik</a>
        <a href="cv.php" class="btn-gold">Buka CV (Siap Print / PDF)</a>
        <a href="mailto:taoel.telecaster@gmail.com" class="btn-outline">Diskusi Proyek / Training</a>
      </div>
    </div>

    <div class="hero-profile-card">
      <img src="assets/profile.png" alt="Kiagus M. Miftahul Khoiry" class="hero-profile-img">
      <div class="profile-name">Kiagus Miftahul Khoiry, S.IP</div>
      <div class="profile-sub">Data Analyst & BI Trainer</div>
      <div class="profile-links">
        <a href="https://linkedin.com/in/tatanalyst" target="_blank" class="badge-link badge-linkedin">LinkedIn</a>
        <a href="https://wa.me/6281362244354" target="_blank" class="badge-link badge-whatsapp">WhatsApp</a>
        <a href="mailto:taoel.telecaster@gmail.com" class="badge-link badge-email">Email</a>
      </div>
    </div>
  </div>
</section>

<div class="metrics-bar">
  <div class="metrics-grid">
    <div class="metric-item">
      <div class="metric-num">8+</div>
      <div class="metric-label">Tahun Pengalaman Kerja</div>
    </div>
    <div class="metric-item">
      <div class="metric-num">3</div>
      <div class="metric-label">Industri Strategis (Telko, Kehutanan, Agribisnis)</div>
    </div>
    <div class="metric-item">
      <div class="metric-num">90%+</div>
      <div class="metric-label">Partisipasi Kelas & Hands-on Challenge</div>
    </div>
    <div class="metric-item">
      <div class="metric-num">360+</div>
      <div class="metric-label">Slide Kurikulum & Lab Praktik BI</div>
    </div>
  </div>
</div>

<main class="container">

  <!-- Section Proyek -->
  <div class="section-header" id="proyek">
    <div class="section-subtitle">Studi Kasus Nyata</div>
    <h2 class="section-title">Portfolio Proyek Data Analyst</h2>
  </div>

  <div class="filter-bar">
    <button class="filter-btn active" onclick="filterProjects(event, 'all')">Semua Proyek (<?= count($projects) ?>)</button>
    <button class="filter-btn" onclick="filterProjects(event, 'telco')">Telekomunikasi & FTTH</button>
    <button class="filter-btn" onclick="filterProjects(event, 'agri')">Agribisnis & Pabrik Gula</button>
    <button class="filter-btn" onclick="filterProjects(event, 'forestry')">Kehutanan & Logistik SAP</button>
    <button class="filter-btn" onclick="filterProjects(event, 'automation')">Otomasi Google Platform</button>
  </div>

  <div class="projects-grid">
    <?php foreach ($projects as $p): ?>
      <article class="project-card" data-category="<?= e($p['category']) ?>">
        <div class="project-image-box">
          <img src="<?= e($p['image']) ?>" alt="<?= e($p['title']) ?>" loading="lazy">
          <div class="project-category-tag"><?= e($p['category_label']) ?></div>
        </div>
        <div class="project-info">
          <div>
            <h3 class="project-title"><?= e($p['title']) ?></h3>
            <div class="project-details">
              <div class="detail-item">
                <strong>Masalah:</strong> <?= e($p['problem']) ?>
              </div>
              <div class="detail-item">
                <strong>Solusi:</strong> <?= e($p['solution']) ?>
              </div>
              <div class="detail-item hasil">
                <strong>Hasil:</strong> <?= e($p['result']) ?>
              </div>
            </div>
          </div>
          <div class="project-tools">
            <?php foreach ($p['tools'] as $tool): ?>
              <span class="tool-badge"><?= e($tool) ?></span>
            <?php endforeach; ?>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>

  <!-- Box Promo Trainer & CV -->
  <div class="lms-bridge-box" id="trainer">
    <div class="lms-bridge-content">
      <h3>👨‍🏫 Data & BI Trainer · Mentorpowerbi × Peopleshift Academy</h3>
      <p>
        Sejak Februari 2025 aktif membimbing profesional korporasi menguasai Power BI, Looker Studio, dan Excel (kelas online & tatap muka, bilingual ID/EN) berbasis studi kasus nyata.
      </p>
    </div>
    <div>
      <a href="cv.php" class="btn-gold">Lihat CV Lengkap →</a>
    </div>
  </div>

  <!-- Pengalaman Kerja -->
  <div class="section-header" id="pengalaman" style="margin-top: 48px;">
    <div class="section-subtitle">Rekam Jejak Karir</div>
    <h2 class="section-title">Pengalaman Kerja Profesional</h2>
  </div>

  <div class="table-card">
    <table class="data-table">
      <thead>
        <tr>
          <th style="width: 25%;">Periode</th>
          <th style="width: 40%;">Posisi / Jabatan</th>
          <th>Perusahaan / Lembaga</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($experiences as $exp): ?>
          <tr>
            <td style="font-weight: 600; color: var(--blue);"><?= e($exp['period']) ?></td>
            <td style="font-weight: 600; color: var(--navy);"><?= e($exp['role']) ?></td>
            <td><?= e($exp['company']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

</main>

<footer class="site-footer">
  <div style="max-width: 1140px; margin: 0 auto;">
    <p style="font-weight: 600; color: #fff; margin-bottom: 8px;">Kiagus Muhammad Miftahul Khoiry, S.IP</p>
    <p style="margin-bottom: 16px;">Data Analyst & Business Intelligence Trainer · Palembang / Jakarta</p>
    <p style="font-size: 0.85rem; color: #8FA6D0;">
      <a href="cv.php">CV (Print/PDF)</a> · <a href="mailto:taoel.telecaster@gmail.com">Email</a> · <a href="https://linkedin.com/in/tatanalyst" target="_blank">LinkedIn</a> · <a href="https://wa.me/6281362244354" target="_blank">WhatsApp</a>
    </p>
  </div>
</footer>

<script>
  function filterProjects(evt, cat) {
    const cards = document.querySelectorAll('.project-card');
    const btns = document.querySelectorAll('.filter-btn');

    btns.forEach(b => b.classList.remove('active'));
    evt.target.classList.add('active');

    cards.forEach(card => {
      if (cat === 'all' || card.getAttribute('data-category') === cat) {
        card.style.display = 'grid';
      } else {
        card.style.display = 'none';
      }
    });
  }
</script>

</body>
</html>
