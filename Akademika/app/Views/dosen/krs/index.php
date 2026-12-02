<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php if (! empty($success)): ?><div class="alert alert-success" role="status"><?= esc($success) ?></div><?php endif ?>
<?php if (! empty($error)): ?><div class="alert alert-error" role="alert"><?= esc($error) ?></div><?php endif ?>
<div class="table-wrap">
    <table class="data-table">
        <thead><tr><th>NIM</th><th>Mahasiswa</th><th>Periode</th><th>Diajukan</th><th>Tindakan</th></tr></thead>
        <tbody>
        <?php if ($records === []): ?>
            <tr><td colspan="5" style="text-align:center;color:#64748b">Tidak ada KRS yang menunggu review.</td></tr>
        <?php else: ?>
            <?php foreach ($records as $r): ?>
                <tr>
                    <td><strong><?= esc($r['student_number']) ?></strong></td>
                    <td><?= esc($r['student_name']) ?></td>
                    <td><?= esc($r['period_code'] . ' — ' . $r['period_name']) ?></td>
                    <td><?= esc($r['submitted_at'] ?? '—') ?></td>
                    <td><a class="btn btn-primary btn-sm" href="<?= esc(site_url('dosen/krs/' . $r['id']), 'attr') ?>">Periksa KRS</a></td>
                </tr>
            <?php endforeach ?>
        <?php endif ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
