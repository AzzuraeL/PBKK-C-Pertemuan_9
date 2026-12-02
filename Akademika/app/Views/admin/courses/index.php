<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php if (! empty($success)): ?><div class="alert alert-success" role="status"><?= esc($success) ?></div><?php endif ?>
<div class="page-bar">
    <form class="filter-bar" method="get" action="<?= esc(site_url('admin/courses'), 'attr') ?>">
        <input class="control" style="width:260px" name="q" value="<?= esc($search ?? '', 'attr') ?>" placeholder="Cari kode atau nama mata kuliah">
        <button class="btn btn-secondary" type="submit">Cari</button>
    </form>
    <a class="btn btn-primary" href="<?= esc(site_url('admin/courses/new'), 'attr') ?>">Tambah Mata Kuliah</a>
</div>
<div class="table-wrap">
    <table class="data-table">
        <thead><tr><th>Kode</th><th>Mata Kuliah</th><th>Program Studi</th><th class="num">SKS</th><th class="num">Sem</th><th>Status</th><th>Tindakan</th></tr></thead>
        <tbody>
        <?php foreach ($records as $r): ?>
            <tr>
                <td><strong><?= esc($r['course_code']) ?></strong></td>
                <td><?= esc($r['name']) ?></td>
                <td><?= esc($r['program_name'] ?? 'Umum') ?></td>
                <td class="num"><?= esc($r['credit']) ?></td>
                <td class="num"><?= esc($r['semester']) ?></td>
                <td><span class="badge badge-<?= esc($r['status'], 'attr') ?>"><?= esc($r['status']) ?></span></td>
                <td style="display:flex;gap:8px">
                    <a class="btn btn-secondary btn-sm" href="<?= esc(site_url('admin/courses/' . $r['id'] . '/edit'), 'attr') ?>">Edit</a>
                    <form method="post" action="<?= esc(site_url('admin/courses/' . $r['id'] . '/status'), 'attr') ?>"><?= csrf_field() ?><button class="btn btn-secondary btn-sm" type="submit"><?= $r['status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?></button></form>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
