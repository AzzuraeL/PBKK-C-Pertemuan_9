<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<div class="card account-panel mx-auto">
    <div class="card-body">
        <h1 class="h3 mb-2"><?= esc(service('account')->current()['name']) ?></h1>
        <p class="text-muted mb-4">Dengan peran User, Anda dapat melihat katalog dan detail film CineLog.</p>
        <a class="btn btn-primary" href="<?= esc(url_to('films'), 'attr') ?>">Buka katalog</a>
    </div>
</div>
<?= $this->endSection() ?>
