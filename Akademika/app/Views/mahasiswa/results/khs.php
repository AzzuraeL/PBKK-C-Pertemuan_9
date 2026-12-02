<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<form class="filter-bar no-print" method="get" action="<?= esc(site_url('mahasiswa/khs'), 'attr') ?>">
    <select class="control" style="width:240px" name="academic_period_id">
        <?php foreach ($periods as $p): ?>
            <option value="<?= esc($p['id'], 'attr') ?>" <?= (int) $periodId === (int) $p['id'] ? 'selected' : '' ?>><?= esc($p['code'] . ' — ' . $p['name']) ?></option>
        <?php endforeach ?>
    </select>
    <button class="btn btn-primary" type="submit">Tampilkan KHS</button>
    <button class="btn btn-secondary" type="button" onclick="window.print()">Cetak KHS</button>
</form>

<div class="card">
    <h2 style="margin:0 0 6px">Kartu Hasil Studi (KHS)</h2>
    <p style="margin:0;color:#64748b"><?= esc($campus['campus_name'] ?? 'Akademika') ?> · <?= esc($student['program_name']) ?></p>
    <p style="margin:8px 0 0"><strong>Mahasiswa:</strong> <?= esc($student['full_name']) ?> (<?= esc($student['student_number']) ?>)</p>
</div>

<div class="table-wrap">
    <table class="data-table">
        <thead><tr><th>No</th><th>Kode MK</th><th>Mata Kuliah</th><th>Kelas</th><th class="num">SKS</th><th class="num">Nilai</th><th class="num">Bobot</th><th class="num">Skor</th></tr></thead>
        <tbody>
        <?php if ($summary['rows'] === []): ?>
            <tr><td colspan="8" style="text-align:center;color:#64748b">Belum ada nilai final pada periode ini.</td></tr>
        <?php else: ?>
            <?php foreach ($summary['rows'] as $i => $row): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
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
<?= $this->endSection() ?>
