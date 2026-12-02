<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>
<section class="pk-hero mb-4">
    <h1 class="display-6 fw-bold mb-2">Perlengkapan Kerja & Belajar Pilihan</h1>
    <p class="mb-3">Temukan aksesori meja, lampu belajar, alat tulis, dan perlengkapan minum berkualitas di PasarKita.</p>
    <form class="d-flex gap-2 flex-wrap" style="max-width:520px" method="get" action="<?= esc(url_to('products'), 'attr') ?>">
        <input class="form-control flex-grow-1" type="search" name="q" placeholder="Cari produk..." aria-label="Cari produk">
        <button class="btn btn-light fw-semibold" type="submit">Cari Produk</button>
    </form>
</section>

<section class="mb-4">
    <h2 class="h5 mb-3">Kategori Populer</h2>
    <div class="d-flex flex-wrap gap-2">
        <?php foreach ($categories as $cat): ?>
            <a class="btn btn-outline-primary btn-sm" href="<?= esc(url_to('products') . '?category=' . urlencode($cat['slug']), 'attr') ?>"><?= esc($cat['name']) ?></a>
        <?php endforeach ?>
    </div>
</section>

<section>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 mb-0">Produk Terbaru</h2>
        <a href="<?= esc(url_to('products'), 'attr') ?>">Lihat semua produk</a>
    </div>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
        <?php foreach ($products as $p): ?>
            <div class="col">
                <article class="card h-100 pk-card">
                    <img class="pk-card-img" src="<?= esc(url_to('products.image', $p['slug']), 'attr') ?>" alt="<?= esc($p['name'], 'attr') ?>">
                    <div class="card-body d-flex flex-column">
                        <small class="text-muted text-uppercase fw-semibold"><?= esc($p['category_name']) ?></small>
                        <h3 class="h6 card-title mt-1 mb-2">
                            <a class="stretched-link text-decoration-none text-reset" href="<?= esc(url_to('products.detail', $p['slug']), 'attr') ?>"><?= esc($p['name']) ?></a>
                        </h3>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <span class="pk-price"><?= esc(\App\Libraries\Rupiah::format($p['price'])) ?></span>
                            <small class="text-muted">Stok: <?= esc($p['stock']) ?></small>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach ?>
    </div>
</section>
<?= $this->endSection() ?>
