<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Manajemen Kategori</h1>
    <a class="btn btn-primary" href="<?= esc(url_to('admin.categories.create'), 'attr') ?>">Tambah Kategori</a>
</div>
<?php if (! empty($notice)): ?><div class="alert alert-success" role="status"><?= esc($notice) ?></div><?php endif ?>
<div class="card pk-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Nama Kategori</th><th>Slug</th><th>Produk</th><th>Status</th><th>Tindakan</th></tr></thead>
            <tbody>
            <?php foreach ($categories as $c): ?>
                <tr>
                    <td><strong><?= esc($c['name']) ?></strong></td>
                    <td><?= esc($c['slug']) ?></td>
                    <td><?= esc($c['product_count']) ?></td>
                    <td><span class="badge <?= (int) $c['is_active'] === 1 ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= (int) $c['is_active'] === 1 ? 'Aktif' : 'Nonaktif' ?></span></td>
                    <td>
                        <div class="d-flex gap-2">
                            <a class="btn btn-outline-primary btn-sm" href="<?= esc(url_to('admin.categories.edit', $c['id']), 'attr') ?>">Edit</a>
                            <form method="post" action="<?= esc(url_to('admin.categories.delete', $c['id']), 'attr') ?>"><?= csrf_field() ?><button class="btn btn-outline-danger btn-sm" type="submit">Hapus</button></form>
                        </div>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
