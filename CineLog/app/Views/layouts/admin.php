<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Admin') ?> | CineLog</title>
    <link rel="stylesheet" href="<?= esc(base_url('assets/sb-admin/styles.css'), 'attr') ?>">
    <link rel="stylesheet" href="<?= esc(base_url('assets/cinelog.css'), 'attr') ?>">
    <script defer src="<?= esc(base_url('assets/sb-admin/scripts.js'), 'attr') ?>"></script>
    <script defer src="<?= esc(base_url('assets/cinelog.js'), 'attr') ?>"></script>
</head>
<body class="sb-nav-fixed cinelog-admin">
<a class="visually-hidden-focusable skip-link" href="#main">Lewati ke konten</a>
<nav class="sb-topnav navbar navbar-expand navbar-dark" aria-label="Navigasi atas">
    <a class="navbar-brand cinelog-brand ps-3" href="<?= esc(url_to('admin.dashboard'), 'attr') ?>">Cine<span>Log</span></a>
    <button class="btn btn-sm btn-outline-light" id="sidebarToggle" type="button" aria-controls="layoutSidenav_nav" aria-label="Tampilkan atau sembunyikan menu" data-sidebar-toggle>☰</button>
    <a class="catalog-shortcut ms-auto" href="<?= esc(url_to('films'), 'attr') ?>">Katalog publik <span aria-hidden="true">↗</span></a>
    <form class="me-3" action="<?= esc(url_to('logout'), 'attr') ?>" method="post">
        <?= csrf_field() ?>
        <button class="btn btn-sm btn-outline-light" type="submit">Keluar</button>
    </form>
</nav>
<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <nav class="sb-sidenav accordion sb-sidenav-light" aria-label="Navigasi admin">
            <div class="sb-sidenav-menu"><div class="nav">
                <div class="sb-sidenav-menu-heading">Kurasi & Arsip</div>
                <a class="nav-link<?= ($active ?? '') === 'dashboard' ? ' active' : '' ?>" href="<?= esc(url_to('admin.dashboard'), 'attr') ?>" <?= ($active ?? '') === 'dashboard' ? 'aria-current="page"' : '' ?>>Dasbor</a>
                <a class="nav-link<?= ($active ?? '') === 'manage' ? ' active' : '' ?>" href="<?= esc(url_to('admin.films'), 'attr') ?>" <?= ($active ?? '') === 'manage' ? 'aria-current="page"' : '' ?>>Daftar film</a>
            </div></div>
            <div class="sb-sidenav-footer"><small>Admin</small><div><?= esc(service('account')->current()['name']) ?></div></div>
        </nav>
    </div>
    <div id="layoutSidenav_content">
        <main class="admin-main" id="main">
            <?php if ($notice = session()->getFlashdata('notice')): ?><div class="alert alert-success" role="status"><?= esc($notice) ?></div><?php endif ?>
            <?php if ($failure = session()->getFlashdata('error')): ?><div class="alert alert-danger" role="alert"><?= esc($failure) ?></div><?php endif ?>
            <?= $this->renderSection('content') ?>
        </main>
        <footer class="admin-footer">CineLog <span>·</span> Latihan 1 PBKK</footer>
    </div>
</div>
</body>
</html>
