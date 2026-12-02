<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php if (! empty($success)): ?><div class="alert alert-success" role="status"><?= esc($success) ?></div><?php endif ?>
<?php if (! empty($error)): ?><div class="alert alert-error" role="alert"><?= esc($error) ?></div><?php endif ?>
<div class="card">
    <form method="post" action="<?= esc(site_url('admin/campus-about'), 'attr') ?>" class="form-grid">
        <?= csrf_field() ?>
        <div class="field"><label for="history">Sejarah Kampus</label><textarea class="control" id="history" name="history" rows="4" required><?= esc($record['history'] ?? '') ?></textarea></div>
        <div class="field"><label for="vision">Visi</label><textarea class="control" id="vision" name="vision" rows="3" required><?= esc($record['vision'] ?? '') ?></textarea></div>
        <div class="field"><label for="mission">Misi</label><textarea class="control" id="mission" name="mission" rows="4" required><?= esc($record['mission'] ?? '') ?></textarea></div>
        <div><button class="btn btn-primary" type="submit">Simpan Tentang Kampus</button></div>
    </form>
</div>
<?= $this->endSection() ?>
