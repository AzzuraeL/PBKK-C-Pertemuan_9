<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card">
    <h2 style="margin-top:0"><?= esc($krs['student_number'] . ' — ' . $krs['student_name']) ?></h2>
    <p><strong>Periode:</strong> <?= esc($krs['period_code'] . ' — ' . $krs['period_name']) ?> · <strong>Status:</strong> <span class="badge badge-<?= esc($krs['status'], 'attr') ?>"><?= esc($krs['status']) ?></span></p>
    <p><strong>Dosen Wali:</strong> <?= esc($krs['advisor_name'] ?? '—') ?></p>
    <?php if (! empty($krs['rejection_reason'])): ?><div class="alert alert-error">Alasan ditolak: <?= esc($krs['rejection_reason']) ?></div><?php endif ?>
</div>
<div class="table-wrap">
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
<div style="margin-top:16px"><a class="btn btn-secondary" href="<?= esc(site_url('admin/krs'), 'attr') ?>">Kembali</a></div>
<?= $this->endSection() ?>
