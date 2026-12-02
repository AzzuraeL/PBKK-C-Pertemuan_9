<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="table-wrap">
    <table class="data-table">
        <thead><tr><th>NIM</th><th>Nama Mahasiswa</th><th>Periode</th><th>Efektif</th></tr></thead>
        <tbody>
        <?php foreach ($records as $r): ?>
            <tr>
                <td><strong><?= esc($r['student_number']) ?></strong></td>
                <td><?= esc($r['student_name']) ?></td>
                <td><?= esc($r['period_code'] ?? 'Semua Periode') ?></td>
                <td><?= esc($r['effective_from']) ?> s/d <?= esc($r['effective_to'] ?? 'Aktif') ?></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
