<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $editing = isset($record['id']); ?>
<div class="card">
    <form method="post" action="<?= esc($editing ? site_url('admin/students/' . $record['id']) : site_url('admin/students'), 'attr') ?>" class="form-grid">
        <?= csrf_field() ?>
        <div class="field"><label for="student_number">NIM</label><input class="control" id="student_number" name="student_number" value="<?= esc($record['student_number'] ?? '', 'attr') ?>" required><?php if (! empty($errors['student_number'])): ?><div class="field-error"><?= esc($errors['student_number']) ?></div><?php endif ?></div>
        <div class="field"><label for="full_name">Nama Lengkap</label><input class="control" id="full_name" name="full_name" value="<?= esc($record['full_name'] ?? '', 'attr') ?>" required></div>
        <div class="field">
            <label for="study_program_id">Program Studi</label>
            <select class="control" id="study_program_id" name="study_program_id" required>
                <?php foreach ($programs as $p): ?>
                    <option value="<?= esc($p['id'], 'attr') ?>" <?= (string) ($record['study_program_id'] ?? '') === (string) $p['id'] ? 'selected' : '' ?>><?= esc($p['code'] . ' — ' . $p['name']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <?php if (! $editing): ?>
            <div class="field"><label for="email">Email Akun</label><input class="control" id="email" type="email" name="email" value="<?= esc($record['email'] ?? '', 'attr') ?>" required><?php if (! empty($errors['email'])): ?><div class="field-error"><?= esc($errors['email']) ?></div><?php endif ?></div>
            <div class="field"><label for="password">Kata Sandi Awal</label><input class="control" id="password" type="password" name="password" minlength="8" required></div>
        <?php endif ?>
        <div class="field"><label for="phone">Telepon</label><input class="control" id="phone" name="phone" value="<?= esc($record['phone'] ?? '', 'attr') ?>"></div>
        <div class="field"><label for="address">Alamat</label><textarea class="control" id="address" name="address" rows="2"><?= esc($record['address'] ?? '') ?></textarea></div>
        <div style="display:flex;gap:10px">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn btn-secondary" href="<?= esc(site_url('admin/students'), 'attr') ?>">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
