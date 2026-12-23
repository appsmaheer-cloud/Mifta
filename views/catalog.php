<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$flashSuccess = $_SESSION['flash_success'] ?? null;
unset($_SESSION['flash_success']);
?>

<section class="page-heading">
    <div style="display: flex; justify-content: space-between; align-items: flex-end; gap: 20px; flex-wrap: wrap;">
        <div>
            <p class="eyebrow">KATALOG PROGRAM TERSTRUKTUR</p>
            <h2>Pilih berdasarkan kebutuhan kerja & level belajar.</h2>
            <p>Tersedia tingkatan <strong>Modul Gratis</strong> untuk fondasi dan <strong>Modul PRO</strong> untuk keahlian lanjutan.</p>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <?php if (($currentUser['tier'] ?? 'free') !== 'pro'): ?>
                <a class="button button-signal button-sm" href="<?= page_url('upgrade_tier', ['tier' => 'pro', 'redirect' => 'catalog']) ?>" title="Buka seluruh modul berbayar">
                    ⚡ Buka Seluruh Modul PRO
                </a>
            <?php endif; ?>
            <a class="button button-quiet button-sm" href="<?= page_url('complete_all', ['all' => '1', 'redirect' => 'catalog']) ?>" title="Tandai seluruh modul dan kursus selesai 100%">
                ✓ Tandai Semua Selesai (100%)
            </a>
        </div>
    </div>
</section>

