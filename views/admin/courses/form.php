<link rel="stylesheet" href="assets/css/lab.css">

<section class="page-heading">
    <div>
        <p class="eyebrow">ADMIN PANEL · MANAJEMEN KURSUS</p>
        <h2><?= $course ? 'Edit Kursus: ' . e($course['title']) : 'Tambah Kursus Baru' ?></h2>
        <p>Form interaktif live: setiap perubahan yang Anda ketik langsung divisualisasikan pada kartu preview di samping kanan.</p>
    </div>
    <a href="<?= page_url('admin_courses') ?>" class="button button-quiet">← Kembali ke Daftar Kursus</a>
</section>

<div class="split-layout">
    <!-- Sisi Kiri: Form Input -->
    <section class="panel">
        <form action="<?= $course ? page_url('admin_courses_update') : page_url('admin_courses_store') ?>" method="POST" style="display: flex; flex-direction: column; gap: 1rem;">
            <?php if ($course): ?>
                <input type="hidden" name="id" value="<?= $course['id'] ?>">
            <?php endif; ?>

            <div>
                <label style="display:block; margin-bottom: 0.5rem; font-size: 13px; font-weight: 700;">
                    <strong>Judul Utama Kursus</strong>
                </label>
                <input type="text" name="title" data-live-source="title" value="<?= $course ? e($course['title']) : '' ?>" required style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-medium); border-radius: 6px;" placeholder="Contoh: Power BI: Visual Storytelling Masterclass">
            </div>

            <div style="display: flex; gap: 1rem;">
                <div style="flex: 1;">
                    <label style="display:block; margin-bottom: 0.5rem; font-size: 13px; font-weight: 700;">
                        <strong>Slug (URL-friendly)</strong>
                    </label>
                    <input type="text" name="slug" data-live-source="slug" value="<?= $course ? e($course['slug']) : '' ?>" required style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-medium); border-radius: 6px;" placeholder="contoh: power-bi-visual">
                </div>

                <div style="flex: 1;">
                    <label style="display:block; margin-bottom: 0.5rem; font-size: 13px; font-weight: 700;">
                        <strong>Eyebrow (Kategori)</strong>
                    </label>
                    <input type="text" name="eyebrow" data-live-source="eyebrow" value="<?= $course ? e($course['eyebrow']) : '' ?>" required style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-medium); border-radius: 6px;" placeholder="contoh: Power BI · Advanced">
                </div>
            </div>

            <div>
                <label style="display:block; margin-bottom: 0.5rem; font-size: 13px; font-weight: 700;">
                    <strong>Route (Alur Ringkas Belajar)</strong>
                </label>
                <input type="text" name="route" data-live-source="route" value="<?= $course ? e($course['route']) : '' ?>" required style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-medium); border-radius: 6px;" placeholder="Contoh: Data Source ➔ Modeling ➔ DAX ➔ Dashboard">
            </div>

            <div>
                <label style="display:block; margin-bottom: 0.5rem; font-size: 13px; font-weight: 700;">
                    <strong>Ringkasan Modul</strong>
                </label>
                <textarea name="summary" data-live-source="summary" required style="width: 100%; padding: 0.6rem; height: 90px; border: 1px solid var(--border-medium); border-radius: 6px; font-family: inherit; font-size: 13.5px;" placeholder="Tuliskan deskripsi ringkas materi kursus..."><?= $course ? e($course['summary']) : '' ?></textarea>
            </div>

            <div style="display:flex; gap: 1rem;">
                <div style="flex: 1;">
                    <label style="display:block; margin-bottom: 0.5rem; font-size: 13px; font-weight: 700;">
                        <strong>Jumlah Lesson</strong>
                    </label>
                    <input type="number" name="lessons" data-live-source="lessons" value="<?= $course ? (int)$course['lessons'] : 10 ?>" required style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-medium); border-radius: 6px;">
                </div>
                <div style="flex: 1;">
                    <label style="display:block; margin-bottom: 0.5rem; font-size: 13px; font-weight: 700;">
                        <strong>Estimasi Durasi</strong>
                    </label>
                    <input type="text" name="duration" data-live-source="duration" value="<?= $course ? e($course['duration']) : '3.5 Jam' ?>" required style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-medium); border-radius: 6px;">
                </div>
            </div>

            <div style="display: flex; gap: 1rem;">
                <div style="flex: 1;">
                    <label style="display:block; margin-bottom: 0.5rem; font-size: 13px; font-weight: 700;">
                        <strong>Status Publikasi</strong>
                    </label>
                    <select name="status" data-live-source="status" style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-medium); border-radius: 6px;">
                        <option value="Belum mulai" <?= ($course && $course['status'] === 'Belum mulai') ? 'selected' : '' ?>>Belum mulai</option>
                        <option value="Berjalan" <?= ($course && $course['status'] === 'Berjalan') ? 'selected' : '' ?>>Berjalan</option>
                        <option value="Selesai" <?= ($course && $course['status'] === 'Selesai') ? 'selected' : '' ?>>Selesai</option>
                    </select>
                </div>
                <div style="flex: 1;">
                    <label style="display:block; margin-bottom: 0.5rem; font-size: 13px; font-weight: 700;">
                        <strong>Progres Awal (%)</strong>
                    </label>
                    <input type="number" name="progress" data-live-source="progress" min="0" max="100" value="<?= $course ? (int)$course['progress'] : 0 ?>" style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-medium); border-radius: 6px;">
                </div>
            </div>

            <div style="margin-top: 1.5rem; display: flex; gap: 12px;">
                <button type="submit" class="button button-primary" style="flex: 1;">
                    💾 Simpan ke Database
                </button>
                <a href="<?= page_url('admin_courses') ?>" class="button button-quiet">
                    Batal
                </a>
            </div>
        </form>
    </section>

    <!-- Sisi Kanan: Live Card Preview -->
    <div class="sticky-preview">
        <div class="preview-badge-header">
            <span class="eyebrow" style="font-size: 11px;">PREVIEW KARTU KATALOG</span>
            <span class="live-indicator">Live Preview</span>
        </div>

        <div class="card-preview">
            <span class="card-eyebrow" data-live-target="eyebrow"><?= $course ? e($course['eyebrow']) : 'KATEGORI · LEVEL' ?></span>
            <h3 class="card-title" data-live-target="title"><?= $course ? e($course['title']) : 'Judul Kursus Baru' ?></h3>
            <div class="card-route">
                <span>🧭</span>
                <span data-live-target="route"><?= $course ? e($course['route']) : 'Alur belajar kursus' ?></span>
            </div>
            <p class="card-summary" data-live-target="summary">
                <?= $course ? e($course['summary']) : 'Ketik ringkasan modul di form kiri, dan preview teks ini akan langsung berubah secara realtime...' ?>
            </p>

            <div style="margin-bottom: 14px;">
                <div style="display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 6px;">
                    <strong style="color: var(--text-primary);">Status Progres</strong>
                    <span style="font-weight: 700; color: <?= ($course && $course['status'] === 'Selesai') ? '#16a34a' : (($course && $course['status'] === 'Berjalan') ? '#0284c7' : '#64748b') ?>;" data-live-target="status-badge">
                        <?= $course ? e($course['status']) : 'Belum mulai' ?>
                    </span>
                </div>
                <div class="progress-track" style="height: 8px; background: var(--bg-surface-muted, #e2e8f0); border-radius: 99px; overflow: hidden;">
                    <span data-live-target="progress-bar" style="display: block; height: 100%; width: <?= $course ? (int)$course['progress'] : 0 ?>%; background: linear-gradient(90deg, #0284c7, #38bdf8); transition: width 0.15s ease;"></span>
                </div>
            </div>

            <div class="card-meta">
                <div>
                    <span>📚 <strong data-live-target="lessons"><?= $course ? (int)$course['lessons'] : 10 ?> Lesson</strong></span>
                    <span style="margin: 0 8px;">·</span>
                    <span>⏱️ <strong data-live-target="duration"><?= $course ? e($course['duration']) : '3.5 Jam' ?></strong></span>
                </div>
                <span style="font-size: 11px; font-family: monospace; color: var(--text-muted); background: var(--bg-surface-muted); padding: 2px 6px; border-radius: 4px;" data-live-target="slug"><?= $course ? e($course['slug']) : 'slug-url' ?></span>
            </div>
        </div>

        <div style="margin-top: 14px; padding: 12px; background: rgba(2, 132, 199, 0.05); border: 1px dashed var(--border-medium); border-radius: 8px; font-size: 12px; color: var(--text-secondary);">
            ⚡ <strong>Interaktivitas Terpadu:</strong> Saat Anda menekan tombol <em>"Simpan ke Database"</em>, data dikirim via HTTP POST ke PHP Controller (<code>AdminController::storeCourse</code> atau <code>updateCourse</code>), divalidasi, dan disimpan ke tabel MySQL <code>courses</code>.
        </div>
    </div>
</div>

<script src="assets/js/interactive_lab.js"></script>
