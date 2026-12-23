<section class="page-heading">
    <div>
        <p class="eyebrow">LANJUTKAN PROGRES</p>
        <h2>Selamat datang kembali, <?= e($currentUser['name']) ?>.</h2>
        <p>Mulai dari satu lesson. Pastikan Anda memahami hasilnya sebelum lanjut.</p>
    </div>
    <a class="button button-secondary" href="<?= page_url('catalog') ?>">Lihat katalog</a>
</section>

<section class="continue-panel" aria-labelledby="continue-title">
    <div class="continue-copy">
        <?php if (!empty($allCompleted)): ?>
            <p class="eyebrow">KURIKULUM LENGKAP · SEMUA MODUL SELESAI</p>
            <h3 id="continue-title">Selamat! Anda telah menyelesaikan seluruh modul.</h3>
            <p>Seluruh <?= (int)$stats['total_lessons'] ?> lesson dari 5 program materi telah tuntas 100%. File silabus presentasi PowerPoint (.pptx) lengkap telah terbuka dan dapat Anda unduh langsung.</p>
            <div class="progress-row">
                <div class="progress-track" aria-label="Progres kurikulum 100 persen">
                    <span style="width:100%"></span>
                </div>
                <strong>100% Selesai</strong>
            </div>
            <div style="display: flex; gap: 12px; margin-top: 28px; flex-wrap: wrap;">
                <a class="button button-signal" href="<?= page_url('download_syllabus', ['slug' => 'power-bi-tutorial']) ?>" download>
                    📥 Unduh Silabus PPT (.pptx)
                </a>
                <a class="button button-secondary" href="<?= page_url('course', ['slug' => 'power-bi-tutorial']) ?>">
                    Lihat Silabus Lengkap
                </a>
                <a class="button button-quiet" href="<?= page_url('reset_course', ['all' => '1', 'redirect' => 'dashboard']) ?>" onclick="return confirm('Mulai ulang progres semua modul?')">
                    ↺ Mulai Ulang Progres
                </a>
            </div>
        <?php else: ?>
            <p class="eyebrow">LANJUTKAN BELAJAR · PROGRAM AKTIF</p>
            <h3 id="continue-title"><?= e($activeCourse['title'] ?? 'Program Pembelajaran') ?></h3>
            <p><?= e($activeCourse['summary'] ?? 'Pelajari modul terstruktur untuk menguasai kemampuan data dari dasar hingga mahir.') ?></p>
            <div class="progress-row">
                <div class="progress-track" aria-label="Progres kursus aktif">
                    <span style="width:<?= (int)($activeCourse['progress'] ?? 0) ?>%"></span>
                </div>
                <strong><?= (int)($activeCourse['progress'] ?? 0) ?>% Selesai</strong>
            </div>
            <div style="display: flex; gap: 12px; margin-top: 28px; flex-wrap: wrap;">
                <a class="button button-signal" href="<?= page_url('course', ['slug' => $activeCourse['slug'] ?? 'power-bi-tutorial']) ?>">
                    ▶ <?= (int)($activeCourse['progress'] ?? 0) > 0 ? 'Lanjutkan Belajar' : 'Mulai Belajar' ?>
                </a>
                <a class="button button-secondary" href="<?= page_url('download_syllabus', ['slug' => $activeCourse['slug'] ?? 'power-bi-tutorial']) ?>" download>
                    📥 Unduh Silabus (.pptx)
                </a>
                <a class="button button-quiet" href="<?= page_url('complete_all', ['all' => '1', 'redirect' => 'dashboard']) ?>" title="Verifikasi dan selesaikan semua modul di semua program">
                    ✓ Selesaikan Semua Modul (Simulasi 100%)
                </a>
            </div>
        <?php endif; ?>
    </div>
    <div class="lens-visual" aria-hidden="true">
        <img src="assets/img/symbol.svg" alt="">
    </div>
</section>

<section class="metric-strip" aria-label="Ringkasan progres">
    <div><strong><?= (int)$stats['completed_courses'] ?> / <?= (int)$stats['total_courses'] ?></strong><span>Program selesai</span></div>
    <div><strong><?= (int)$stats['completed_lessons'] ?> / <?= (int)$stats['total_lessons'] ?></strong><span>Lesson selesai</span></div>
    <div><strong><?= (int)$globalPercentage ?>%</strong><span>Rata-rata progres</span></div>
    <div><strong><?= (int)$stats['total_courses'] ?> Materi</strong><span>Kurikulum siap</span></div>
