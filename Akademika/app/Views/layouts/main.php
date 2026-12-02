<?php
$auth = service('session')->get('auth');
$email = is_array($auth) ? (string) ($auth['email'] ?? '') : '';
$role = is_array($auth) ? (string) ($auth['role'] ?? '') : '';
$activeNav = $activeNav ?? '';

$navGroups = match ($role) {
    'dosen' => [
        'Menu Dosen' => [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'url' => site_url('dosen/dashboard')],
            ['key' => 'advisees',  'label' => 'Mahasiswa Bimbingan', 'url' => site_url('dosen/advisees')],
            ['key' => 'krs',       'label' => 'Persetujuan KRS', 'url' => site_url('dosen/krs')],
            ['key' => 'classes',   'label' => 'Kelas Diampu', 'url' => site_url('dosen/classes')],
            ['key' => 'grades',    'label' => 'Input Nilai', 'url' => site_url('dosen/grades')],
            ['key' => 'settings',  'label' => 'Pengaturan Akun', 'url' => site_url('settings')],
        ],
    ],
    'mahasiswa' => [
        'Menu Mahasiswa' => [
            ['key' => 'dashboard',  'label' => 'Dashboard', 'url' => site_url('mahasiswa/dashboard')],
            ['key' => 'krs',        'label' => 'Kartu Rencana Studi (KRS)', 'url' => site_url('mahasiswa/krs')],
            ['key' => 'khs',        'label' => 'Kartu Hasil Studi (KHS)', 'url' => site_url('mahasiswa/khs')],
            ['key' => 'transcript', 'label' => 'Transkrip Nilai (IPK)', 'url' => site_url('mahasiswa/transcript')],
            ['key' => 'settings',   'label' => 'Pengaturan Akun', 'url' => site_url('settings')],
        ],
    ],
    default => [
        'Utama' => [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'url' => site_url('admin/dashboard')],
        ],
        'Master Data' => [
            ['key' => 'departments', 'label' => 'Jurusan', 'url' => site_url('admin/departments')],
            ['key' => 'programs',    'label' => 'Program Studi', 'url' => site_url('admin/study-programs')],
            ['key' => 'periods',     'label' => 'Tahun Akademik', 'url' => site_url('admin/academic-periods')],
            ['key' => 'courses',     'label' => 'Mata Kuliah', 'url' => site_url('admin/courses')],
        ],
        'Akademik & Penugasan' => [
            ['key' => 'students',        'label' => 'Mahasiswa', 'url' => site_url('admin/students')],
            ['key' => 'lecturers',       'label' => 'Dosen', 'url' => site_url('admin/lecturers')],
            ['key' => 'classes',         'label' => 'Kelas Perkuliahan', 'url' => site_url('admin/classes')],
            ['key' => 'class_lecturers', 'label' => 'Dosen Pengampu', 'url' => site_url('admin/class-lecturers')],
            ['key' => 'advisors',        'label' => 'Dosen Wali', 'url' => site_url('admin/advisors')],
            ['key' => 'krs',             'label' => 'Monitoring KRS', 'url' => site_url('admin/krs')],
            ['key' => 'grades',          'label' => 'Finalisasi Nilai', 'url' => site_url('admin/grades')],
            ['key' => 'khs',             'label' => 'Kartu Hasil Studi (KHS)', 'url' => site_url('admin/khs')],
            ['key' => 'transcripts',     'label' => 'Transkrip Nilai (IPK)', 'url' => site_url('admin/transcripts')],
        ],
        'Portal & Pengguna' => [
            ['key' => 'users',            'label' => 'Manajemen Users', 'url' => site_url('admin/users')],
            ['key' => 'campus_identity',  'label' => 'Identitas Kampus', 'url' => site_url('admin/campus-identity')],
            ['key' => 'campus_about',     'label' => 'Tentang Kampus', 'url' => site_url('admin/campus-about')],
            ['key' => 'campus_info',      'label' => 'Informasi Kampus', 'url' => site_url('admin/campus-info')],
            ['key' => 'contact_messages', 'label' => 'Hubungi Kami', 'url' => site_url('admin/contact-messages')],
            ['key' => 'settings',         'label' => 'Pengaturan Akun', 'url' => site_url('settings')],
        ],
    ],
};
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Akademika') ?> - Akademika</title>
    <link rel="stylesheet" href="<?= esc(base_url('assets/css/akademika.css'), 'attr') ?>">
    <script src="<?= esc(base_url('assets/js/akademika.js'), 'attr') ?>" defer></script>
</head>
<body>
<button class="sidebar-scrim" type="button" data-nav-close aria-label="Tutup menu"></button>
<div class="app-shell">
    <aside class="sidebar" id="sidebar" aria-label="Menu utama">
        <a class="sidebar-brand" href="<?= esc(site_url($role . '/dashboard'), 'attr') ?>">
            <span class="brand-badge">A</span>
            <span class="brand-text">
                <strong>Akademika</strong>
                <small>SIAKAD Terpadu</small>
            </span>
        </a>
        <?php foreach ($navGroups as $groupLabel => $items): ?>
            <div class="nav-group"><?= esc($groupLabel) ?></div>
            <nav class="sidebar-nav">
                <?php foreach ($items as $item): ?>
                    <a class="nav-item<?= $activeNav === $item['key'] ? ' is-active' : '' ?>" href="<?= esc($item['url'], 'attr') ?>">
                        <?= esc($item['label']) ?>
                    </a>
                <?php endforeach ?>
            </nav>
        <?php endforeach ?>
    </aside>

    <div class="app-main">
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle" type="button" data-nav-toggle aria-expanded="false" aria-controls="sidebar">☰</button>
                <div>
                    <div class="breadcrumb">Akademika / <?= esc($sectionLabel ?? 'SIAKAD') ?></div>
                    <h1><?= esc($title ?? 'Dashboard') ?></h1>
                </div>
            </div>
            <div class="topbar-right">
                <a class="btn btn-secondary btn-sm no-print" href="<?= esc(site_url('/'), 'attr') ?>">Portal Kampus</a>
                <div class="user-pill">
                    <strong><?= esc($email) ?></strong>
                    <small><?= esc(ucfirst($role)) ?></small>
                </div>
                <form method="post" action="<?= esc(site_url('logout'), 'attr') ?>" class="no-print">
                    <?= csrf_field() ?>
                    <button class="btn btn-secondary btn-sm" type="submit">Keluar</button>
                </form>
            </div>
        </header>
        <main class="main-content">
            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>
</body>
</html>
