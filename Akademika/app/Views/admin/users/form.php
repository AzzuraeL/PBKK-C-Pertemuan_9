<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $editing = isset($record['id']); ?>
<div class="card">
    <form method="post" action="<?= esc($editing ? site_url('admin/users/' . $record['id']) : site_url('admin/users'), 'attr') ?>" class="form-grid">
        <?= csrf_field() ?>
        <div class="field">
            <label for="role_id">Peran (Role)</label>
            <select class="control" id="role_id" name="role_id" required>
                <?php foreach ($roles as $role): ?>
                    <option value="<?= esc($role['id'], 'attr') ?>" <?= (string) ($record['role_id'] ?? '') === (string) $role['id'] ? 'selected' : '' ?>><?= esc(ucfirst($role['name'])) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="field"><label for="username">Username</label><input class="control" id="username" name="username" value="<?= esc($record['username'] ?? '', 'attr') ?>"></div>
        <div class="field"><label for="email">Email</label><input class="control" id="email" type="email" name="email" value="<?= esc($record['email'] ?? '', 'attr') ?>" required><?php if (! empty($errors['email'])): ?><div class="field-error"><?= esc($errors['email']) ?></div><?php endif ?></div>
        <div class="field">
            <label for="password">Kata Sandi <?= $editing ? '(kosongkan jika tidak diubah)' : '' ?></label>
            <input class="control" id="password" type="password" name="password" <?= $editing ? '' : 'required minlength="8"' ?>>
            <?php if (! empty($errors['password'])): ?><div class="field-error"><?= esc($errors['password']) ?></div><?php endif ?>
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
            <a class="btn btn-secondary" href="<?= esc(site_url('admin/users'), 'attr') ?>">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
