<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php if (! empty($success)): ?><div class="alert alert-success" role="status"><?= esc($success) ?></div><?php endif ?>
<?php if (! empty($error)): ?><div class="alert alert-error" role="alert"><?= esc($error) ?></div><?php endif ?>
<div class="table-wrap">
    <table class="data-table">
        <thead><tr><th>Periode</th><th>Kode MK</th><th>Mata Kuliah</th><th>Kelas</th><th class="num">SKS</th><th>Tindakan</th></tr></thead>
        <tbody>
        <?php foreach ($classes as $c): ?>
            <tr>
                <td><?= esc($c['period_code'] . ' — ' . $c['period_name']) ?></td>
                <td><strong><?= esc($c['course_code']) ?></strong></td>
                <td><?= esc($c['course_name']) ?></td>
                <td><?= esc($c['class_code']) ?></td>
                <td class="num"><?= esc($c['credit']) ?></td>
                <td><a class="btn btn-primary btn-sm" href="<?= esc(site_url('dosen/grades/classes/' . $c['id']), 'attr') ?>">Input Nilai</a></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
