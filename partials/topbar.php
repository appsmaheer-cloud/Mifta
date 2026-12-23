<header class="topbar">
    <button class="icon-button mobile-nav-button" type="button"
            data-nav-toggle aria-controls="app-sidebar" aria-expanded="false">
        <span></span><span></span><span></span>
        <span class="sr-only">Buka navigasi</span>
    </button>
    <div>
        <p class="topbar-context">LensaLaporan LMS</p>
        <h1><?= e($pageTitle) ?></h1>
    </div>
    <div class="topbar-actions">
        <!-- Theme toggle -->
        <button class="theme-toggle-btn" type="button" data-theme-toggle aria-label="Ganti tema tampilan (Terang / Gelap)" title="Ganti mode tampilan">
            <span class="theme-icon-moon" aria-hidden="true">🌙 Mode Gelap</span>
            <span class="theme-icon-sun" aria-hidden="true">☀️ Mode Terang</span>
        </button>

        <!-- Fast Tier Switcher for Testing/Demonstration -->
        <?php if (($currentUser['tier'] ?? 'free') === 'pro'): ?>
            <a class="button button-quiet" style="font-size: 11.5px; height: 32px; padding: 0 10px; border: 1px dashed var(--border-medium);"
               href="<?= page_url('upgrade_tier', ['tier' => 'free', 'redirect' => $page ?? 'catalog']) ?>"
               title="Klik untuk mensimulasikan akun sebagai Free Member">
                🔄 Mode Free
            </a>
        <?php else: ?>
            <a class="button button-signal" style="font-size: 11.5px; height: 32px; padding: 0 12px;"
               href="<?= page_url('upgrade_tier', ['tier' => 'pro', 'redirect' => $page ?? 'catalog']) ?>"
               title="Klik untuk membuka seluruh modul berbayar (PRO)">
                ⚡ Upgrade ke PRO
            </a>
        <?php endif; ?>

        <!-- User Menu & Auth -->
        <div class="user-menu">
            <span class="avatar" aria-hidden="true"><?= e($currentUser['initials']) ?></span>
            <span class="user-copy">
                <strong><?= e($currentUser['name']) ?></strong>
                <span style="display: flex; align-items: center; gap: 4px; margin-top: 2px;">
                    <?php if (($currentUser['tier'] ?? 'free') === 'pro' || ($currentUser['raw_role'] ?? '') === 'admin'): ?>
                        <span class="badge-tier-pro">PRO ACCESS</span>
                    <?php else: ?>
                        <span class="badge-tier-free">FREE TIER</span>
                    <?php endif; ?>
                </span>
            </span>
        </div>

        <?php if (!empty($currentUser['is_logged_in'])): ?>
            <a class="text-button" href="<?= page_url('logout') ?>" title="Keluar dari akun">Keluar</a>
        <?php else: ?>
            <a class="text-button" href="<?= page_url('login') ?>">Masuk</a>
            <a class="button button-primary" style="font-size: 12px; height: 34px; padding: 0 14px;" href="<?= page_url('register') ?>">Daftar</a>
        <?php endif; ?>
    </div>
</header>
