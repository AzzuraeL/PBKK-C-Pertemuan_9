<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $editing = isset($record['id']); ?>
<div class="card">
    <form method="post" action="<?= esc($editing ? site_url('admin/departments/' . $record['id']) : site_url('admin/departments'), 'attr') ?>" class="form-grid">
        <?= csrf_field() ?>
        <div class="field">
            <label for="code">Kode Jurusan</label>
            <input class="control" id="code" name="code" value="<?= esc($record['code'] ?? '', 'attr') ?>" required>
            <?php if (! empty($errors['code'])): ?><div class="field-error"><?= esc($errors['code']) ?></div><?php endif ?>
        </div>
        <div class="field">
            <label for="name">Nama Jurusan</label>
            <input class="control" id="name" name="name" value="<?= esc($record['name'] ?? '', 'attr') ?>" required>
            <?php if (! empty($errors['name'])): ?><div class="field-error"><?= esc($errors['name']) ?></div><?php endif ?>
        </div>
        <div class="field">
            <label for="status">Status</label>
            <select class="control" id="status" name="status">
                <option value="active" <?= ($record['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>active</option>
                <option value="inactive" <?= ($record['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>inactive</option>
            </select>
        </div>
        <div style="display:flex;gap:10px">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn btn-secondary" href="<?= esc(site_url('admin/departments'), 'attr') ?>">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
