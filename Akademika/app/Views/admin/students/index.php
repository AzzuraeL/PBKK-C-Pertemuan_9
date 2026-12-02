<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php if (! empty($success)): ?><div class="alert alert-success" role="status"><?= esc($success) ?></div><?php endif ?>
<div class="page-bar">
    <form class="filter-bar" method="get" action="<?= esc(site_url('admin/students'), 'attr') ?>">
        <input class="control" style="width:240px" name="q" value="<?= esc($search ?? '', 'attr') ?>" placeholder="Cari NIM, nama, atau email">
        <select class="control" style="width:220px" name="study_program_id">
            <option value="">Semua Program Studi</option>
            <?php foreach ($programs as $p): ?>
                <option value="<?= esc($p['id'], 'attr') ?>" <?= (string) ($programId ?? '') === (string) $p['id'] ? 'selected' : '' ?>><?= esc($p['code'] . ' — ' . $p['name']) ?></option>
            <?php endforeach ?>
        </select>
        <button class="btn btn-secondary" type="submit">Terapkan</button>
    </form>
    <a class="btn btn-primary" href="<?= esc(site_url('admin/students/new'), 'attr') ?>">Tambah Mahasiswa</a>
</div>
<div class="table-wrap">
    <table class="data-table">
        <thead><tr><th>NIM</th><th>Nama Lengkap</th><th>Program Studi</th><th>Email</th><th>Status</th><th>Tindakan</th></tr></thead>
        <tbody>
        <?php foreach ($records as $r): ?>
            <tr>
                <td><strong><?= esc($r['student_number']) ?></strong></td>
                <td><a href="<?= esc(site_url('admin/students/' . $r['id']), 'attr') ?>" style="color:#0f766e;font-weight:600"><?= esc($r['full_name']) ?></a></td>
                <td><?= esc($r['program_code'] . ' — ' . $r['program_name']) ?></td>
                <td><?= esc($r['email']) ?></td>
                <td><span class="badge badge-<?= esc($r['status'], 'attr') ?>"><?= esc($r['status']) ?></span></td>
                <td style="display:flex;gap:8px">
                    <a class="btn btn-secondary btn-sm" href="<?= esc(site_url('admin/students/' . $r['id'] . '/edit'), 'attr') ?>">Edit</a>
                    <form method="post" action="<?= esc(site_url('admin/students/' . $r['id'] . '/status'), 'attr') ?>"><?= csrf_field() ?><button class="btn btn-secondary btn-sm" type="submit"><?= $r['status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?></button></form>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
