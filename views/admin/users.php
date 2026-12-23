<section class="page-heading">
    <div>
        <p class="eyebrow">OWNER &amp; ADMIN PANEL</p>
        <h2>Kelola Member (Trial &amp; Subscribe Pro)</h2>
        <p>Aktifkan atau cabut akses penuh (Pro / Kelas Private) untuk peserta yang sudah mendaftar email.</p>
    </div>
    <a class="button button-quiet" href="<?= page_url('admin_courses') ?>">← Kelola Kursus</a>
</section>

<section class="panel">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Peran</th>
                    <th>Paket Akses</th>
                    <th>Terdaftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <?php $isPro = ($u['tier'] ?? 'free') === 'pro'; ?>
                <tr>
                    <td><?= (int)$u['id'] ?></td>
                    <td><strong><?= e($u['name']) ?></strong></td>
                    <td><?= e($u['email']) ?></td>
                    <td><?= e($u['role']) ?></td>
                    <td>
                        <?php if ($isPro): ?>
                            <span class="badge-tier-pro">PRO / SUBSCRIBE</span>
                        <?php else: ?>
                            <span class="badge-tier-free">TRIAL (FREE)</span>
                        <?php endif; ?>
                    </td>
                    <td><?= e($u['created_at'] ?? '-') ?></td>
                    <td>
                        <form action="<?= page_url('admin_users_tier') ?>" method="POST" style="display:inline-block;">
                            <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                            <input type="hidden" name="tier" value="<?= $isPro ? 'free' : 'pro' ?>">
                            <?php if ($isPro): ?>
                                <button type="submit" class="button button-quiet" style="padding: 4px 10px; font-size: 12px;">Kembalikan ke Trial</button>
                            <?php else: ?>
                                <button type="submit" class="button button-primary" style="padding: 4px 10px; font-size: 12px;">Aktifkan Pro</button>
                            <?php endif; ?>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
