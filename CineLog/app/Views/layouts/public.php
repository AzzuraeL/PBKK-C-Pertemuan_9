<?php $user = service('account')->current(); ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'CineLog') ?> | CineLog</title>
    <link rel="stylesheet" href="<?= esc(base_url('assets/sb-admin/styles.css'), 'attr') ?>">
    <link rel="stylesheet" href="<?= esc(base_url('assets/cinelog.css'), 'attr') ?>">
</head>
<body class="cinelog-public">
<a class="visually-hidden-focusable skip-link" href="#main">Lewati ke konten</a>
<header class="public-header">
    <nav class="container public-nav" aria-label="Navigasi utama">
        <a class="cinelog-brand" href="<?= esc(url_to('home'), 'attr') ?>">Cine<span>Log</span></a>
        <div class="public-links">
            <a href="<?= esc(url_to('films'), 'attr') ?>" <?= ($active ?? '') === 'films' ? 'aria-current="page"' : '' ?>>Katalog</a>
            <?php if ($user === null): ?>
                <a class="btn btn-outline-primary btn-sm" href="<?= esc(url_to('login'), 'attr') ?>">Masuk</a>
            <?php else: ?>
                <a href="<?= esc(url_to(service('account')->destination($user)), 'attr') ?>"><?= $user['role'] === 'admin' ? 'Dasbor' : 'Akun' ?></a>
                <form action="<?= esc(url_to('logout'), 'attr') ?>" method="post">
                    <?= csrf_field() ?>
                    <button class="btn btn-outline-primary btn-sm" type="submit">Keluar</button>
                </form>
            <?php endif ?>
        </div>
    </nav>
</header>
<main id="main" class="container public-main"><?= $this->renderSection('content') ?></main>
<footer class="public-footer"><div class="container">CineLog <span>·</span> Latihan 1 PBKK</div></footer>
</body>
</html>
