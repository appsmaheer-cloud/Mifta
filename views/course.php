<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="<?= page_url('catalog') ?>">Katalog</a><span>/</span><span><?= e($course['title']) ?></span>
</nav>

<section class="course-hero">
    <div>
        <p class="eyebrow"><?= e($course['eyebrow']) ?></p>
        <h2><?= e($course['title']) ?></h2>
        <p><?= e($course['summary']) ?></p>
        <strong class="route"><?= e($course['route']) ?></strong>
        <div class="course-actions">
            <?php 
                $firstStepId = null;
                foreach ($modules as $m) {
                    if (!empty($m['lesson_steps'])) {
                        foreach ($m['lesson_steps'] as $s) {
                            if (empty($s['is_complete'])) {
                                $firstStepId = $s['id'];
                                break 2;
                            }
                        }
                    }
                }
                if (!$firstStepId && !empty($modules[0]['lesson_steps'][0]['id'])) {
                    $firstStepId = $modules[0]['lesson_steps'][0]['id'];
                }
            ?>
            <?php $isFullyComplete = ((int)$course['progress'] >= 100); ?>
            <a class="button <?= $isFullyComplete ? 'button-secondary' : 'button-primary' ?>" href="<?= page_url('lesson', ['slug' => $course['slug'], 'step_id' => $firstStepId]) ?>">
                <?= $isFullyComplete ? 'Kaji Ulang Materi' : (($course['progress'] > 0) ? 'Lanjutkan Belajar' : 'Mulai Belajar Program') ?>
            </a>
            <a class="button button-signal button-download-hero" href="<?= page_url('download_syllabus', ['slug' => $course['slug']]) ?>" download>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                <span>Unduh Silabus PPT</span>
            </a>
            <?php if ($course['slug'] === 'sql-analyst'): ?>
                <a class="button button-secondary" href="<?= page_url('quest') ?>">Buka SQL Quest Arena</a>
            <?php endif; ?>
        </div>
    </div>
    <dl class="course-summary">
        <div><dt>Progres</dt><dd><?= (int)$course['progress'] ?>%</dd></div>
        <div><dt>Total Modul</dt><dd><?= count($modules) ?></dd></div>
        <div><dt>Total Lesson</dt><dd><?= (int)$course['lessons'] ?></dd></div>
        <div><dt>Estimasi Durasi</dt><dd><?= e($course['duration']) ?></dd></div>
    </dl>
</section>

<?php if ((int)$course['progress'] >= 100): ?>
    <section class="completion-banner" aria-label="Status Selesai">
        <div class="completion-icon" aria-hidden="true">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
        </div>
        <div class="completion-body">
            <div class="completion-status-tags">
                <span class="badge-status-completed">✓ SELURUH MODUL SELESAI (100%)</span>
                <span class="badge-verified">Silabus Siap Diunduh</span>
            </div>
            <h3>Selamat! Anda telah menuntaskan seluruh materi <?= e($course['title']) ?></h3>
            <p>Seluruh <strong><?= count($modules) ?> modul</strong> dan <strong><?= (int)$course['lessons'] ?> materi pelajaran</strong> telah diselesaikan. File master <strong>Silabus Presentasi PowerPoint (.pptx)</strong> siap Anda unduh untuk arsip rujukan kerja, materi pelatihan internal, atau presentasi tim.</p>
        </div>
        <div class="completion-action">
            <a class="button button-download-card" href="<?= page_url('download_syllabus', ['slug' => $course['slug']]) ?>" download>
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                <div>
                    <strong>Unduh Silabus PPT (.pptx)</strong>
                    <small>10.2 MB · Microsoft PowerPoint</small>
                </div>
            </a>
        </div>
    </section>
<?php endif; ?>

