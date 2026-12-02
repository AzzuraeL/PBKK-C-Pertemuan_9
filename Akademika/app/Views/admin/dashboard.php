<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card">
    <strong>Periode Akademik Aktif:</strong>
    <?= $activePeriod ? esc($activePeriod['code'] . ' — ' . $activePeriod['name']) : 'Belum ada periode aktif' ?>
</div>

<div class="stat-grid">
    <div class="stat-box"><div class="label">Jurusan</div><div class="value"><?= esc($counts['departments']) ?></div></div>
    <div class="stat-box"><div class="label">Program Studi</div><div class="value"><?= esc($counts['study_programs']) ?></div></div>
    <div class="stat-box"><div class="label">Mata Kuliah</div><div class="value"><?= esc($counts['courses']) ?></div></div>
    <div class="stat-box"><div class="label">Mahasiswa</div><div class="value"><?= esc($counts['students']) ?></div></div>
    <div class="stat-box"><div class="label">Dosen</div><div class="value"><?= esc($counts['lecturers']) ?></div></div>
    <div class="stat-box"><div class="label">Kelas Aktif</div><div class="value"><?= esc($counts['classes']) ?></div></div>
    <div class="stat-box"><div class="label">Total Users</div><div class="value"><?= esc($counts['users']) ?></div></div>
    <div class="stat-box"><div class="label">KRS Menunggu</div><div class="value"><?= esc($counts['pending_krs']) ?></div></div>
    <div class="stat-box"><div class="label">Nilai Diajukan</div><div class="value"><?= esc($counts['submitted_grades']) ?></div></div>
    <div class="stat-box"><div class="label">Pesan Baru</div><div class="value"><?= esc($counts['unread_messages']) ?></div></div>
</div>

<div class="card">
    <h2 style="margin-top:0">Pintasan Pengelolaan</h2>
    <div style="display:flex;gap:10px;flex-wrap:wrap">
        <a class="btn btn-primary" href="<?= esc(site_url('admin/departments'), 'attr') ?>">Kelola Jurusan</a>
        <a class="btn btn-secondary" href="<?= esc(site_url('admin/study-programs'), 'attr') ?>">Program Studi</a>
        <a class="btn btn-secondary" href="<?= esc(site_url('admin/students'), 'attr') ?>">Data Mahasiswa</a>
        <a class="btn btn-secondary" href="<?= esc(site_url('admin/grades'), 'attr') ?>">Finalisasi Nilai</a>
        <a class="btn btn-secondary" href="<?= esc(site_url('admin/khs'), 'attr') ?>">Laporan KHS</a>
        <a class="btn btn-secondary" href="<?= esc(site_url('admin/transcripts'), 'attr') ?>">Transkrip IPK</a>
        <a class="btn btn-secondary" href="<?= esc(site_url('admin/users'), 'attr') ?>">Manajemen Users</a>
        <a class="btn btn-secondary" href="<?= esc(site_url('admin/contact-messages'), 'attr') ?>">Kotak Masuk</a>
    </div>
</div>
<?= $this->endSection() ?>
