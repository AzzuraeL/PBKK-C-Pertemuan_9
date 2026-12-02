<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php if (! empty($success)): ?><div class="alert alert-success" role="status"><?= esc($success) ?></div><?php endif ?>
<?php if (! empty($error)): ?><div class="alert alert-error" role="alert"><?= esc($error) ?></div><?php endif ?>
<form class="filter-bar" method="get" action="<?= esc(site_url('admin/grades'), 'attr') ?>">
    <input class="control" style="width:220px" name="q" value="<?= esc($search ?? '', 'attr') ?>" placeholder="Cari NIM, mahasiswa, MK">
    <select class="control" style="width:200px" name="academic_period_id">
        <option value="">Semua Periode</option>
        <?php foreach ($periods as $p): ?>
            <option value="<?= esc($p['id'], 'attr') ?>" <?= (string) ($periodId ?? '') === (string) $p['id'] ? 'selected' : '' ?>><?= esc($p['code'] . ' — ' . $p['name']) ?></option>
        <?php endforeach ?>
    </select>
    <select class="control" style="width:160px" name="status">
        <option value="">Semua Status</option>
        <?php foreach (['draft', 'submitted', 'finalized'] as $st): ?>
            <option value="<?= esc($st, 'attr') ?>" <?= ($status ?? '') === $st ? 'selected' : '' ?>><?= esc($st) ?></option>
        <?php endforeach ?>
    </select>
    <button class="btn btn-secondary" type="submit">Filter</button>
</form>

<div class="table-wrap">
    <table class="data-table">
        <thead><tr><th>Periode</th><th>Mahasiswa</th><th>Mata Kuliah / Kelas</th><th class="num">Huruf</th><th class="num">Angka</th><th>Status</th><th>Tindakan</th></tr></thead>
        <tbody>
        <?php foreach ($records as $r): ?>
            <tr>
                <td><?= esc($r['period_code']) ?></td>
                <td><strong><?= esc($r['student_number']) ?></strong> · <?= esc($r['student_name']) ?></td>
                <td><?= esc($r['course_code'] . ' — ' . $r['course_name']) ?> (<?= esc($r['class_code']) ?>)</td>
                <td class="num"><?= esc($r['final_grade'] ?? '—') ?></td>
                <td class="num"><?= esc($r['numeric_score'] ?? '—') ?></td>
                <td><span class="badge badge-<?= esc($r['status'], 'attr') ?>"><?= esc($r['status']) ?></span></td>
                <td>
                    <?php if ($r['status'] === 'submitted'): ?>
                        <form method="post" action="<?= esc(site_url('admin/grades/' . $r['id'] . '/finalize'), 'attr') ?>"><?= csrf_field() ?><button class="btn btn-primary btn-sm" type="submit">Finalisasi</button></form>
                    <?php else: ?>
                        <span style="color:#64748b">—</span>
                    <?php endif ?>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
