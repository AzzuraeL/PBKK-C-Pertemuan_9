<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-3">Checkout & Alamat Pengiriman</h1>
<?php if (! empty($error)): ?><div class="alert alert-danger" role="alert"><?= esc($error) ?></div><?php endif ?>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card pk-card p-4">
            <h2 class="h5 mb-3">Data Penerima</h2>
            <form method="post" action="<?= esc(url_to('checkout.submit'), 'attr') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="checkout_token" value="<?= esc($checkoutToken, 'attr') ?>">
                <input type="hidden" name="cart_revision" value="<?= esc($summary['revision'], 'attr') ?>">
                <div class="mb-3">
                    <label class="form-label" for="shipping_name">Nama Penerima</label>
                    <input class="form-control" id="shipping_name" name="shipping_name" value="<?= esc($user['name'], 'attr') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="shipping_phone">Nomor Telepon</label>
                    <input class="form-control" id="shipping_phone" name="shipping_phone" placeholder="08123456789" required>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="shipping_address">Alamat Lengkap Pengiriman</label>
                    <textarea class="form-control" id="shipping_address" name="shipping_address" rows="3" required></textarea>
                </div>
                <button class="btn btn-primary btn-lg" type="submit">Buat Pesanan & Invoice</button>
            </form>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card pk-card p-4">
            <h2 class="h5 mb-3">Ringkasan Pesanan</h2>
            <ul class="list-group list-group-flush mb-3">
                <?php foreach ($summary['items'] as $item): ?>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span><?= esc($item['name']) ?> × <?= esc($item['quantity']) ?></span>
                        <strong><?= esc(\App\Libraries\Rupiah::formatMinor($item['line_minor'])) ?></strong>
                    </li>
                <?php endforeach ?>
            </ul>
            <div class="d-flex justify-content-between fs-5 fw-bold">
                <span>Total</span>
                <span class="pk-price"><?= esc(\App\Libraries\Rupiah::formatMinor($summary['subtotal'])) ?></span>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
