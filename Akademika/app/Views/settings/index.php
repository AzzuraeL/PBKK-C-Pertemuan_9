<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php if (! empty($success)): ?><div class="alert alert-success" role="status"><?= esc($success) ?></div><?php endif ?>
<?php if (! empty($error)): ?><div class="alert alert-error" role="alert"><?= esc($error) ?></div><?php endif ?>

<div class="portal-grid-2">
    <div class="card">
        <h2 style="margin-top:0">Profil Akun</h2>
        <form method="post" action="<?= esc(site_url('settings/profile'), 'attr') ?>" class="form-grid">
            <?= csrf_field() ?>
            <div class="field">
                <label for="email">Email</label>
                <input class="control" id="email" type="email" name="email" value="<?= esc($user['email'] ?? '', 'attr') ?>" required>
            </div>
            <div class="field">
                <label for="username">Username</label>
                <input class="control" id="username" name="username" value="<?= esc($user['username'] ?? '', 'attr') ?>">
            </div>
            <?php if (is_array($profile)): ?>
                <div class="field">
                    <label for="phone">Nomor Telepon</label>
                    <input class="control" id="phone" name="phone" value="<?= esc($profile['phone'] ?? '', 'attr') ?>">
                </div>
            <?php endif ?>
            <div><button class="btn btn-primary" type="submit">Simpan Profil</button></div>
        </form>
    </div>

    <div class="card">
        <h2 style="margin-top:0">Ubah Kata Sandi</h2>
        <form method="post" action="<?= esc(site_url('settings/password'), 'attr') ?>" class="form-grid">
            <?= csrf_field() ?>
            <div class="field">
                <label for="current_password">Kata sandi saat ini</label>
                <input class="control" id="current_password" type="password" name="current_password" required>
            </div>
            <div class="field">
                <label for="new_password">Kata sandi baru</label>
                <input class="control" id="new_password" type="password" name="new_password" minlength="8" required>
            </div>
            <div class="field">
                <label for="confirm_password">Konfirmasi kata sandi baru</label>
                <input class="control" id="confirm_password" type="password" name="confirm_password" minlength="8" required>
            </div>
            <div><button class="btn btn-primary" type="submit">Perbarui Kata Sandi</button></div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
