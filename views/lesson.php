<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="<?= page_url('catalog') ?>">Katalog</a>
    <span>/</span>
    <a href="<?= page_url('course', ['slug' => $course['slug']]) ?>"><?= e($course['title']) ?></a>
    <span>/</span>
    <span><?= e($activeStep['title'] ?? 'Materi') ?></span>
</nav>

<div class="lesson-layout">
    <article class="lesson-content">
        <?php if ((int)$course['progress'] >= 100): ?>
            <div class="lesson-completion-alert" role="status">
                <div class="alert-icon">🎉</div>
                <div class="alert-content">
                    <strong>Semua modul telah selesai dipelajari (100%)!</strong>
                    <p>Anda telah menuntaskan seluruh materi silabus. File master PPT silabus presentasi dapat diunduh kapan saja.</p>
                </div>
                <a class="button button-signal button-sm" href="<?= page_url('download_syllabus', ['slug' => $course['slug']]) ?>" download>
                    📥 Unduh Silabus PPT
                </a>
            </div>
        <?php endif; ?>

        <?php if ($activeStep): ?>
            <header class="lesson-heading">
                <p class="eyebrow">
                    MODUL <?= e($activeStep['module_number']) ?> · <?= e($activeStep['module_title']) ?>
                    <?php if (($activeStep['tier'] ?? 'free') === 'pro'): ?>
                        <span class="badge-tier-pro" style="font-size: 10px; padding: 1px 6px; margin-left: 8px; vertical-align: middle;">PRO</span>
                    <?php else: ?>
                        <span class="badge-tier-free" style="font-size: 10px; padding: 1px 6px; margin-left: 8px; vertical-align: middle;">GRATIS</span>
                    <?php endif; ?>
                </p>
                <h2><?= e($activeStep['title']) ?></h2>
                <p><strong>Tujuan pembelajaran:</strong> <?= e($activeStep['objective']) ?></p>
            </header>

            <?php if (!empty($isLocked)): ?>
                <div class="tier-lock-banner">
                    <div class="tier-lock-icon">🔒</div>
                    <p class="eyebrow" style="color: var(--primary); font-weight: 800; letter-spacing: 0.05em;">KONTEN LEVEL BERBAYAR (PRO)</p>
                    <h3 style="font-size: 22px; margin: 8px 0 12px; color: var(--text-primary);">Akses Modul Khusus Member PRO</h3>
                    <p style="max-width: 620px; margin: 0 auto 20px; color: var(--text-secondary); line-height: 1.6; font-size: 14px;">
                        Materi <strong><?= e($activeStep['title']) ?></strong> pada Modul <?= e($activeStep['module_number']) ?> merupakan kurikulum tingkat lanjut dengan studi kasus mendalam, formula kalkulasi DAX/SQL praktis, dan checkpoint evaluasi industri.
                    </p>

                    <div class="tier-lock-benefits">
                        <div class="tier-lock-benefit-item">
                            <span style="color: var(--signal); font-weight: bold;">✓</span>
                            <span>Akses 100% seluruh 17 Modul & 55 Lesson di semua kurikulum</span>
                        </div>
                        <div class="tier-lock-benefit-item">
                            <span style="color: var(--signal); font-weight: bold;">✓</span>
                            <span>Unduh Master File Silabus Presentasi PPT (.pptx) & Template</span>
                        </div>
                        <div class="tier-lock-benefit-item">
                            <span style="color: var(--signal); font-weight: bold;">✓</span>
                            <span>Latihan Checkpoint interaktif & SQL Quest Challenge</span>
                        </div>
                        <div class="tier-lock-benefit-item">
                            <span style="color: var(--signal); font-weight: bold;">✓</span>
                            <span>Mode rujukan kerja siap implementasi enterprise</span>
                        </div>
                    </div>

                    <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; margin-top: 16px;">
                        <a class="button button-primary" href="<?= page_url('upgrade_tier', ['tier' => 'pro', 'slug' => $course['slug'], 'step_id' => $activeStep['id'], 'redirect' => 'lesson']) ?>" style="font-size: 14px; padding: 12px 24px;">
                            ⚡ Aktifkan / Beralih ke Mode PRO Sekarang
                        </a>
                        <?php if (empty($currentUser['id'])): ?>
                            <a class="button button-secondary" href="<?= page_url('login') ?>">
                                🔑 Masuk ke Akun Anda
                            </a>
                            <a class="button button-quiet" href="<?= page_url('register') ?>">
                                Daftar Akun Baru
                            </a>
                        <?php else: ?>
                            <a class="button button-quiet" href="<?= page_url('course', ['slug' => $course['slug']]) ?>">
                                ← Kembali ke Silabus Kursus
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <section class="lesson-section" style="opacity: 0.5; filter: blur(0.5px); user-select: none; pointer-events: none;">
                    <h3>Pratinjau Materi Teori</h3>
                    <p><?= nl2br(e(mb_substr($activeStep['concept'], 0, 200))) ?>...</p>
                </section>
            <?php else: ?>
                <div class="lesson-media">
                    <div class="media-placeholder">
                        <img src="assets/img/symbol.svg" alt="" aria-hidden="true">
                        <div>
                            <strong>Modul Interaktif: <?= e($activeStep['title']) ?></strong>
                            <span>Estimasi waktu belajar: <?= e($activeStep['duration']) ?></span>
                        </div>
                        <?php if ($course['slug'] === 'sql-analyst'): ?>
                            <a class="button button-secondary" href="<?= page_url('quest') ?>" style="margin-left: auto;">Buka SQL Quest</a>
                        <?php else: ?>
                            <span class="lesson-badge-tag">Materi Terbimbing</span>
                        <?php endif; ?>
                    </div>
                </div>

                <section class="lesson-section">
                    <h3>Konsep & Penjelasan Materi</h3>
                    <p><?= nl2br(e($activeStep['concept'])) ?></p>

                    <?php if (!empty($activeStep['principle'])): ?>
                        <div class="principle-box">
                            <strong>Aturan Kerja & Best Practice</strong>
                            <p><?= e($activeStep['principle']) ?></p>
                        </div>
                    <?php endif; ?>
                </section>

                <?php if (!empty($activeStep['example_content'])): ?>
                    <section class="lesson-section">
                        <h3>Contoh Struktur & Formula Kerja</h3>
                        <div class="code-example-wrap">
                            <pre><code><?= e($activeStep['example_content']) ?></code></pre>
                        </div>
                    </section>
                <?php endif; ?>

                <?php 
                    $checkpoints = !empty($activeStep['exercise_checkpoints']) 
                        ? explode(';;', $activeStep['exercise_checkpoints']) 
                        : ['Pahami konsep utama materi di atas', 'Coba praktikkan langsung pada lembar kerja Anda', 'Verifikasi hasil dan pastikan tidak ada pesan error'];
                ?>
                <section class="lesson-section exercise">
                    <p class="eyebrow">LATIHAN & CHECKPOINT MANDIRI</p>
                    <h3>Periksa Pemahaman Praktik Anda</h3>
                    <?php foreach ($checkpoints as $cIndex => $cp): ?>
                        <label class="check-row">
                            <input type="checkbox" data-checkpoint <?= !empty($activeStep['is_complete']) ? 'checked' : '' ?>>
                            <span><?= e(trim($cp)) ?></span>
                        </label>
                    <?php endforeach; ?>
                </section>

                <footer class="lesson-navigation">
                    <?php if ($prevStep): ?>
                        <a class="button button-quiet" href="<?= page_url('lesson', ['slug' => $course['slug'], 'step_id' => $prevStep['id']]) ?>">
                            ← Sebelumnya
                        </a>
                    <?php else: ?>
                        <a class="button button-quiet" href="<?= page_url('course', ['slug' => $course['slug']]) ?>">
                            ← Kembali ke Silabus
                        </a>
                    <?php endif; ?>

                    <div class="lesson-nav-right">
                        <a class="button button-secondary button-download-sm" href="<?= page_url('download_syllabus', ['slug' => $course['slug']]) ?>" download title="Unduh Silabus PPT (.pptx)">
                            📥 Silabus PPT
                        </a>
                        <?php if ($nextStep): ?>
                            <a class="button button-signal" href="<?= page_url('toggle_step', ['slug' => $course['slug'], 'step_id' => $activeStep['id'], 'next_step_id' => $nextStep['id']]) ?>" data-complete-lesson>
                                <?= !empty($activeStep['is_complete']) ? 'Lanjut ke Materi Berikutnya →' : 'Tandai Selesai & Lanjut →' ?>
                            </a>
                        <?php else: ?>
                            <a class="button button-signal" href="<?= page_url('course', ['slug' => $course['slug']]) ?>">
                                ✓ Semua Modul Selesai · Lihat Silabus
                            </a>
                        <?php endif; ?>
                    </div>
                </footer>
            <?php endif; ?>
        <?php else: ?>
            <p>Materi tidak ditemukan.</p>
        <?php endif; ?>
    </article>

    <aside class="lesson-outline">
        <div class="outline-heading">
            <p class="eyebrow"><?= e($course['eyebrow']) ?></p>
            <h3>Daftar Modul & Lesson</h3>
            <small><?= count($allSteps) ?> materi pembelajaran · Progres: <?= (int)$course['progress'] ?>%</small>
            <div class="outline-download-box">
                <a class="button button-secondary button-block button-sm" href="<?= page_url('download_syllabus', ['slug' => $course['slug']]) ?>" download>
                    📥 Unduh Silabus PPT (.pptx)
                </a>
            </div>
        </div>
        
        <div class="outline-modules-scroll">
            <?php foreach ($modules as $mod): ?>
                <?php 
                    $modTier = $mod['tier'] ?? 'free';
                ?>
                <div class="outline-mod-group">
                    <div class="outline-mod-title" style="display: flex; align-items: center; justify-content: space-between;">
                        <span><strong>Modul <?= e($mod['number']) ?>: <?= e($mod['title']) ?></strong></span>
                        <?php if ($modTier === 'pro'): ?>
                            <span class="badge-tier-pro" style="font-size: 9px; padding: 1px 5px;">PRO</span>
                        <?php else: ?>
                            <span class="badge-tier-free" style="font-size: 9px; padding: 1px 5px;">GRATIS</span>
                        <?php endif; ?>
                    </div>
                    <ol class="outline-steps-list">
                        <?php foreach ($mod['lesson_steps'] ?? [] as $st): ?>
                            <?php 
                                $isCurrent = ($activeStep && (int)$activeStep['id'] === (int)$st['id']);
                                $isDone = !empty($st['is_complete']);
                                $stTier = $st['tier'] ?? $modTier;
                                $canAccessSt = ($stTier === 'free' || (!empty($currentUser['tier']) && in_array($currentUser['tier'], ['pro', 'enterprise'])) || (!empty($currentUser['raw_role']) && $currentUser['raw_role'] === 'admin'));
                            ?>
                            <li class="<?= $isCurrent ? 'is-current' : '' ?> <?= $isDone ? 'is-complete' : '' ?>">
                                <a href="<?= page_url('lesson', ['slug' => $course['slug'], 'step_id' => $st['id']]) ?>">
                                    <span class="step-num-bullet">
                                        <?php if (!$canAccessSt): ?>
                                            🔒
                                        <?php elseif ($isDone): ?>
                                            ✓
                                        <?php else: ?>
                                            •
                                        <?php endif; ?>
                                    </span>
                                    <div class="step-meta-col">
                                        <strong><?= e($st['title']) ?></strong>
                                        <small><?= e($st['duration']) ?><?= $stTier === 'pro' ? ' · PRO' : '' ?></small>
                                    </div>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </div>
            <?php endforeach; ?>
        </div>
    </aside>
</div>
