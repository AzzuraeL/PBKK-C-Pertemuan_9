<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card">
    <h2 style="margin-top:0">Selamat datang, <?= esc($student['full_name']) ?></h2>
    <p style="margin-bottom:0;color:#64748b">NIM: <?= esc($student['student_number']) ?> · Program Studi: <?= esc($student['program_name']) ?></p>
</div>
<div class="stat-grid">
    <div class="stat-box"><div class="label">Total KRS</div><div class="value"><?= esc($krsCount) ?></div></div>
    <div class="stat-box"><div class="label">Menunggu Review</div><div class="value"><?= esc($pendingKrs) ?></div></div>
    <div class="stat-box"><div class="label">SKS Lulus</div><div class="value"><?= esc($summary['total_sks']) ?></div></div>
    <div class="stat-box"><div class="label">IPK Kumulatif</div><div class="value"><?= esc(number_format($summary['gpa'], 2)) ?></div></div>
</div>
<div style="display:flex;gap:10px;flex-wrap:wrap">
    <a class="btn btn-primary" href="<?= esc(site_url('mahasiswa/krs'), 'attr') ?>">Kelola KRS</a>
    <a class="btn btn-secondary" href="<?= esc(site_url('mahasiswa/khs'), 'attr') ?>">Lihat KHS</a>
    <a class="btn btn-secondary" href="<?= esc(site_url('mahasiswa/transcript'), 'attr') ?>">Transkrip Nilai</a>
</div>
<?= $this->endSection() ?>
