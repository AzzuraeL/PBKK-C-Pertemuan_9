<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>
<?php $editing = isset($category['id']); ?>
<h1 class="h3 mb-3"><?= $editing ? 'Edit Kategori' : 'Tambah Kategori' ?></h1>
<div class="card pk-card p-4" style="max-width:520px">
    <form method="post" action="<?= esc($editing ? url_to('admin.categories.update', $category['id']) : url_to('admin.categories.store'), 'attr') ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label" for="name">Nama Kategori</label>
            <input class="form-control" id="name" name="name" value="<?= esc($category['name'] ?? '', 'attr') ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="slug">Slug URL (opsional)</label>
            <input class="form-control" id="slug" name="slug" value="<?= esc($category['slug'] ?? '', 'attr') ?>">
        </div>
        <div class="mb-4">
            <label class="form-label" for="is_active">Status</label>
            <select class="form-select" id="is_active" name="is_active">
                <option value="1" <?= (int) ($category['is_active'] ?? 1) === 1 ? 'selected' : '' ?>>Aktif</option>
                <option value="0" <?= isset($category['is_active']) && (int) $category['is_active'] === 0 ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn btn-outline-secondary" href="<?= esc(url_to('admin.categories'), 'attr') ?>">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