<?php if ($flashSuccess): ?>
    <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid var(--signal, #059669); color: var(--signal, #059669); padding: 12px 18px; border-radius: 6px; font-size: 13.5px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between;">
        <span>✓ <?= htmlspecialchars($flashSuccess, ENT_QUOTES, 'UTF-8') ?></span>
        <button type="button" onclick="this.parentElement.remove()" style="background: none; border: none; cursor: pointer; color: inherit;">✕</button>
    </div>
<?php endif; ?>

<!-- Tier Level Overview Banner -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div style="background: var(--bg-surface, #fff); border: 1.5px solid rgba(5, 150, 105, 0.3); border-radius: 8px; padding: 16px 20px; display: flex; align-items: center; gap: 14px;">
        <div style="width: 42px; height: 42px; border-radius: 8px; background: var(--signal-light, #d1fae5); color: var(--signal, #059669); display: flex; align-items: center; justify-content: center; font-size: 20px;">
            🎁
        </div>
        <div>
            <div style="display: flex; align-items: center; gap: 8px;">
                <strong style="font-size: 14px; color: var(--text-primary);">Tingkat GRATIS (Free)</strong>
                <span class="badge-tier-free">Aktif untuk Semua</span>
            </div>
            <p style="font-size: 12px; color: var(--text-muted); margin: 3px 0 0;">Cukup daftar akun untuk membuka seluruh Modul Excel, Modul 1-2 Power BI & SQL dasar.</p>
        </div>
    </div>

    <div style="background: var(--bg-surface, #fff); border: 1.5px solid rgba(2, 132, 199, 0.3); border-radius: 8px; padding: 16px 20px; display: flex; align-items: center; gap: 14px;">
        <div style="width: 42px; height: 42px; border-radius: 8px; background: var(--primary-light, #e0f2fe); color: var(--primary, #0284c7); display: flex; align-items: center; justify-content: center; font-size: 20px;">
            💎
        </div>
        <div>
            <div style="display: flex; align-items: center; gap: 8px;">
                <strong style="font-size: 14px; color: var(--text-primary);">Tingkat BERBAYAR (PRO)</strong>
                <span class="badge-tier-pro">Spesialisasi</span>
            </div>
            <p style="font-size: 12px; color: var(--text-muted); margin: 3px 0 0;">Membuka DAX Lanjut, Star Schema, AI Visuals, Cloud Service & Unduh Silabus PPTX.</p>
        </div>
    </div>
</div>

<div class="filter-bar" aria-label="Filter katalog" id="catalog-filter-bar">
    <button class="filter-chip is-active" type="button" data-filter="all">Semua Program</button>
    <button class="filter-chip" type="button" data-filter="free">Bebas Akses (Free)</button>
    <button class="filter-chip" type="button" data-filter="freemium">Kombinasi Free & PRO</button>
    <button class="filter-chip" type="button" data-filter="power-bi">Power BI</button>
    <button class="filter-chip" type="button" data-filter="excel">Excel</button>
    <button class="filter-chip" type="button" data-filter="sql">SQL</button>
    <button class="filter-chip" type="button" data-filter="java">Java OOP</button>
    <button class="filter-chip" type="button" data-filter="web">HTML & Bootstrap</button>
</div>

<section class="catalog-list">
    <?php foreach ($courses as $course): ?>
        <?php 
            $cTier = $course['tier'] ?? 'free'; 
            $isCompleted = ((int)$course['progress'] >= 100);
        ?>
        <article class="catalog-row" data-course-tier="<?= e($cTier) ?>" data-course-slug="<?= e($course['slug']) ?>">
            <div class="catalog-main">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                    <p class="eyebrow" style="margin: 0;"><?= e($course['eyebrow']) ?></p>
                    <?php if ($cTier === 'free'): ?>
                        <span class="badge-tier-free">100% GRATIS</span>
                    <?php elseif ($cTier === 'freemium'): ?>
                        <span class="badge-tier-freemium">GRATIS & PRO</span>
                    <?php else: ?>
                        <span class="badge-tier-pro">PRO LEVEL</span>
                    <?php endif; ?>
                </div>
                <h3><?= e($course['title']) ?></h3>
                <p><?= e($course['summary']) ?></p>
                <strong class="route"><?= e($course['route']) ?></strong>
            </div>
            <dl class="course-facts">
                <div><dt>Lesson</dt><dd><?= (int)$course['lessons'] ?></dd></div>
                <div><dt>Durasi</dt><dd><?= e($course['duration']) ?></dd></div>
                <div><dt>Progres</dt><dd><?= (int)$course['progress'] ?>%</dd></div>
                <div>
                    <dt>Status</dt>
                    <dd>
                        <?php if ($isCompleted): ?>
                            <span class="badge-status-completed">✓ 100% Selesai</span>
                        <?php elseif ((int)$course['progress'] > 0): ?>
                            <span style="color: var(--primary); font-weight: 700;">Sedang Belajar</span>
                        <?php else: ?>
                            <span style="color: var(--text-muted);">Tersedia</span>
                        <?php endif; ?>
                    </dd>
                </div>
            </dl>
            <div style="display: flex; flex-direction: column; gap: 8px; min-width: 170px;">
                <a class="button button-primary" href="<?= page_url('course', ['slug' => $course['slug']]) ?>">
                    Buka Silabus Kursus
                </a>
                <a class="button button-quiet" style="font-size: 12px; padding: 0 14px; min-height: 38px;" href="<?= page_url('download_syllabus', ['slug' => $course['slug']]) ?>" download>
                    📥 Unduh Silabus PPT
                </a>
            </div>
        </article>
    <?php endforeach; ?>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const filterButtons = document.querySelectorAll('#catalog-filter-bar .filter-chip');
    const rows = document.querySelectorAll('.catalog-list .catalog-row');

    filterButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            filterButtons.forEach(b => b.classList.remove('is-active'));
            btn.classList.add('is-active');

            const filter = btn.getAttribute('data-filter');
            rows.forEach(row => {
                const tier = row.getAttribute('data-course-tier');
                const slug = row.getAttribute('data-course-slug');

                if (filter === 'all') {
                    row.style.display = '';
                } else if (filter === 'free' && tier === 'free') {
                    row.style.display = '';
                } else if (filter === 'freemium' && tier === 'freemium') {
                    row.style.display = '';
                } else if (filter === 'power-bi' && slug.includes('power-bi')) {
                    row.style.display = '';
                } else if (filter === 'excel' && slug.includes('excel')) {
                    row.style.display = '';
                } else if (filter === 'sql' && slug.includes('sql')) {
                    row.style.display = '';
                } else if (filter === 'java' && slug.includes('java')) {
                    row.style.display = '';
                } else if (filter === 'web' && (slug.includes('html') || slug.includes('bootstrap'))) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    });
});
</script>
