<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php if (! empty($success)): ?><div class="alert alert-success" role="status"><?= esc($success) ?></div><?php endif ?>
<div class="page-bar">
    <div></div>
    <a class="btn btn-primary" href="<?= esc(site_url('admin/advisors/new'), 'attr') ?>">Tetapkan Dosen Wali</a>
</div>
<div class="table-wrap">
    <table class="data-table">
        <thead><tr><th>Mahasiswa</th><th>Dosen Wali</th><th>Periode</th><th>Efektif</th><th>Status</th><th>Tindakan</th></tr></thead>
        <tbody>
        <?php foreach ($records as $r): ?>
            <tr>
                <td><strong><?= esc($r['student_number']) ?></strong> · <?= esc($r['student_name']) ?></td>
                <td><?= esc($r['lecturer_number'] . ' — ' . $r['lecturer_name']) ?></td>
                <td><?= esc($r['period_code'] ?? 'Semua Periode') ?></td>
                <td><?= esc($r['effective_from']) ?> s/d <?= esc($r['effective_to'] ?? 'Aktif') ?></td>
                <td><span class="badge badge-<?= esc($r['status'], 'attr') ?>"><?= esc($r['status']) ?></span></td>
                <td><form method="post" action="<?= esc(site_url('admin/advisors/' . $r['id'] . '/status'), 'attr') ?>"><?= csrf_field() ?><button class="btn btn-secondary btn-sm" type="submit"><?= $r['status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?></button></form></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
