<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php if (! empty($success)): ?><div class="alert alert-success" role="status"><?= esc($success) ?></div><?php endif ?>
<?php if (! empty($error)): ?><div class="alert alert-error" role="alert"><?= esc($error) ?></div><?php endif ?>
<div class="card">
    <form method="post" action="<?= esc(site_url('admin/campus-identity'), 'attr') ?>" class="form-grid">
        <?= csrf_field() ?>
        <div class="field"><label for="campus_name">Nama Perguruan Tinggi</label><input class="control" id="campus_name" name="campus_name" value="<?= esc($record['campus_name'] ?? '', 'attr') ?>" required></div>
        <div class="field"><label for="tagline">Slogan / Tagline</label><input class="control" id="tagline" name="tagline" value="<?= esc($record['tagline'] ?? '', 'attr') ?>" required></div>
        <div class="field"><label for="address">Alamat Kampus</label><input class="control" id="address" name="address" value="<?= esc($record['address'] ?? '', 'attr') ?>" required></div>
        <div class="field"><label for="email">Email Resmi</label><input class="control" id="email" type="email" name="email" value="<?= esc($record['email'] ?? '', 'attr') ?>" required></div>
        <div class="field"><label for="phone">Telepon</label><input class="control" id="phone" name="phone" value="<?= esc($record['phone'] ?? '', 'attr') ?>" required></div>
        <div class="field"><label for="website">Website</label><input class="control" id="website" name="website" value="<?= esc($record['website'] ?? '', 'attr') ?>"></div>
        <div><button class="btn btn-primary" type="submit">Simpan Identitas</button></div>
    </form>
</div>
<?= $this->endSection() ?>
