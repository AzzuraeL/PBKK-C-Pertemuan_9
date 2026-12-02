<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h1 class="h3 mb-0">Manajemen Produk</h1>
    <a class="btn btn-primary" href="<?= esc(url_to('admin.products.create'), 'attr') ?>">Tambah Produk</a>
</div>
<?php if (! empty($notice)): ?><div class="alert alert-success" role="status"><?= esc($notice) ?></div><?php endif ?>
<?php if (! empty($error)): ?><div class="alert alert-danger" role="alert"><?= esc($error) ?></div><?php endif ?>

<form class="d-flex flex-wrap gap-2 mb-3" method="get" action="<?= esc(url_to('admin.products'), 'attr') ?>">
    <input class="form-control" style="width:220px" name="q" value="<?= esc($search ?? '', 'attr') ?>" placeholder="Cari nama atau slug">
    <select class="form-select" style="width:200px" name="category_id">
        <option value="">Semua Kategori</option>
        <?php foreach ($categories as $c): ?>
            <option value="<?= esc($c['id'], 'attr') ?>" <?= (string) ($categoryId ?? '') === (string) $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
        <?php endforeach ?>
    </select>
    <button class="btn btn-outline-secondary" type="submit">Filter</button>
</form>

<div class="card pk-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Tindakan</th></tr></thead>
            <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td><strong><?= esc($p['name']) ?></strong><div class="small text-muted"><?= esc($p['slug']) ?></div></td>
                    <td><?= esc($p['category_name']) ?></td>
                    <td><?= esc(\App\Libraries\Rupiah::format($p['price'])) ?></td>
                    <td><?= esc($p['stock']) ?></td>
                    <td><span class="badge <?= (int) $p['is_active'] === 1 ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= (int) $p['is_active'] === 1 ? 'Aktif' : 'Nonaktif' ?></span></td>
                    <td>
                        <div class="d-flex gap-2">
                            <a class="btn btn-outline-primary btn-sm" href="<?= esc(url_to('admin.products.edit', $p['id']), 'attr') ?>">Edit</a>
                            <form method="post" action="<?= esc(url_to('admin.products.delete', $p['id']), 'attr') ?>">
                                <?= csrf_field() ?>
                                <button class="btn btn-outline-danger btn-sm" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
