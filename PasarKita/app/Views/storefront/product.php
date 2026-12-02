<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>
<?php $user = service('account')->current(); ?>
<a class="d-inline-block mb-3" href="<?= esc(url_to('products'), 'attr') ?>">← Kembali ke katalog</a>
<?php if (! empty($error)): ?><div class="alert alert-danger" role="alert"><?= esc($error) ?></div><?php endif ?>

<div class="card pk-card">
    <div class="row g-0">
        <div class="col-md-5 bg-light d-flex align-items-center justify-content-center p-4">
            <img class="img-fluid rounded" style="max-height:320px;object-fit:contain" src="<?= esc(url_to('products.image', $product['slug']), 'attr') ?>" alt="<?= esc($product['name'], 'attr') ?>">
        </div>
        <div class="col-md-7 p-4 p-lg-5">
            <p class="text-uppercase small fw-bold text-muted mb-1"><?= esc($product['category_name']) ?></p>
            <h1 class="h2 mb-2"><?= esc($product['name']) ?></h1>
            <p class="pk-price fs-4 mb-3"><?= esc(\App\Libraries\Rupiah::format($product['price'])) ?></p>
            <p class="mb-3">Ketersediaan: <strong><?= (int) $product['stock'] > 0 ? esc($product['stock']) . ' unit tersedia' : 'Stok habis' ?></strong></p>
            <p class="text-muted mb-4"><?= nl2br(esc($product['description'])) ?></p>

            <?php if ($user === null): ?>
                <a class="btn btn-primary" href="<?= esc(url_to('login'), 'attr') ?>">Masuk untuk Belanja</a>
            <?php elseif ($user['role'] === 'customer' && (int) $product['stock'] > 0): ?>
                <form class="d-flex gap-2 align-items-center" method="post" action="<?= esc(url_to('cart.items.add'), 'attr') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="product_id" value="<?= esc($product['id'], 'attr') ?>">
                    <input class="form-control" style="width:95px" type="number" name="quantity" min="1" max="<?= esc($product['stock'], 'attr') ?>" value="1" aria-label="Jumlah">
                    <button class="btn btn-primary" type="submit">Tambah ke Keranjang</button>
                </form>
            <?php elseif ($user['role'] === 'customer'): ?>
                <span class="badge text-bg-secondary">Stok sedang habis</span>
            <?php endif ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
