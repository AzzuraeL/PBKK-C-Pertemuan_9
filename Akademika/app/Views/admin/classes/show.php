<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card">
    <h2 style="margin-top:0"><?= esc($record['course_code'] . ' — ' . $record['course_name']) ?> (Kelas <?= esc($record['class_code']) ?>)</h2>
    <p><strong>Periode:</strong> <?= esc($record['period_code'] . ' — ' . $record['period_name']) ?></p>
    <p><strong>SKS:</strong> <?= esc($record['credit']) ?> · <strong>Kapasitas:</strong> <?= esc($record['capacity']) ?></p>
    <a class="btn btn-secondary" href="<?= esc(site_url('admin/classes'), 'attr') ?>">Kembali</a>
</div>
<?= $this->endSection() ?>
