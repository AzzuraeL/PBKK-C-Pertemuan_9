<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $editing = isset($record['id']); ?>
<div class="card">
    <form method="post" action="<?= esc($editing ? site_url('admin/lecturers/' . $record['id']) : site_url('admin/lecturers'), 'attr') ?>" class="form-grid">
        <?= csrf_field() ?>
        <div class="field"><label for="lecturer_number">NIP / NIDN</label><input class="control" id="lecturer_number" name="lecturer_number" value="<?= esc($record['lecturer_number'] ?? '', 'attr') ?>" required></div>
        <div class="field"><label for="full_name">Nama Lengkap & Gelar</label><input class="control" id="full_name" name="full_name" value="<?= esc($record['full_name'] ?? '', 'attr') ?>" required></div>
        <div class="field"><label for="expertise">Bidang Keahlian</label><input class="control" id="expertise" name="expertise" value="<?= esc($record['expertise'] ?? '', 'attr') ?>"></div>
        <div class="field"><label for="phone">Telepon</label><input class="control" id="phone" name="phone" value="<?= esc($record['phone'] ?? '', 'attr') ?>"></div>
        <?php if (! $editing): ?>
            <div class="field"><label for="email">Email Akun</label><input class="control" id="email" type="email" name="email" value="<?= esc($record['email'] ?? '', 'attr') ?>" required></div>
            <div class="field"><label for="password">Kata Sandi Awal</label><input class="control" id="password" type="password" name="password" minlength="8" required></div>
        <?php endif ?>
        <div style="display:flex;gap:10px">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn btn-secondary" href="<?= esc(site_url('admin/lecturers'), 'attr') ?>">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
