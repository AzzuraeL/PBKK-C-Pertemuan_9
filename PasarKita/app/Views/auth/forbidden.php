<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>
<div class="card pk-card mx-auto" style="max-width:480px">
    <div class="card-body p-4">
        <h1 class="h3 mb-2">Akses Ditolak (403)</h1>
        <p class="text-muted mb-4">Halaman yang Anda minta hanya tersedia untuk peran akun yang sesuai.</p>
        <a class="btn btn-primary" href="<?= esc(url_to('home'), 'attr') ?>">Kembali ke Beranda</a>
    </div>
</div>
<?= $this->endSection() ?>
