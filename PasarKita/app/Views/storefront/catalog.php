<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <h1 class="h2 mb-1">Katalog Produk</h1>
        <p class="text-muted mb-0">Telusuri produk, saring berdasarkan kategori, dan urutkan sesuai kebutuhan.</p>
    </div>
    <form class="d-flex flex-wrap gap-2" method="get" action="<?= esc(url_to('products'), 'attr') ?>">
        <input class="form-control" style="width:200px" type="search" name="q" value="<?= esc($query, 'attr') ?>" placeholder="Cari nama produk">
        <select class="form-select" style="width:180px" name="category">
            <option value="">Semua Kategori</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= esc($c['slug'], 'attr') ?>" <?= $catSlug === $c['slug'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
            <?php endforeach ?>
        </select>
        <select class="form-select" style="width:170px" name="sort">
            <option value="">Terbaru</option>
            <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Harga Terendah</option>
            <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Harga Tertinggi</option>
            <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Nama A–Z</option>
        </select>
        <button class="btn btn-primary" type="submit">Terapkan</button>
    </form>
</div>

<?php if ($products === []): ?>
    <div class="alert alert-light border">Tidak ada produk yang cocok dengan filter ini.</div>
<?php else: ?>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php foreach ($products as $p): ?>
            <div class="col">
                <article class="card h-100 pk-card">
                    <img class="pk-card-img" src="<?= esc(url_to('products.image', $p['slug']), 'attr') ?>" alt="<?= esc($p['name'], 'attr') ?>">
                    <div class="card-body d-flex flex-column">
                        <small class="text-muted text-uppercase fw-semibold"><?= esc($p['category_name']) ?></small>
                        <h2 class="h5 card-title mt-1 mb-2">
                            <a class="stretched-link text-decoration-none text-reset" href="<?= esc(url_to('products.detail', $p['slug']), 'attr') ?>"><?= esc($p['name']) ?></a>
                        </h2>
                        <p class="small text-muted mb-3"><?= esc(mb_substr($p['description'], 0, 90)) ?>...</p>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <span class="pk-price"><?= esc(\App\Libraries\Rupiah::format($p['price'])) ?></span>
                            <span class="badge <?= (int) $p['stock'] > 0 ? 'text-bg-success' : 'text-bg-secondary' ?>">
                                <?= (int) $p['stock'] > 0 ? 'Stok ' . esc($p['stock']) : 'Stok habis' ?>
                            </span>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach ?>
    </div>
    <?= $pager->links('default', 'bootstrap') ?>
<?php endif ?>
<?= $this->endSection() ?>
