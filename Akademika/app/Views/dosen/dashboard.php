<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card">
    <h2 style="margin-top:0">Selamat datang, <?= esc($lecturer['full_name']) ?></h2>
    <p style="margin-bottom:0;color:#64748b">NIP/NIDN: <?= esc($lecturer['lecturer_number']) ?></p>
</div>
<div class="stat-grid">
    <div class="stat-box"><div class="label">Mahasiswa Bimbingan</div><div class="value"><?= esc($adviseeCount) ?></div></div>
    <div class="stat-box"><div class="label">KRS Menunggu Review</div><div class="value"><?= esc($pendingKrsCount) ?></div></div>
    <div class="stat-box"><div class="label">Kelas Diampu</div><div class="value"><?= esc($taughtCount) ?></div></div>
</div>
<div style="display:flex;gap:10px;flex-wrap:wrap">
    <a class="btn btn-primary" href="<?= esc(site_url('dosen/krs'), 'attr') ?>">Tinjau Antrean KRS</a>
    <a class="btn btn-secondary" href="<?= esc(site_url('dosen/grades'), 'attr') ?>">Input Nilai Kelas</a>
</div>
<?= $this->endSection() ?>
