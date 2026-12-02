<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $editing = isset($record['id']); ?>
<div class="card">
    <form method="post" action="<?= esc($editing ? site_url('admin/campus-info/' . $record['id']) : site_url('admin/campus-info'), 'attr') ?>" class="form-grid">
        <?= csrf_field() ?>
        <div class="field"><label for="title">Judul Informasi</label><input class="control" id="title" name="title" value="<?= esc($record['title'] ?? '', 'attr') ?>" required></div>
        <div class="field"><label for="category">Kategori</label><input class="control" id="category" name="category" value="<?= esc($record['category'] ?? 'Akademik', 'attr') ?>" required></div>
        <div class="field"><label for="published_at">Tanggal Publikasi</label><input class="control" id="published_at" type="date" name="published_at" value="<?= esc($record['published_at'] ?? date('Y-m-d'), 'attr') ?>" required></div>
        <div class="field">
            <label for="status">Status</label>
            <select class="control" id="status" name="status">
                <option value="published" <?= ($record['status'] ?? 'published') === 'published' ? 'selected' : '' ?>>published</option>
                <option value="draft" <?= ($record['status'] ?? '') === 'draft' ? 'selected' : '' ?>>draft</option>
            </select>
        </div>
        <div class="field"><label for="content">Isi Informasi</label><textarea class="control" id="content" name="content" rows="5" required><?= esc($record['content'] ?? '') ?></textarea></div>
        <div style="display:flex;gap:10px">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn btn-secondary" href="<?= esc(site_url('admin/campus-info'), 'attr') ?>">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
