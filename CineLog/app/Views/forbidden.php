<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<div class="card account-panel mx-auto">
    <div class="card-body">
        <h1 class="h3 mb-2">Akses ditolak</h1>
        <p class="text-muted mb-4">Halaman pengelolaan CineLog hanya dapat dibuka dengan akun Admin.</p>
        <a class="btn btn-primary" href="<?= esc(url_to('films'), 'attr') ?>">Kembali ke katalog</a>
    </div>
</div>
<?= $this->endSection() ?>
