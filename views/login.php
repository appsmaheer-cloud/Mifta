<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $pageTitle ?? 'Masuk · LensaLaporan' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/tokens.css">
    <link rel="stylesheet" href="assets/css/app.css">
</head>
<body class="login-page">
<main class="login-layout">
    <section class="login-brand">
        <img class="login-logo" src="assets/img/logo-white.svg" alt="LensaLaporan">
        <div>
            <p class="eyebrow">LEARNING MANAGEMENT SYSTEM</p>
            <h1>Lihat pola.<br>Ambil keputusan.</h1>
            <p>Belajar data dengan alur yang dekat dengan pekerjaan.</p>
        </div>
        <span>Excel · Power BI · SQL · Reporting</span>
    </section>
    <section class="login-form-panel">
        <form class="login-form" method="post" action="<?= page_url('login_process') ?>">
            <p class="eyebrow">AKSES PESERTA</p>
            <h2>Masuk ke ruang belajar</h2>
            <p>Gunakan akun email yang telah Anda daftarkan.</p>

            <?php if (!empty($error)): ?>
                <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid var(--accent-red, #ef4444); color: #dc2626; padding: 12px 16px; border-radius: var(--radius-sm, 6px); font-size: 13.5px; margin-bottom: 16px;">
                    ⚠️ <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid var(--accent-green, #10b981); color: #059669; padding: 12px 16px; border-radius: var(--radius-sm, 6px); font-size: 13.5px; margin-bottom: 16px;">
                    ✓ <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <label>
                <span>Email</span>
                <input type="email" name="email" autocomplete="email" placeholder="nama@email.com" required autofocus>
            </label>
            <label>
                <span>Kata sandi</span>
                <input type="password" name="password" autocomplete="current-password" placeholder="••••••••" required>
            </label>
            <div class="form-options">
                <label class="remember"><input type="checkbox" name="remember"> Ingat saya</label>
                <a href="?page=catalog">Jelajahi tanpa login</a>
            </div>
            <button class="button button-primary button-block" type="submit">Masuk ke Akun</button>

            <div style="margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--border-subtle, #e2e8f0); text-align: center; font-size: 13px; color: var(--fg-muted, #64748b);">
                Belum memiliki akun? <a href="<?= page_url('register') ?>" style="font-weight: 700; color: var(--accent-cyan, #0284c7);">Daftar Akun Baru (Gratis) →</a>
            </div>

            <div style="margin-top: 14px; background: var(--bg-surface-alt, #f8fafc); border: 1px dashed var(--border-subtle, #cbd5e1); border-radius: var(--radius-sm, 6px); padding: 10px 14px; font-size: 11.5px; line-height: 1.5; color: var(--fg-muted, #64748b);">
                <strong style="color: var(--fg-main, #0f172a);">Akun Percobaan Cepat:</strong><br>
                • Admin / PRO: <code>mifta@lensalaporan.com</code> | sandi: <code>password123</code><br>
                • Member Free: <code>member@lensalaporan.com</code> | sandi: <code>password123</code>
            </div>
        </form>
    </section>
</main>
</body>
</html>