</section>

<link rel="stylesheet" href="assets/css/lab.css">

<div class="content-grid">
    <section class="panel">
        <div class="panel-heading">
            <div>
                <p class="eyebrow">PROGRAM ANDA</p>
                <h3>Progres pembelajaran</h3>
            </div>
            <a class="inline-link" href="<?= page_url('catalog') ?>">Semua program</a>
        </div>

        <!-- Live Filter Bar & Search Input -->
        <div class="dashboard-filter-bar">
            <div class="filter-pills">
                <button type="button" class="filter-pill active" data-status-filter="all">Semua (<?= count($courses) ?>)</button>
                <button type="button" class="filter-pill" data-status-filter="berjalan">Sedang Berjalan</button>
                <button type="button" class="filter-pill" data-status-filter="selesai">Selesai</button>
                <button type="button" class="filter-pill" data-status-filter="belum">Belum Mulai</button>
            </div>
            <div class="search-input-wrap">
                <span class="search-icon">🔍</span>
                <input type="text" id="courseSearchInput" placeholder="Cari program / modul..." aria-label="Cari program pembelajaran">
            </div>
        </div>

        <div class="course-list">
            <?php foreach ($courses as $course): ?>
                <div class="course-row">
                    <div>
                        <small><?= e($course['eyebrow']) ?></small>
                        <h4><a href="<?= page_url('course', ['slug' => $course['slug']]) ?>"><?= e($course['title']) ?></a></h4>
                        <span><?= e($course['route']) ?></span>
                        <div style="margin-top: 8px;">
                            <a class="inline-link" style="font-size: 12px; color: var(--cyan-500);" href="<?= page_url('download_syllabus', ['slug' => $course['slug']]) ?>" download>
                                📥 Unduh Silabus PPT
                            </a>
                        </div>
                    </div>
                    <div class="course-row-progress">
                        <strong><?= (int)$course['progress'] ?>%</strong>
                        <div class="progress-track"><span style="width:<?= (int)$course['progress'] ?>%"></span></div>
                        <?php if ((int)$course['progress'] >= 100): ?>
                            <small style="color: #16a34a; font-weight: 700;">✓ Selesai</small>
                        <?php elseif ((int)$course['progress'] > 0): ?>
                            <small style="color: #0284c7; font-weight: 600;">⚡ Sedang berjalan</small>
                        <?php else: ?>
                            <small style="color: var(--text-muted, #64748b); font-weight: 500;">○ Belum mulai</small>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <aside class="panel weekly-panel">
        <p class="eyebrow">RENCANA MINGGU INI</p>
        <h3>Tiga sesi yang realistis.</h3>
        <ul class="session-list">
            <li><span>Selasa</span><strong>Struktur tabel</strong><small>20.00 · 45 menit</small></li>
            <li><span>Kamis</span><strong>Power Query</strong><small>20.00 · 45 menit</small></li>
            <li><span>Sabtu</span><strong>Checkpoint</strong><small>20.00 · 45 menit</small></li>
        </ul>

        <div style="margin-top: 24px; padding: 14px; background: var(--bg-surface-muted, #f8fafc); border: 1px solid var(--border-subtle, #e2e8f0); border-radius: 8px;">
            <p class="eyebrow" style="margin-bottom: 4px;">STUDIO PRAKTIK</p>
            <h4 style="margin: 0 0 6px 0; font-size: 13px;">Pelajari Arsitektur Web</h4>
            <p style="font-size: 12px; color: var(--text-muted); margin-bottom: 12px;">Ingin tahu bagaimana form live dan dashboard dinamis dibangun dari HTML, CSS, JS, dan PHP?</p>
            <a href="<?= page_url('lab') ?>" class="button button-primary" style="width: 100%; justify-content: center; font-size: 12px; padding: 7px 12px;">
                🚀 Buka Lab Interaktif
            </a>
        </div>
    </aside>
</div>

<script src="assets/js/interactive_lab.js"></script>
