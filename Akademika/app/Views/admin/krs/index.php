<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<form class="filter-bar" method="get" action="<?= esc(site_url('admin/krs'), 'attr') ?>">
    <input class="control" style="width:220px" name="q" value="<?= esc($search ?? '', 'attr') ?>" placeholder="Cari NIM atau nama mahasiswa">
    <select class="control" style="width:200px" name="academic_period_id">
        <option value="">Semua Periode</option>
        <?php foreach ($periods as $p): ?>
            <option value="<?= esc($p['id'], 'attr') ?>" <?= (string) ($periodId ?? '') === (string) $p['id'] ? 'selected' : '' ?>><?= esc($p['code'] . ' — ' . $p['name']) ?></option>
        <?php endforeach ?>
    </select>
    <select class="control" style="width:160px" name="status">
        <option value="">Semua Status</option>
        <?php foreach (['draft', 'submitted', 'approved', 'rejected'] as $st): ?>
            <option value="<?= esc($st, 'attr') ?>" <?= ($status ?? '') === $st ? 'selected' : '' ?>><?= esc($st) ?></option>
        <?php endforeach ?>
    </select>
    <button class="btn btn-secondary" type="submit">Filter</button>
</form>

<div class="table-wrap">
    <table class="data-table">
        <thead><tr><th>Mahasiswa</th><th>Periode</th><th>Dosen Wali</th><th>Status</th><th>Detail</th></tr></thead>
        <tbody>
        <?php foreach ($records as $r): ?>
            <tr>
                <td><strong><?= esc($r['student_number']) ?></strong> · <?= esc($r['student_name']) ?></td>
                <td><?= esc($r['period_code'] . ' — ' . $r['period_name']) ?></td>
                <td><?= esc($r['advisor_name'] ?? '—') ?></td>
                <td><span class="badge badge-<?= esc($r['status'], 'attr') ?>"><?= esc($r['status']) ?></span></td>
                <td><a class="btn btn-secondary btn-sm" href="<?= esc(site_url('admin/krs/' . $r['id']), 'attr') ?>">Detail</a></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
