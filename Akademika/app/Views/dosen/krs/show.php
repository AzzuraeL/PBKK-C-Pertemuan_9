<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php if (! empty($error)): ?><div class="alert alert-error" role="alert"><?= esc($error) ?></div><?php endif ?>
<div class="card">
    <h2 style="margin-top:0"><?= esc($krs['student_number'] . ' — ' . $krs['student_name']) ?></h2>
    <p><strong>Periode:</strong> <?= esc($krs['period_code'] . ' — ' . $krs['period_name']) ?> · <strong>Status:</strong> <span class="badge badge-<?= esc($krs['status'], 'attr') ?>"><?= esc($krs['status']) ?></span></p>
</div>
<div class="table-wrap" style="margin-bottom:18px">
    <table class="data-table">
        <thead><tr><th>Kode MK</th><th>Mata Kuliah</th><th>Kelas</th><th class="num">SKS</th></tr></thead>
        <tbody>
        <?php $totalSks = 0; foreach ($items as $item): $totalSks += (int) $item['credit']; ?>
            <tr>
                <td><?= esc($item['course_code']) ?></td>
                <td><?= esc($item['course_name']) ?></td>
                <td><?= esc($item['class_code']) ?></td>
                <td class="num"><?= esc($item['credit']) ?></td>
            </tr>
        <?php endforeach ?>
        </tbody>
        <tfoot><tr><th colspan="3" style="text-align:right;padding:10px 14px">Total SKS</th><th class="num" style="padding:10px 14px"><?= esc($totalSks) ?></th></tr></tfoot>
    </table>
</div>

<?php if ($krs['status'] === 'submitted'): ?>
<div class="portal-grid-2">
    <div class="card">
        <h3 style="margin-top:0">Setujui KRS</h3>
        <form method="post" action="<?= esc(site_url('dosen/krs/' . $krs['id'] . '/review'), 'attr') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="decision" value="approved">
            <button class="btn btn-primary" type="submit">Setujui KRS</button>
        </form>
    </div>
    <div class="card">
        <h3 style="margin-top:0">Tolak KRS untuk Revisi</h3>
        <form method="post" action="<?= esc(site_url('dosen/krs/' . $krs['id'] . '/review'), 'attr') ?>" class="form-grid">
            <?= csrf_field() ?>
            <input type="hidden" name="decision" value="rejected">
            <div class="field"><label for="rejection_reason">Alasan Penolakan</label><input class="control" id="rejection_reason" name="rejection_reason" required></div>
            <div><button class="btn btn-danger" type="submit">Tolak KRS</button></div>
        </form>
    </div>
</div>
<?php endif ?>
<?= $this->endSection() ?>
