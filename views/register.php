<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $pageTitle ?? 'Daftar Akun Pengunjung · LensaLaporan' ?></title>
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
            <p class="eyebrow">REGISTRASI PESERTA BARU</p>
            <h1>Mulai belajar data hari ini.</h1>
            <p>Daftar sekarang untuk membuka akses ke seluruh modul fondasi dan silabus terstruktur.</p>
        </div>
        <div style="font-size: 13px; line-height: 1.6; opacity: 0.9;">
            <p>✓ Akses langsung ke seluruh Modul Fondasi Excel</p>
            <p>✓ Modul 1 & 2 Power BI Gratis</p>
            <p>✓ Arena Latihan SQL Quest Interaktif</p>
        </div>
    </section>
    <section class="login-form-panel">
        <form class="login-form" method="post" action="<?= page_url('register_process') ?>">
            <p class="eyebrow">FORMULIR PENDAFTARAN</p>
            <h2>Buat Akun Belajar Anda</h2>
            <p>Pilih tingkat belajar dan isi data diri singkat.</p>

            <?php if (!empty($error)): ?>
                <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid var(--accent-red, #ef4444); color: #dc2626; padding: 12px 16px; border-radius: var(--radius-sm, 6px); font-size: 13.5px; margin-bottom: 16px;">
                    ⚠️ <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <label>
                <span>Nama Lengkap</span>
                <input type="text" name="name" placeholder="Nama Anda atau Nama Panggilan" required autofocus>
            </label>
            <label>
                <span>Alamat Email</span>
                <input type="email" name="email" placeholder="nama@email.com" required>
            </label>
            <label>
                <span>Kata Sandi (minimal 6 karakter)</span>
                <input type="password" name="password" minlength="6" placeholder="••••••••" required>
            </label>
            <label>
                <span>Konfirmasi Kata Sandi</span>
                <input type="password" name="password_confirm" minlength="6" placeholder="••••••••" required>
            </label>

            <div style="margin-top: 14px; margin-bottom: 14px;">
                <span style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--fg-muted, #64748b); display: block; margin-bottom: 8px;">Pilih Tingkat Akses Awal:</span>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                    <label style="border: 2px solid var(--accent-green, #10b981); background: rgba(16, 185, 129, 0.05); padding: 10px 12px; border-radius: var(--radius-sm, 6px); cursor: pointer; display: flex; flex-direction: column; gap: 4px;">
                        <div style="display: flex; align-items: center; justify-content: space-between;">
                            <span style="font-weight: 700; font-size: 13px; color: var(--fg-main, #0f172a);">Paket Free</span>
                            <input type="radio" name="tier" value="free" checked>
                        </div>
                        <span style="font-size: 11px; color: var(--fg-muted, #64748b);">Gratis Selamanya. Akses modul dasar & Excel fondasi.</span>
                    </label>
                    <label style="border: 1px solid var(--border-subtle, #cbd5e1); background: var(--bg-surface-alt, #f8fafc); padding: 10px 12px; border-radius: var(--radius-sm, 6px); cursor: pointer; display: flex; flex-direction: column; gap: 4px;">
                        <div style="display: flex; align-items: center; justify-content: space-between;">
                            <span style="font-weight: 700; font-size: 13px; color: var(--accent-cyan, #0284c7);">Paket PRO</span>
                            <input type="radio" name="tier" value="pro">
                        </div>
                        <span style="font-size: 11px; color: var(--fg-muted, #64748b);">Semua modul terbuka + Download Silabus PPT.</span>
                    </label>
                </div>
            </div>

            <button class="button button-primary button-block" type="submit">Daftar Sekarang & Mulai Belajar</button>

            <div style="margin-top: 18px; padding-top: 14px; border-top: 1px solid var(--border-subtle, #e2e8f0); text-align: center; font-size: 13px; color: var(--fg-muted, #64748b);">
                Sudah memiliki akun? <a href="<?= page_url('login') ?>" style="font-weight: 700; color: var(--accent-cyan, #0284c7);">Masuk di sini →</a>
            </div>
        </form>
    </section>
</main>
</body>
</html>
