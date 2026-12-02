<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>
<?php $editing = isset($product['id']); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0"><?= $editing ? 'Edit Produk' : 'Tambah Produk' ?></h1>
    <a class="btn btn-outline-secondary btn-sm" href="<?= esc(url_to('admin.products'), 'attr') ?>">Kembali</a>
</div>

<div class="card pk-card p-4" style="max-width:780px">
    <form method="post" action="<?= esc($editing ? url_to('admin.products.update', $product['id']) : url_to('admin.products.store'), 'attr') ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label" for="category_id">Kategori</label>
            <select class="form-select" id="category_id" name="category_id" required>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= esc($c['id'], 'attr') ?>" <?= (string) ($product['category_id'] ?? '') === (string) $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label" for="name">Nama Produk</label>
                <input class="form-control<?= isset($errors['name']) ? ' is-invalid' : '' ?>" id="name" name="name" value="<?= esc($product['name'] ?? '', 'attr') ?>" required>
                <?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?= esc($errors['name']) ?></div><?php endif ?>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="slug">Slug URL (opsional)</label>
                <input class="form-control<?= isset($errors['slug']) ? ' is-invalid' : '' ?>" id="slug" name="slug" value="<?= esc($product['slug'] ?? '', 'attr') ?>">
                <?php if (isset($errors['slug'])): ?><div class="invalid-feedback"><?= esc($errors['slug']) ?></div><?php endif ?>
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label" for="price">Harga (Rp)</label>
                <input class="form-control<?= isset($errors['price']) ? ' is-invalid' : '' ?>" id="price" type="number" step="0.01" min="1" name="price" value="<?= esc($product['price'] ?? '50000', 'attr') ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="stock">Stok</label>
                <input class="form-control<?= isset($errors['stock']) ? ' is-invalid' : '' ?>" id="stock" type="number" min="0" name="stock" value="<?= esc($product['stock'] ?? '10', 'attr') ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="is_active">Status Katalog</label>
                <select class="form-select" id="is_active" name="is_active">
                    <option value="1" <?= (int) ($product['is_active'] ?? 1) === 1 ? 'selected' : '' ?>>Aktif</option>
                    <option value="0" <?= isset($product['is_active']) && (int) $product['is_active'] === 0 ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label" for="description">Deskripsi Produk</label>
            <textarea class="form-control<?= isset($errors['description']) ? ' is-invalid' : '' ?>" id="description" name="description" rows="4" required><?= esc($product['description'] ?? '') ?></textarea>
        </div>
        <div class="mb-4">
            <label class="form-label" for="image">Gambar Produk (JPG, PNG, WebP maks 2 MB)</label>
            <input class="form-control<?= isset($errors['image']) ? ' is-invalid' : '' ?>" id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp">
            <?php if (isset($errors['image'])): ?><div class="invalid-feedback"><?= esc($errors['image']) ?></div><?php endif ?>
        </div>
        <button class="btn btn-primary" type="submit"><?= $editing ? 'Simpan Perubahan' : 'Simpan Produk' ?></button>
    </form>
</div>
<?= $this->endSection() ?>