<section class="syllabus-section">
    <div class="section-heading">
        <div>
            <p class="eyebrow">KURIKULUM LENGKAP</p>
            <h3>Silabus & Daftar Modul Pembelajaran</h3>
            <p>Setiap modul dirancang sistematis dengan konsep teori kerja, contoh aplikatif, dan latihan checkpoint mandiri.</p>
        </div>
        <div class="syllabus-header-actions">
            <a class="button button-secondary button-download-sm" href="<?= page_url('download_syllabus', ['slug' => $course['slug']]) ?>" download title="Download Silabus PowerPoint">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                <span>Unduh Silabus PPT</span>
            </a>
            <?php if ((int)$course['progress'] >= 100): ?>
                <a class="button button-signal button-sm" href="<?= page_url('complete_all', ['slug' => $course['slug'], 'all' => '1']) ?>" title="Pastikan seluruh modul dan kursus selesai 100%">
                    ✓ Selesaikan Semua Modul (100%)
                </a>
                <a class="button button-quiet button-sm" href="<?= page_url('reset_course', ['slug' => $course['slug']]) ?>" onclick="return confirm('Reset progres kursus ini ke 0%?')" title="Reset progres untuk belajar ulang">
                    ↺ Reset Progres
                </a>
            <?php else: ?>
                <a class="button button-signal button-sm" href="<?= page_url('complete_all', ['slug' => $course['slug'], 'all' => '1']) ?>" title="Tandai semua modul selesai">
                    ✓ Selesaikan Semua Modul (100%)
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="module-list">
        <?php foreach ($modules as $index => $module): ?>
            <?php 
                $modSteps = $module['lesson_steps'] ?? [];
                $modDoneCount = 0;
                foreach ($modSteps as $st) {
                    if (!empty($st['is_complete'])) $modDoneCount++;
                }
                $isModFullyDone = (count($modSteps) > 0 && $modDoneCount === count($modSteps));
                $modTier = $module['tier'] ?? 'free';
                $canAccessMod = ($modTier === 'free' || (!empty($currentUser['tier']) && in_array($currentUser['tier'], ['pro', 'enterprise'])) || (!empty($currentUser['raw_role']) && $currentUser['raw_role'] === 'admin'));
            ?>
            <details class="module-row" <?= ((int)$course['progress'] >= 100 || $index === 0) ? 'open' : '' ?>>
                <summary>
                    <span class="module-number"><?= e($module['number']) ?></span>
                    <span class="module-title">
                        <strong>
                            <?= e($module['title']) ?>
                            <?php if ($modTier === 'pro'): ?>
                                <span class="badge-tier-pro" style="font-size: 10px; padding: 1px 6px; margin-left: 6px; vertical-align: middle;">PRO</span>
                            <?php else: ?>
                                <span class="badge-tier-free" style="font-size: 10px; padding: 1px 6px; margin-left: 6px; vertical-align: middle;">GRATIS</span>
                            <?php endif; ?>
                        </strong>
                        <small><?= count($modSteps) ?> lesson · <?= e($module['duration']) ?></small>
                    </span>
                    <span class="module-state <?= $isModFullyDone ? 'state-done' : '' ?>">
                        <?php if (!$canAccessMod): ?>
                            <span style="font-size: 12px; color: var(--primary); font-weight: 700;">🔒 PRO</span>
                        <?php else: ?>
                            <?= $isModFullyDone ? '✓ Selesai (' . count($modSteps) . ')' : count($modSteps) . ' Lesson' ?>
                        <?php endif; ?>
                    </span>
                </summary>
                <div class="module-detail">
                    <?php if (!empty($module['lesson_steps'])): ?>
                        <div class="syllabus-steps-grid">
                            <?php foreach ($module['lesson_steps'] as $sIndex => $step): ?>
                                <?php 
                                    $stepTier = $step['tier'] ?? $modTier;
                                    $canAccessStep = ($stepTier === 'free' || (!empty($currentUser['tier']) && in_array($currentUser['tier'], ['pro', 'enterprise'])) || (!empty($currentUser['raw_role']) && $currentUser['raw_role'] === 'admin'));
                                ?>
                                <a class="syllabus-step-card <?= !empty($step['is_complete']) ? 'is-complete' : '' ?>"
                                   href="<?= page_url('lesson', ['slug' => $course['slug'], 'step_id' => $step['id']]) ?>">
                                    <div class="step-card-num">
                                        <?= str_pad((string)($sIndex + 1), 2, '0', STR_PAD_LEFT) ?>
                                    </div>
                                    <div class="step-card-info">
                                        <strong><?= e($step['title']) ?></strong>
                                        <div class="step-card-meta">
                                            <span>⏱ <?= e($step['duration']) ?></span>
                                            <?php if (!$canAccessStep): ?>
                                                <span class="badge-tier-pro" style="font-size: 10px; padding: 1px 5px;">🔒 PRO</span>
                                            <?php elseif (!empty($step['is_complete'])): ?>
                                                <span class="badge-complete">✓ Selesai</span>
                                            <?php else: ?>
                                                <span class="badge-pending">Mulai</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">Materi lesson sedang dipersiapkan.</p>
                    <?php endif; ?>
                </div>
            </details>
        <?php endforeach; ?>
    </div>
</section>
