<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php if (! empty($success)): ?><div class="alert alert-success" role="status"><?= esc($success) ?></div><?php endif ?>
<?php if (! empty($error)): ?><div class="alert alert-error" role="alert"><?= esc($error) ?></div><?php endif ?>
<div class="card">
    <h2 style="margin-top:0">Buat KRS Baru</h2>
    <form method="post" action="<?= esc(site_url('mahasiswa/krs'), 'attr') ?>" class="filter-bar" style="margin-bottom:0">
        <?= csrf_field() ?>
        <select class="control" style="width:260px" name="academic_period_id" required>
            <?php foreach ($periods as $p): ?>
                <option value="<?= esc($p['id'], 'attr') ?>"><?= esc($p['code'] . ' — ' . $p['name'] . ' (' . $p['status'] . ')') ?></option>
            <?php endforeach ?>
        </select>
        <button class="btn btn-primary" type="submit">Buat Draft KRS</button>
    </form>
</div>
<div class="table-wrap">
    <table class="data-table">
        <thead><tr><th>Periode</th><th>Status</th><th>Diajukan</th><th>Catatan</th><th>Tindakan</th></tr></thead>
        <tbody>
        <?php foreach ($records as $r): ?>
            <tr>
                <td><strong><?= esc($r['period_code']) ?></strong> · <?= esc($r['period_name']) ?></td>
                <td><span class="badge badge-<?= esc($r['status'], 'attr') ?>"><?= esc($r['status']) ?></span></td>
                <td><?= esc($r['submitted_at'] ?? '—') ?></td>
                <td><?= esc($r['rejection_reason'] ?? '—') ?></td>
                <td><a class="btn btn-primary btn-sm" href="<?= esc(site_url('mahasiswa/krs/' . $r['id']), 'attr') ?>">Buka KRS</a></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
