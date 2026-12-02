<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php if (! empty($success)): ?><div class="alert alert-success" role="status"><?= esc($success) ?></div><?php endif ?>
<?php if (! empty($error)): ?><div class="alert alert-error" role="alert"><?= esc($error) ?></div><?php endif ?>
<div class="card">
    <h2 style="margin-top:0"><?= esc($class['course_code'] . ' — ' . $class['course_name']) ?> (Kelas <?= esc($class['class_code']) ?>)</h2>
    <p style="margin-bottom:0;color:#64748b">Periode: <?= esc($class['period_code'] . ' — ' . $class['period_name']) ?> · <?= esc($class['credit']) ?> SKS</p>
</div>
<div class="table-wrap">
    <table class="data-table">
        <thead><tr><th>NIM</th><th>Mahasiswa</th><th>Status Nilai</th><th>Input & Pengajuan</th></tr></thead>
        <tbody>
        <?php if ($items === []): ?>
            <tr><td colspan="4" style="text-align:center;color:#64748b">Belum ada peserta dengan KRS disetujui pada kelas ini.</td></tr>
        <?php else: ?>
            <?php foreach ($items as $item): ?>
                <?php $locked = in_array($item['grade_status'], ['submitted', 'finalized'], true); ?>
                <tr>
                    <td><strong><?= esc($item['student_number']) ?></strong></td>
                    <td><?= esc($item['student_name']) ?></td>
                    <td><span class="badge badge-<?= esc($item['grade_status'] ?? 'draft', 'attr') ?>"><?= esc($item['grade_status'] ?? 'belum diisi') ?></span></td>
                    <td>
                        <?php if ($locked): ?>
                            <span>Huruf: <strong><?= esc($item['final_grade'] ?? '—') ?></strong> · Angka: <?= esc($item['numeric_score'] ?? '—') ?></span>
                        <?php else: ?>
                            <form method="post" action="<?= esc(site_url('dosen/grades/items/' . $item['krs_item_id']), 'attr') ?>" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
                                <?= csrf_field() ?>
                                <input class="control" style="width:85px" name="final_grade" placeholder="Huruf" value="<?= esc($item['final_grade'] ?? '', 'attr') ?>">
                                <input class="control" style="width:105px" type="number" step="0.01" min="0" max="100" name="numeric_score" placeholder="0-100" value="<?= esc($item['numeric_score'] ?? '', 'attr') ?>">
                                <button class="btn btn-secondary btn-sm" type="submit" name="action" value="draft">Simpan Draft</button>
                                <button class="btn btn-primary btn-sm" type="submit" name="action" value="submit">Ajukan Final</button>
                            </form>
                        <?php endif ?>
                    </td>
                </tr>
            <?php endforeach ?>
        <?php endif ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
