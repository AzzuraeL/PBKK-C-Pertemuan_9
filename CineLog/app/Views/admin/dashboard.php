<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="page-heading">
    <h1>Dasbor admin</h1>
    <p>Ringkasan arsip film pendek dan dokumenter CineLog.</p>
</div>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card stat-card h-100">
            <div class="card-body">
                <p class="text-muted mb-1">Total film</p>
                <p class="stat-number mb-3"><?= esc($total) ?></p>
                <a class="btn btn-primary" href="<?= esc(url_to('admin.films'), 'attr') ?>">Kelola film</a>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card recent-card h-100">
            <div class="card-body">
                <div class="section-heading mb-3">
                    <h2 class="h5 mb-0">Film terbaru</h2>
                    <a href="<?= esc(url_to('admin.create'), 'attr') ?>">Tambah film</a>
                </div>
                <?php if ($recent): ?>
                    <ul class="list-group list-group-flush">
                    <?php foreach ($recent as $film): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center gap-3 px-0">
                            <div>
                                <div class="fw-semibold"><?= esc($film['title']) ?></div>
                                <div class="small text-muted"><?= esc($film['director']) ?> · <?= esc($film['genre']) ?></div>
                            </div>
                            <a href="<?= esc(url_to('admin.edit', $film['id']), 'attr') ?>">Edit</a>
                        </li>
                    <?php endforeach ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted mb-0">Belum ada film.</p>
                <?php endif ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
