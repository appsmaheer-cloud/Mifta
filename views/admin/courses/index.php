<section class="page-heading">
    <div>
        <p class="eyebrow">ADMIN PANEL</p>
        <h2>Kelola Kursus</h2>
        <p>Manajemen data kursus yang tersedia di Lensa LMS.</p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <a class="button button-quiet" href="<?= page_url('admin_users') ?>">👥 Kelola Member (Trial/Pro)</a>
        <a class="button button-primary" href="<?= page_url('admin_courses_create') ?>">+ Tambah Kursus</a>
    </div>
</section>

<section class="panel">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Judul Kursus</th>
                    <th>Slug</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($courses as $c): ?>
                <tr>
                    <td><?= $c['id'] ?></td>
                    <td><strong><?= e($c['title']) ?></strong></td>
                    <td><?= e($c['slug']) ?></td>
                    <td><?= e($c['status']) ?></td>
                    <td>
                        <a href="<?= page_url('admin_courses_edit', ['id' => $c['id']]) ?>" class="button button-quiet" style="padding: 4px 8px; font-size: 12px;">Edit</a>
                        <form action="<?= page_url('admin_courses_delete') ?>" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin ingin menghapus kursus ini?');">
                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                            <button type="submit" class="button button-signal" style="padding: 4px 8px; font-size: 12px;">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
