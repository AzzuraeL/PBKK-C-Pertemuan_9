<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<div class="catalog-heading page-heading">
    <div>
        <h1>Katalog film</h1>
        <p>Telusuri film berdasarkan judul, sutradara, atau genre.</p>
    </div>
    <form class="catalog-search" action="<?= esc(url_to('films'), 'attr') ?>" method="get">
        <div class="input-group">
            <select class="form-select" name="genre" aria-label="Filter genre">
                <option value="">Semua genre</option>
                <?php foreach ($genres as $item): ?>
                    <option value="<?= esc($item, 'attr') ?>" <?= $genre === $item ? 'selected' : '' ?>><?= esc($item) ?></option>
                <?php endforeach ?>
            </select>
            <input class="form-control" id="q" type="search" name="q" value="<?= esc($query, 'attr') ?>" placeholder="Cari judul atau sutradara" aria-label="Cari judul atau sutradara">
            <button class="btn btn-primary" type="submit">Cari</button>
        </div>
    </form>
</div>

<?php if ($query !== '' || $genre !== ''): ?>
    <p class="search-results mb-3">
        Filter aktif:
        <?php if ($query !== ''): ?>kata kunci “<?= esc($query) ?>”<?php endif ?>
        <?php if ($genre !== ''): ?> genre “<?= esc($genre) ?>”<?php endif ?>
        · <a href="<?= esc(url_to('films'), 'attr') ?>">Tampilkan semua</a>
    </p>
<?php endif ?>

<?php if ($films): ?>
    <?= view('partials/film-cards', ['films' => $films]) ?>
    <?= $pager->links('default', 'bootstrap') ?>
<?php else: ?>
    <p class="text-muted">Tidak ada film yang cocok.</p>
<?php endif ?>
<?= $this->endSection() ?>
