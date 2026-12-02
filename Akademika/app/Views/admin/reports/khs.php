<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<form class="filter-bar no-print" method="get" action="<?= esc(site_url('admin/khs'), 'attr') ?>">
    <select class="control" style="width:260px" name="student_id">
        <?php foreach ($students as $st): ?>
            <option value="<?= esc($st['id'], 'attr') ?>" <?= (int) $studentId === (int) $st['id'] ? 'selected' : '' ?>><?= esc($st['student_number'] . ' — ' . $st['full_name']) ?></option>
        <?php endforeach ?>
    </select>
    <select class="control" style="width:220px" name="academic_period_id">
        <?php foreach ($periods as $p): ?>
            <option value="<?= esc($p['id'], 'attr') ?>" <?= (int) $periodId === (int) $p['id'] ? 'selected' : '' ?>><?= esc($p['code'] . ' — ' . $p['name']) ?></option>
        <?php endforeach ?>
    </select>
    <button class="btn btn-primary" type="submit">Tampilkan KHS</button>
    <button class="btn btn-secondary" type="button" onclick="window.print()">Cetak KHS</button>
</form>

<?php if ($selectedStudent !== null): ?>
<div class="card">
    <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:12px">
        <div>
            <h2 style="margin:0 0 4px">Kartu Hasil Studi (KHS)</h2>
            <div style="color:#64748b"><?= esc($campus['campus_name'] ?? 'Akademika') ?></div>
        </div>
        <div style="text-align:right">
            <strong><?= esc($selectedStudent['full_name']) ?></strong>
            <div style="color:#64748b">NIM: <?= esc($selectedStudent['student_number']) ?> · <?= esc($selectedStudent['program_name']) ?></div>
        </div>
    </div>
</div>

<div class="table-wrap">
    <table class="data-table">
        <thead><tr><th>No</th><th>Kode MK</th><th>Mata Kuliah</th><th>Kelas</th><th class="num">SKS</th><th class="num">Huruf</th><th class="num">Bobot</th><th class="num">Skor</th></tr></thead>
        <tbody>
        <?php if ($summary['rows'] === []): ?>
            <tr><td colspan="8" style="text-align:center;color:#64748b">Belum ada nilai final untuk periode yang dipilih.</td></tr>
        <?php else: ?>
            <?php foreach ($summary['rows'] as $idx => $row): ?>
                <tr>
                    <td><?= $idx + 1 ?></td>
                    <td><?= esc($row['course_code']) ?></td>
                    <td><?= esc($row['course_name']) ?></td>
                    <td><?= esc($row['class_code']) ?></td>
                    <td class="num"><?= esc($row['credit']) ?></td>
                    <td class="num"><strong><?= esc($row['resolved_letter']) ?></strong></td>
                    <td class="num"><?= esc(number_format($row['weight'], 2)) ?></td>
                    <td class="num"><?= esc(number_format($row['quality_points'], 2)) ?></td>
                </tr>
            <?php endforeach ?>
        <?php endif ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" style="text-align:right;padding:10px 14px">Total SKS / Total Skor</th>
                <th class="num" style="padding:10px 14px"><?= esc($summary['total_sks']) ?></th>
                <th colspan="2" style="text-align:right;padding:10px 14px">IPS (Indeks Prestasi Semester)</th>
                <th class="num" style="padding:10px 14px"><?= esc(number_format($summary['gpa'], 2)) ?></th>
            </tr>
        </tfoot>
    </table>
</div>
<?php endif ?>
<?= $this->endSection() ?>
