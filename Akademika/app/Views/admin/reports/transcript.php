<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<form class="filter-bar no-print" method="get" action="<?= esc(site_url('admin/transcripts'), 'attr') ?>">
    <select class="control" style="width:280px" name="student_id">
        <?php foreach ($students as $st): ?>
            <option value="<?= esc($st['id'], 'attr') ?>" <?= (int) $studentId === (int) $st['id'] ? 'selected' : '' ?>><?= esc($st['student_number'] . ' — ' . $st['full_name']) ?></option>
        <?php endforeach ?>
    </select>
    <button class="btn btn-primary" type="submit">Tampilkan Transkrip</button>
    <button class="btn btn-secondary" type="button" onclick="window.print()">Cetak Transkrip</button>
</form>

<?php if ($selectedStudent !== null): ?>
<div class="card">
    <h2 style="margin:0 0 6px">Transkrip Nilai Akademik</h2>
    <p style="margin:0;color:#64748b"><?= esc($campus['campus_name'] ?? 'Akademika') ?> · <?= esc($selectedStudent['department_name'] ?? '') ?> · <?= esc($selectedStudent['program_name']) ?></p>
    <p style="margin:8px 0 0"><strong>Nama:</strong> <?= esc($selectedStudent['full_name']) ?> · <strong>NIM:</strong> <?= esc($selectedStudent['student_number']) ?></p>
</div>

<div class="table-wrap">
    <table class="data-table">
        <thead><tr><th>No</th><th>Periode</th><th>Kode MK</th><th>Mata Kuliah</th><th class="num">SKS</th><th class="num">Huruf</th><th class="num">Bobot</th><th class="num">Mutu</th></tr></thead>
        <tbody>
        <?php if ($summary['rows'] === []): ?>
            <tr><td colspan="8" style="text-align:center;color:#64748b">Belum ada nilai yang difinalisasi.</td></tr>
        <?php else: ?>
            <?php foreach ($summary['rows'] as $idx => $row): ?>
                <tr>
                    <td><?= $idx + 1 ?></td>
                    <td><?= esc($row['period_code']) ?></td>
                    <td><?= esc($row['course_code']) ?></td>
                    <td><?= esc($row['course_name']) ?></td>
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
                <th colspan="4" style="text-align:right;padding:10px 14px">Total SKS Lulus / Total Mutu</th>
                <th class="num" style="padding:10px 14px"><?= esc($summary['total_sks']) ?></th>
                <th colspan="2" style="text-align:right;padding:10px 14px">IPK Kumulatif</th>
                <th class="num" style="padding:10px 14px"><?= esc(number_format($summary['gpa'], 2)) ?></th>
            </tr>
            <tr>
                <th colspan="6" style="text-align:right;padding:8px 14px">Predikat</th>
                <th colspan="2" style="text-align:right;padding:8px 14px"><?= esc($summary['predicate']) ?></th>
            </tr>
        </tfoot>
    </table>
</div>
<?php endif ?>
<?= $this->endSection() ?>
