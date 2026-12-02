<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php if (! empty($success)): ?><div class="alert alert-success" role="status"><?= esc($success) ?></div><?php endif ?>
<?php if (! empty($error)): ?><div class="alert alert-error" role="alert"><?= esc($error) ?></div><?php endif ?>
<div class="page-bar">
    <form class="filter-bar" method="get" action="<?= esc(site_url('admin/users'), 'attr') ?>">
        <input class="control" style="width:260px" name="q" value="<?= esc($search ?? '', 'attr') ?>" placeholder="Cari username atau email">
        <button class="btn btn-secondary" type="submit">Cari</button>
    </form>
    <a class="btn btn-primary" href="<?= esc(site_url('admin/users/new'), 'attr') ?>">Tambah User</a>
</div>
<div class="table-wrap">
    <table class="data-table">
        <thead><tr><th>Username</th><th>Email</th><th>Peran</th><th>Status</th><th>Tindakan</th></tr></thead>
        <tbody>
        <?php foreach ($records as $r): ?>
            <tr>
                <td><?= esc($r['username'] ?? '—') ?></td>
                <td><strong><?= esc($r['email']) ?></strong></td>
                <td><?= esc(ucfirst($r['role_name'])) ?></td>
                <td><span class="badge badge-<?= esc($r['status'], 'attr') ?>"><?= esc($r['status']) ?></span></td>
                <td style="display:flex;gap:8px">
                    <a class="btn btn-secondary btn-sm" href="<?= esc(site_url('admin/users/' . $r['id'] . '/edit'), 'attr') ?>">Edit</a>
                    <form method="post" action="<?= esc(site_url('admin/users/' . $r['id'] . '/status'), 'attr') ?>"><?= csrf_field() ?><button class="btn btn-secondary btn-sm" type="submit"><?= $r['status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?></button></form>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
