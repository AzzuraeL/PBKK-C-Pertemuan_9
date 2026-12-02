<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php if (! empty($success)): ?><div class="alert alert-success" role="status"><?= esc($success) ?></div><?php endif ?>
<div class="page-bar">
    <div></div>
    <a class="btn btn-primary" href="<?= esc(site_url('admin/classes/new'), 'attr') ?>">Tambah Kelas</a>
</div>
<div class="table-wrap">
    <table class="data-table">
        <thead><tr><th>Periode</th><th>Mata Kuliah</th><th>Kelas</th><th class="num">SKS</th><th class="num">Kapasitas</th><th>Status</th><th>Tindakan</th></tr></thead>
        <tbody>
        <?php foreach ($records as $r): ?>
            <tr>
                <td><?= esc($r['period_code'] . ' — ' . $r['period_name']) ?></td>
                <td><strong><?= esc($r['course_code']) ?></strong> · <?= esc($r['course_name']) ?></td>
                <td><?= esc($r['class_code']) ?></td>
                <td class="num"><?= esc($r['credit']) ?></td>
                <td class="num"><?= esc($r['capacity']) ?></td>
                <td><span class="badge badge-<?= esc($r['status'], 'attr') ?>"><?= esc($r['status']) ?></span></td>
                <td style="display:flex;gap:8px">
                    <a class="btn btn-secondary btn-sm" href="<?= esc(site_url('admin/classes/' . $r['id'] . '/edit'), 'attr') ?>">Edit</a>
                    <form method="post" action="<?= esc(site_url('admin/classes/' . $r['id'] . '/status'), 'attr') ?>"><?= csrf_field() ?><button class="btn btn-secondary btn-sm" type="submit"><?= $r['status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?></button></form>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
