<?php $user = service('account')->current(); ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'PasarKita') ?> | PasarKita</title>
    <link rel="stylesheet" href="<?= esc(base_url('assets/css/bootstrap-5.3.9.min.css'), 'attr') ?>">
    <link rel="stylesheet" href="<?= esc(base_url('assets/css/pasarkita.css'), 'attr') ?>">
    <script defer src="<?= esc(base_url('assets/js/pasarkita.js'), 'attr') ?>"></script>
</head>
<body>
<header class="pk-header">
    <nav class="navbar navbar-expand-md container py-2" aria-label="Navigasi PasarKita">
        <a class="pk-brand" href="<?= esc(url_to('home'), 'attr') ?>">Pasar<span>Kita</span></a>
        <button class="btn btn-outline-secondary btn-sm d-md-none" type="button" data-pk-menu-toggle aria-expanded="false" aria-controls="pk-nav-menu">Menu</button>
        <div class="collapse navbar-collapse justify-content-end" id="pk-nav-menu">
            <ul class="navbar-nav align-items-md-center gap-md-2 mt-2 mt-md-0">
                <li class="nav-item"><a class="nav-link fw-semibold" href="<?= esc(url_to('products'), 'attr') ?>">Produk</a></li>
                <?php if ($user === null): ?>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="<?= esc(url_to('register'), 'attr') ?>">Daftar</a></li>
                    <li class="nav-item"><a class="btn btn-primary btn-sm" href="<?= esc(url_to('login'), 'attr') ?>">Masuk</a></li>
                <?php elseif ($user['role'] === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="<?= esc(url_to('admin.dashboard'), 'attr') ?>">Dasbor Admin</a></li>
                    <li class="nav-item">
                        <form method="post" action="<?= esc(url_to('logout'), 'attr') ?>"><?= csrf_field() ?><button class="btn btn-outline-secondary btn-sm" type="submit">Keluar</button></form>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="<?= esc(url_to('cart'), 'attr') ?>">Keranjang</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="<?= esc(url_to('orders'), 'attr') ?>">Pesanan</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="<?= esc(url_to('customer.dashboard'), 'attr') ?>">Akun Saya</a></li>
                    <li class="nav-item">
                        <form method="post" action="<?= esc(url_to('logout'), 'attr') ?>"><?= csrf_field() ?><button class="btn btn-outline-secondary btn-sm" type="submit">Keluar</button></form>
                    </li>
                <?php endif ?>
            </ul>
        </div>
    </nav>
</header>
<main class="pk-main container">
    <?php if (isset($activeAdmin)): ?>
        <nav class="pk-admin-nav no-print" aria-label="Navigasi Admin">
            <a class="<?= $activeAdmin === 'dashboard' ? 'active' : '' ?>" href="<?= esc(url_to('admin.dashboard'), 'attr') ?>">Dashboard</a>
            <a class="<?= $activeAdmin === 'products' ? 'active' : '' ?>" href="<?= esc(url_to('admin.products'), 'attr') ?>">Produk</a>
            <a class="<?= $activeAdmin === 'categories' ? 'active' : '' ?>" href="<?= esc(url_to('admin.categories'), 'attr') ?>">Kategori</a>
            <a class="<?= $activeAdmin === 'orders' ? 'active' : '' ?>" href="<?= esc(url_to('admin.orders'), 'attr') ?>">Invoice & Pesanan</a>
            <a class="<?= $activeAdmin === 'inventory' ? 'active' : '' ?>" href="<?= esc(url_to('admin.inventory'), 'attr') ?>">Inventaris Stok</a>
            <a class="<?= $activeAdmin === 'analytics' ? 'active' : '' ?>" href="<?= esc(url_to('admin.analytics'), 'attr') ?>">Analitik</a>
            <a class="ms-auto" href="<?= esc(url_to('products'), 'attr') ?>">Lihat Toko ↗</a>
        </nav>
    <?php endif ?>
    <?= $this->renderSection('content') ?>
</main>
<footer class="pk-footer"><div class="container">PasarKita <span>·</span> Toko Online CodeIgniter 4 (Pembayaran & Pengiriman Simulasi)</div></footer>
</body>
</html>
