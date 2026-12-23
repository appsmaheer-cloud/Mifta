<?php
$navItems = [
    ['page' => 'landing', 'label' => 'Beranda Utama', 'mark' => '00', 'permission' => 'learning.view'],
    ['page' => 'dashboard', 'label' => 'Ruang Belajar', 'mark' => '01', 'permission' => 'learning.view'],
    ['page' => 'catalog', 'label' => 'Katalog Program', 'mark' => '02', 'permission' => 'catalog.view'],
    ['page' => 'course', 'label' => 'Silabus Kursus', 'mark' => '03', 'permission' => 'progress.view'],
    ['page' => 'quest', 'label' => 'SQL Quest Arena', 'mark' => '04', 'permission' => 'learning.view'],
    ['page' => 'visual_studio', 'label' => 'Visual Studio', 'mark' => '05', 'permission' => 'learning.view'],
    ['page' => 'lab', 'label' => 'Lab Interaktif', 'mark' => '06', 'permission' => 'learning.view'],
];
?>
<aside class="sidebar" id="app-sidebar" aria-label="Navigasi utama">
    <a class="brand" href="<?= page_url('landing') ?>" aria-label="LensaLaporan">
        <img src="assets/img/logo-full.svg" alt="LensaLaporan" class="logo-light">
        <img src="assets/img/logo-white.svg" alt="LensaLaporan" class="logo-dark">
    </a>

    <div class="sidebar-section">
        <p class="sidebar-label">Navigasi LMS</p>
        <nav>
            <?php foreach ($navItems as $item): ?>
                <?php if (!in_array($item['permission'], $currentUser['permissions'] ?? ['learning.view', 'catalog.view', 'progress.view'], true)) continue; ?>
                <a class="nav-item <?= $page === $item['page'] ? 'is-active' : '' ?>"
                   href="<?= page_url($item['page']) ?>"
                   <?= $page === $item['page'] ? 'aria-current="page"' : '' ?>>
                    <span class="nav-index"><?= e($item['mark']) ?></span>
                    <span><?= e($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
            <?php if (!empty($currentUser['is_logged_in'])): ?>
                <a class="nav-item <?= $page === 'cv' ? 'is-active' : '' ?>"
                   href="<?= page_url('cv') ?>"
                   <?= $page === 'cv' ? 'aria-current="page"' : '' ?>>
                    <span class="nav-index">07</span>
                    <span>Profil Owner / CV</span>
                </a>
            <?php endif; ?>
        </nav>
    </div>

    <!-- Tier & Membership Status Card -->
    <div style="margin: 0 16px 16px; padding: 14px; background: var(--bg-surface-muted, #f8fafc); border: 1px solid var(--border-subtle, #e2e8f0); border-radius: 8px;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
            <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--text-muted);">Status Belajar</span>
            <?php if (($currentUser['tier'] ?? 'free') === 'pro' || ($currentUser['raw_role'] ?? '') === 'admin'): ?>
                <span class="badge-tier-pro">PRO</span>
            <?php else: ?>
                <span class="badge-tier-free">FREE</span>
            <?php endif; ?>
        </div>
        <p style="font-size: 12.5px; font-weight: 700; margin: 0; color: var(--text-primary);"><?= e($currentUser['name']) ?></p>
        <p style="font-size: 11px; color: var(--text-muted); margin: 2px 0 10px;"><?= e($currentUser['role']) ?></p>
        
        <?php if (!empty($currentUser['is_logged_in'])): ?>
            <div style="display: flex; gap: 6px;">
                <?php if (($currentUser['raw_role'] ?? '') === 'admin'): ?>
                    <a href="<?= page_url('admin_users') ?>" style="font-size: 11px; color: var(--primary); font-weight: 600; text-decoration: underline;">Kelola Member</a>
                <?php else: ?>
                    <a href="<?= page_url('landing') ?>#paket-section" style="font-size: 11px; color: var(--primary); font-weight: 600; text-decoration: underline;">Daftar PRO / Private</a>
                <?php endif; ?>
                <span style="color: var(--border-medium);">·</span>
                <a href="<?= page_url('logout') ?>" style="font-size: 11px; color: var(--danger, #ef4444);">Keluar</a>
            </div>
        <?php else: ?>
            <div style="display: flex; gap: 8px;">
                <a href="<?= page_url('register') ?>" style="font-size: 11.5px; font-weight: 700; color: var(--primary);">Daftar Baru</a>
                <span style="color: var(--border-medium);">·</span>
                <a href="<?= page_url('login') ?>" style="font-size: 11.5px; color: var(--text-secondary);">Masuk</a>
            </div>
        <?php endif; ?>
    </div>

    <div class="sidebar-context">
        <p class="sidebar-label">Metode</p>
        <ol class="method-list">
            <li>Susun</li>
            <li>Bersihkan</li>
            <li>Modelkan</li>
            <li>Visualkan</li>
            <li>Sampaikan</li>
        </ol>
    </div>

    <div class="sidebar-footer-tools">
        <button class="theme-toggle-btn" type="button" data-theme-toggle aria-label="Ganti tema tampilan" style="width: 100%; justify-content: center; margin-bottom: 8px;">
            <span class="theme-icon-moon" aria-hidden="true">🌙 Mode Gelap</span>
            <span class="theme-icon-sun" aria-hidden="true">☀️ Mode Terang</span>
        </button>
        <a class="sidebar-help" href="<?= page_url('landing') ?>">← Kembali ke Landing Page</a>
    </div>
</aside>
