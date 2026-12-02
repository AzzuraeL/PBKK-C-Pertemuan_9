<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php if (! empty($success)): ?><div class="alert alert-success" role="status"><?= esc($success) ?></div><?php endif ?>
<div class="page-bar">
    <form class="filter-bar" method="get" action="<?= esc(site_url('admin/lecturers'), 'attr') ?>">
        <input class="control" style="width:240px" name="q" value="<?= esc($search ?? '', 'attr') ?>" placeholder="Cari NIP, nama, atau email">
        <button class="btn btn-secondary" type="submit">Cari</button>
    </form>
    <a class="btn btn-primary" href="<?= esc(site_url('admin/lecturers/new'), 'attr') ?>">Tambah Dosen</a>
</div>
<div class="table-wrap">
    <table class="data-table">
        <thead><tr><th>NIP/NIDN</th><th>Nama Dosen</th><th>Keahlian</th><th>Email</th><th>Status</th><th>Tindakan</th></tr></thead>
        <tbody>
        <?php foreach ($records as $r): ?>
            <tr>
                <td><strong><?= esc($r['lecturer_number']) ?></strong></td>
                <td><a href="<?= esc(site_url('admin/lecturers/' . $r['id']), 'attr') ?>" style="color:#0f766e;font-weight:600"><?= esc($r['full_name']) ?></a></td>
                <td><?= esc($r['expertise'] ?? '—') ?></td>
                <td><?= esc($r['email']) ?></td>
                <td><span class="badge badge-<?= esc($r['status'], 'attr') ?>"><?= esc($r['status']) ?></span></td>
                <td style="display:flex;gap:8px">
                    <a class="btn btn-secondary btn-sm" href="<?= esc(site_url('admin/lecturers/' . $r['id'] . '/edit'), 'attr') ?>">Edit</a>
                    <form method="post" action="<?= esc(site_url('admin/lecturers/' . $r['id'] . '/status'), 'attr') ?>"><?= csrf_field() ?><button class="btn btn-secondary btn-sm" type="submit"><?= $r['status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?></button></form>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
