<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>
<?php if ($n = session()->getFlashdata('notice')): ?><div class="alert alert-success" role="status"><?= esc($n) ?></div><?php endif ?>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card pk-card h-100">
            <div class="card-body p-4">
                <h1 class="h3 mb-1">Akun Saya</h1>
                <p class="text-muted mb-3"><?= esc($user['name']) ?> · <?= esc($user['email']) ?></p>
                <p class="mb-3">Item di keranjang saat ini: <strong><?= esc($cartCount) ?></strong></p>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-primary btn-sm" href="<?= esc(url_to('cart'), 'attr') ?>">Buka Keranjang</a>
                    <a class="btn btn-outline-primary btn-sm" href="<?= esc(url_to('orders'), 'attr') ?>">Riwayat Pesanan</a>
                    <a class="btn btn-outline-secondary btn-sm" href="<?= esc(url_to('products'), 'attr') ?>">Jelajahi Katalog</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card pk-card h-100">
            <div class="card-body p-4">
                <h2 class="h5 mb-3">Pesanan Terbaru</h2>
                <?php if ($orders === []): ?>
                    <p class="text-muted mb-0">Belum ada pesanan yang dibuat.</p>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($orders as $order): ?>
                            <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0" href="<?= esc(url_to('orders.detail', $order['order_number']), 'attr') ?>">
                                <div>
                                    <strong><?= esc($order['order_number']) ?></strong>
                                    <div class="small text-muted"><?= esc(\App\Libraries\OrderLifecycle::ORDER_LABELS[$order['status']] ?? $order['status']) ?></div>
                                </div>
                                <span class="fw-bold"><?= esc(\App\Libraries\Rupiah::format($order['total_amount'])) ?></span>
                            </a>
                        <?php endforeach ?>
                    </div>
                <?php endif ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
