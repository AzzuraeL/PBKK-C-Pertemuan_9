<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php if (! empty($success)): ?><div class="alert alert-success" role="status"><?= esc($success) ?></div><?php endif ?>
<?php if (! empty($error)): ?><div class="alert alert-error" role="alert"><?= esc($error) ?></div><?php endif ?>
<div class="card">
    <h2 style="margin-top:0">KRS <?= esc($krs['period_code'] . ' — ' . $krs['period_name']) ?></h2>
    <p><strong>Status:</strong> <span class="badge badge-<?= esc($krs['status'], 'attr') ?>"><?= esc($krs['status']) ?></span> · <strong>Dosen Wali:</strong> <?= esc($krs['advisor_name'] ?? '—') ?></p>
    <?php if (! empty($krs['rejection_reason'])): ?><div class="alert alert-error">Alasan penolakan: <?= esc($krs['rejection_reason']) ?></div><?php endif ?>
</div>

<?php if ($editable && $classes !== []): ?>
<div class="card">
    <h3 style="margin-top:0">Tambah Kelas ke KRS</h3>
    <form method="post" action="<?= esc(site_url('mahasiswa/krs/' . $krs['id'] . '/items'), 'attr') ?>" class="filter-bar" style="margin-bottom:0">
        <?= csrf_field() ?>
        <select class="control" style="width:380px" name="class_id" required>
            <?php foreach ($classes as $c): ?>
                <option value="<?= esc($c['id'], 'attr') ?>"><?= esc($c['course_code'] . ' — ' . $c['course_name'] . ' (Kelas ' . $c['class_code'] . ', ' . $c['credit'] . ' SKS)') ?></option>
            <?php endforeach ?>
        </select>
        <button class="btn btn-primary" type="submit">Tambah Kelas</button>
    </form>
</div>
<?php endif ?>

<div class="table-wrap" style="margin-bottom:18px">
    <table class="data-table">
        <thead><tr><th>Kode MK</th><th>Mata Kuliah</th><th>Kelas</th><th class="num">SKS</th><?php if ($editable): ?><th>Tindakan</th><?php endif ?></tr></thead>
        <tbody>
        <?php $totalSks = 0; foreach ($items as $item): $totalSks += (int) $item['credit']; ?>
            <tr>
                <td><?= esc($item['course_code']) ?></td>
                <td><?= esc($item['course_name']) ?></td>
                <td><?= esc($item['class_code']) ?></td>
                <td class="num"><?= esc($item['credit']) ?></td>
                <?php if ($editable): ?>
                    <td><form method="post" action="<?= esc(site_url('mahasiswa/krs/' . $krs['id'] . '/items/' . $item['id'] . '/remove'), 'attr') ?>"><?= csrf_field() ?><button class="btn btn-danger btn-sm" type="submit">Hapus</button></form></td>
                <?php endif ?>
            </tr>
        <?php endforeach ?>
        </tbody>
        <tfoot><tr><th colspan="3" style="text-align:right;padding:10px 14px">Total SKS</th><th class="num" style="padding:10px 14px"><?= esc($totalSks) ?></th><?php if ($editable): ?><th></th><?php endif ?></tr></tfoot>
    </table>
</div>

<?php if ($editable): ?>
    <form method="post" action="<?= esc(site_url('mahasiswa/krs/' . $krs['id'] . '/submit'), 'attr') ?>">
        <?= csrf_field() ?>
        <button class="btn btn-primary" type="submit">Ajukan KRS ke Dosen Wali</button>
        <a class="btn btn-secondary" href="<?= esc(site_url('mahasiswa/krs'), 'attr') ?>">Kembali</a>
    </form>
<?php endif ?>
<?= $this->endSection() ?>
