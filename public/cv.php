<?php
declare(strict_types=1);

/**
 * Curriculum Vitae (CV) — Versi PHP (Print-Ready A4 / Save as PDF)
 * Kiagus Muhammad Miftahul Khoiry, S.IP
 */

if (!function_exists('e')) {
    function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

$profile = [
    'name' => 'Kiagus Muhammad Miftahul Khoiry, S.IP',
    'title' => 'Data Analyst & Business Intelligence Trainer',
    'location' => 'Palembang / Jakarta, Indonesia',
    'email' => 'taoel.telecaster@gmail.com',
    'phone' => '+62 813-6224-4354',
    'whatsapp' => 'https://wa.me/6281362244354',
    'linkedin' => 'https://linkedin.com/in/tatanalyst',
    'linkedin_label' => 'linkedin.com/in/tatanalyst',
    'github' => 'https://github.com/appsmaheer-cloud/Mifta',
    'portfolio' => 'https://appsmaheer-cloud.github.io/Mifta/',
    'summary' => 'Data Analyst & Business Intelligence Trainer dengan pengalaman 8+ tahun di industri Telekomunikasi (FTTH, QA, Project Control), Kehutanan (GA, Logistik, SAP), dan Agribisnis (Pabrik Gula & Perkebunan). Berpengalaman merancang dashboard operasional (Power BI, Looker Studio, Excel), mengelola data warehousing dan pengarsipan database, serta membangun otomasi pelaporan menggunakan Google Apps Script dan Google AppSheet. Sejak Februari 2025 aktif mengajar Power BI, Looker Studio, dan Excel korporat melalui Mentorpowerbi dan Peopleshift Academy.'
];

$skills = [
    [
        'group' => 'BI & Visualisasi Data',
        'items' => 'Microsoft Power BI (DAX, Power Query, Data Modeling), Looker Studio, Google Data Studio, Microsoft Excel (Power Pivot, Macro)'
    ],
    [
        'group' => 'Google Platform & Otomasi',
        'items' => 'Google Apps Script (GAS), Google AppSheet, Google Sheets, Google Workspace Automation'
    ],
    [
        'group' => 'ERP & Manajemen Data',
        'items' => 'SAP (Logistik/MM, Plant Maintenance/PM, HR, Aset), Data Warehousing, Database Archiving, SQL Operations'
    ],
    [
        'group' => 'Analitik & Operasional',
        'items' => 'CapEx & Cost Control, Variance Analysis, Root Cause Analysis (RCA), S-Curve Monitoring, Fleet Availability & Inventory Analytics'
    ],
    [
        'group' => 'Training & Fasilitasi',
        'items' => 'Penyusunan Kurikulum Bilingual (ID/EN), Hands-on Lab & Studi Kasus Nyata, Kelas Online & Tatap Muka (90%+ Partisipasi)'
    ]
];

$experiences = [
    [
        'role' => 'Data & BI Trainer / Instructor',
        'company' => 'Mentorpowerbi & Peopleshift Academy',
        'period' => 'Feb 2025 – Sekarang',
        'points' => [
            'Mengajar Power BI, Looker Studio, dan Microsoft Excel untuk peserta profesional dan korporat secara online maupun tatap muka (bilingual Indonesia/Inggris).',
            'Merancang materi praktik langsung dari data mentah hingga menjadi dashboard siap pakai berbasis studi kasus kerja nyata (cost control, KPI/RCA, pelaporan proyek).',
            'Mempertahankan tingkat partisipasi kelas rata-rata 90%+ dengan pendampingan penyelesaian capstone project.'
        ]
    ],
    [
        'role' => 'General Services Superintendent',
        'company' => 'PT Pratama Nusantara Sakti (Pabrik Gula & Perkebunan)',
        'period' => 'Des 2024 – Sekarang',
        'points' => [
            'Memimpin operasional General Services untuk mendukung kelancaran operasional perkebunan tebu dan pabrik gula.',
            'Menerapkan pemantauan berbasis data dan digitalisasi pelaporan operasional guna meningkatkan akuntabilitas layanan lapangan, logistik, dan efisiensi biaya.'
        ]
    ],
    [
        'role' => 'Data Control & Document Control Specialist',
        'company' => 'PT Atlantik Internasional Akses (Tower Bersama Group)',
        'period' => 'Des 2022 – Des 2024',
        'points' => [
            'Mengelola pengendalian data proyek, validasi progres lapangan, serta tata kelola dokumen teknis dan komersial proyek telekomunikasi.',
            'Membangun dashboard pemantauan progres, cost control, dan pengarsipan database terstruktur untuk mendukung akurasi pelaporan manajemen.'
        ]
    ],
    [
        'role' => 'Personnel GA & Logistics Officer',
        'company' => 'Sinarmas Forestry',
        'period' => 'Feb 2022 – Des 2022',
        'points' => [
            'Mengelola administrasi kepegawaian, fasilitas General Affairs (camp & operasional site), serta dukungan logistik area konsesi kehutanan.',
            'Mengolah data operasional dan logistik berbasis sistem SAP (Logistik, HR, Aset) untuk memantau ketersediaan armada, pemeliharaan, dan kontrol biaya operasional.'
        ]
    ],
    [
        'role' => 'Assistant Manager, Provisioning & QA',
        'company' => 'PT Garindo Techno Mandiri',
        'period' => 'Agu 2020 – Feb 2022',
        'points' => [
            'Mengelola tim provisioning dan Quality Assurance (QA) pada proyek penggelaran dan aktivasi jaringan FTTH.',
            'Melakukan analisis KPI operasional dan Root Cause Analysis (RCA) atas kendala aktivasi dan kualitas jaringan untuk menjaga pencapaian SLA.'
        ]
    ],
    [
        'role' => 'Supervisor FTTH & QA',
        'company' => 'PT Garindo Techno Mandiri',
        'period' => 'Agu 2019 – Agu 2020',
        'points' => [
            'Mengawasi pelaksanaan instalasi lapangan FTTH serta inspeksi standar kualitas (QA) pekerjaan subkontraktor dan teknisi.'
        ]
    ],
    [
        'role' => 'Admin Head & Koordinator FTTH',
        'company' => 'PT Garindo Techno Mandiri',
        'period' => 'Okt 2017 – Agu 2019',
        'points' => [
            'Mengkoordinasikan administrasi proyek FTTH, rekapitulasi material dan progres lapangan, serta pelaporan operasional harian kepada manajemen.'
        ]
    ]
];

$projects = [
    [
        'name' => 'FTTH Rollout CapEx & Variance Cost Control Cockpit',
        'tools' => 'Power BI, DAX, Power Query, Excel',
        'desc' => 'Dashboard multi-cluster dengan S-Curve, Cost per Homepass (CPHP), dan peringatan deviasi anggaran per WBS; mempercepat rekonsiliasi dari mingguan ke harian dan menekan deviasi hingga 12%.'
    ],
    [
        'name' => 'Sugar Mill Cane Delivery & Rendemen Recovery Analysis',
        'tools' => 'Looker Studio, Google Sheets, SQL',
        'desc' => 'Analitik korelasi waktu tunggu truk tebu (cut-to-crush) terhadap rendemen dan mill downtime; memetakan bottleneck jam 14.00–18.00 untuk penjadwalan armada yang lebih merata.'
    ],
    [
        'name' => 'Heavy Equipment Fleet Availability & SAP Maintenance Cost Control',
        'tools' => 'Power BI, SAP PM/MM, Excel Power Pivot',
        'desc' => 'Pemodelan data ekspor SAP Plant Maintenance untuk memonitor Physical Availability (PA), HM efektif, serta rasio biaya preventive vs corrective guna mengidentifikasi unit berbiaya anomali.'
    ],
    [
        'name' => 'Otomasi Disposisi Laporan Lapangan & Rekapitulasi Real-Time',
        'tools' => 'Google Apps Script, Google AppSheet, Google Sheets',
        'desc' => 'Aplikasi input terstruktur berbasis AppSheet dengan validasi dan notifikasi otomatis via Apps Script; menghemat 15+ jam kerja admin per minggu.'
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CV — <?= e($profile['name']) ?></title>
  <link rel="icon" href="assets/profile.png" type="image/png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@600;700&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --navy: #081B3D;
      --blue: #0B57D0;
      --gold: #FFD42F;
      --gold-dark: #B8860B;
      --ink: #1A1A1A;
      --gray: #4B5563;
      --line: #DCE4F2;
      --soft: #F4F7FC;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'IBM Plex Sans', system-ui, -apple-system, sans-serif;
      color: var(--ink);
      background: #E9EEF6;
      line-height: 1.5;
      font-size: 14px;
    }

    /* Action Bar (Hidden when printing) */
    .action-bar {
      background: var(--navy);
      color: #fff;
      padding: 12px 24px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 50;
      border-bottom: 2px solid var(--gold);
    }
    .action-bar a, .action-bar button {
      font-family: inherit;
      font-size: 0.9rem;
      font-weight: 600;
      padding: 8px 16px;
      border-radius: 6px;
      text-decoration: none;
      cursor: pointer;
      border: none;
    }
    .btn-back { background: rgba(255,255,255,0.12); color: #fff; }
    .btn-back:hover { background: rgba(255,255,255,0.22); }
    .btn-print { background: var(--gold); color: var(--navy); }
    .btn-print:hover { background: #FFE066; }

    /* A4 Sheet */
    .cv-sheet {
      max-width: 210mm;
      margin: 28px auto 48px;
      background: #fff;
      box-shadow: 0 12px 36px rgba(8, 27, 61, 0.14);
      border-radius: 6px;
      overflow: hidden;
    }

    /* CV Header */
    .cv-header {
      background: var(--navy);
      color: #fff;
      padding: 28px 34px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 24px;
      border-bottom: 4px solid var(--gold);
    }
    .cv-header-main h1 {
      font-family: 'Space Grotesk', sans-serif;
      font-size: 1.65rem;
      line-height: 1.2;
      color: #fff;
      margin-bottom: 4px;
    }
    .cv-header-role {
      color: var(--gold);
      font-size: 1.02rem;
      font-weight: 600;
      margin-bottom: 12px;
    }
    .cv-contact-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 8px 18px;
      font-size: 0.84rem;
      color: #E2E8F0;
    }
    .cv-contact-grid a {
      color: #E2E8F0;
      text-decoration: none;
    }
    .cv-contact-grid a:hover { color: var(--gold); text-decoration: underline; }
    .cv-photo {
      width: 92px;
      height: 92px;
      border-radius: 50%;
      border: 3px solid var(--gold);
      object-fit: cover;
      background: #fff;
      flex-shrink: 0;
    }

    /* CV Body */
    .cv-body {
      padding: 26px 34px 32px;
    }
    .cv-section {
      margin-bottom: 20px;
    }
    .cv-section:last-child { margin-bottom: 0; }
    .cv-section-title {
      font-family: 'Space Grotesk', sans-serif;
      font-size: 1.02rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--navy);
      border-bottom: 2px solid var(--line);
      padding-bottom: 4px;
      margin-bottom: 10px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .cv-section-title::before {
      content: '';
      display: inline-block;
      width: 8px;
      height: 8px;
      background: var(--blue);
      border-radius: 2px;
    }

    .cv-summary {
      color: var(--ink);
      font-size: 0.92rem;
      text-align: justify;
    }

    /* Skills */
    .skills-list {
      display: grid;
      gap: 6px;
      font-size: 0.9rem;
    }
    .skill-row {
      display: grid;
      grid-template-columns: 185px 1fr;
      gap: 10px;
    }
    .skill-group {
      font-weight: 600;
      color: var(--navy);
    }

    /* Experience */
    .exp-item {
      margin-bottom: 13px;
      page-break-inside: avoid;
    }
    .exp-item:last-child { margin-bottom: 0; }
    .exp-head {
      display: flex;
      justify-content: space-between;
      align-items: baseline;
      gap: 12px;
      flex-wrap: wrap;
    }
    .exp-role {
      font-weight: 700;
      color: var(--navy);
      font-size: 0.96rem;
    }
    .exp-company {
      color: var(--blue);
      font-weight: 600;
      font-size: 0.9rem;
    }
    .exp-period {
      font-size: 0.84rem;
      font-weight: 600;
      color: var(--gray);
    }
    .exp-points {
      margin-top: 4px;
      padding-left: 18px;
      font-size: 0.88rem;
      color: #2D3748;
    }
    .exp-points li { margin-bottom: 2px; }

    /* Projects */
    .proj-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
    }
    .proj-box {
      background: var(--soft);
      border: 1px solid var(--line);
      border-left: 3px solid var(--blue);
      border-radius: 6px;
      padding: 10px 12px;
      page-break-inside: avoid;
    }
    .proj-name {
      font-weight: 700;
      color: var(--navy);
      font-size: 0.89rem;
      margin-bottom: 2px;
    }
    .proj-tools {
      font-size: 0.78rem;
      color: var(--blue);
      font-weight: 600;
      margin-bottom: 4px;
    }
    .proj-desc {
      font-size: 0.83rem;
      color: var(--gray);
    }

    /* Two-column footer for Education & Languages */
    .edu-lang-grid {
      display: grid;
      grid-template-columns: 1.4fr 1fr;
      gap: 20px;
    }
    .edu-title { font-weight: 700; color: var(--navy); font-size: 0.92rem; }
    .edu-sub { color: var(--gray); font-size: 0.86rem; }

    @media (max-width: 720px) {
      .cv-sheet { margin: 0; border-radius: 0; }
      .cv-header { flex-direction: column-reverse; text-align: center; padding: 24px 20px; }
      .cv-contact-grid { justify-content: center; }
      .cv-body { padding: 20px; }
      .skill-row { grid-template-columns: 1fr; gap: 2px; }
      .proj-grid, .edu-lang-grid { grid-template-columns: 1fr; }
    }

    @media print {
      @page {
        size: A4;
        margin: 8mm 10mm;
      }
      body { background: #fff; font-size: 12px; }
      .action-bar { display: none !important; }
      .cv-sheet {
        margin: 0;
        box-shadow: none;
        border-radius: 0;
        max-width: 100%;
      }
      .cv-header {
        padding: 18px 24px;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }
      .cv-body { padding: 18px 24px; }
      .proj-box {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }
      .cv-section-title::before {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }
    }
  </style>
</head>
<body>

<div class="action-bar">
  <a href="index.php" class="btn-back">← Kembali ke Portfolio</a>
  <div style="display:flex; gap:10px; align-items:center;">
    <span style="font-size:0.85rem; color:#CBD5E1;">Tips: Pilih "Save as PDF" di dialog Print</span>
    <button type="button" class="btn-print" onclick="window.print()">🖨️ Print / Simpan PDF</button>
  </div>
</div>

<article class="cv-sheet">
  <header class="cv-header">
    <div class="cv-header-main">
      <h1><?= e($profile['name']) ?></h1>
      <div class="cv-header-role"><?= e($profile['title']) ?></div>
      <div class="cv-contact-grid">
        <span>📍 <?= e($profile['location']) ?></span>
        <span>✉️ <a href="mailto:<?= e($profile['email']) ?>"><?= e($profile['email']) ?></a></span>
        <span>📱 <a href="<?= e($profile['whatsapp']) ?>" target="_blank"><?= e($profile['phone']) ?></a></span>
        <span>🔗 <a href="<?= e($profile['linkedin']) ?>" target="_blank"><?= e($profile['linkedin_label']) ?></a></span>
        <span>🌐 <a href="<?= e($profile['portfolio']) ?>" target="_blank">Portfolio Web</a></span>
      </div>
    </div>
    <img src="assets/profile.png" alt="Foto <?= e($profile['name']) ?>" class="cv-photo">
  </header>

  <div class="cv-body">
    <section class="cv-section">
      <h2 class="cv-section-title">Ringkasan Profesional</h2>
      <p class="cv-summary"><?= e($profile['summary']) ?></p>
    </section>

    <section class="cv-section">
      <h2 class="cv-section-title">Keahlian Utama</h2>
      <div class="skills-list">
        <?php foreach ($skills as $sk): ?>
          <div class="skill-row">
            <div class="skill-group"><?= e($sk['group']) ?></div>
            <div><?= e($sk['items']) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="cv-section">
      <h2 class="cv-section-title">Pengalaman Kerja</h2>
      <?php foreach ($experiences as $exp): ?>
        <div class="exp-item">
          <div class="exp-head">
            <div>
              <span class="exp-role"><?= e($exp['role']) ?></span> ·
              <span class="exp-company"><?= e($exp['company']) ?></span>
            </div>
            <span class="exp-period"><?= e($exp['period']) ?></span>
          </div>
          <ul class="exp-points">
            <?php foreach ($exp['points'] as $pt): ?>
              <li><?= e($pt) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
    </section>

    <section class="cv-section">
      <h2 class="cv-section-title">Proyek Analitik &amp; Otomasi Pilihan</h2>
      <div class="proj-grid">
        <?php foreach ($projects as $pr): ?>
          <div class="proj-box">
            <div class="proj-name"><?= e($pr['name']) ?></div>
            <div class="proj-tools"><?= e($pr['tools']) ?></div>
            <div class="proj-desc"><?= e($pr['desc']) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="cv-section">
      <div class="edu-lang-grid">
        <div>
          <h2 class="cv-section-title">Pendidikan</h2>
          <div class="edu-title">S.IP Administrasi Keuangan Negara</div>
          <div class="edu-sub">Universitas Sriwijaya, Palembang · 2011 – 2016</div>
        </div>
        <div>
          <h2 class="cv-section-title">Bahasa</h2>
          <div class="edu-title">Bahasa Indonesia &amp; Inggris</div>
          <div class="edu-sub">Pengajaran &amp; Materi Training Bilingual (ID / EN)</div>
        </div>
      </div>
    </section>
  </div>
</article>

</body>
</html>
