<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<a class="back-link" href="<?= esc(url_to('films'), 'attr') ?>">← Kembali ke katalog</a>
<article class="card book-detail">
    <?= view('partials/poster', ['film' => $film]) ?>
    <div class="book-detail-body">
        <p class="film-genre mb-2"><?= esc($film['genre']) ?></p>
        <h1 class="mb-0"><?= esc($film['title']) ?></h1>
        <dl class="book-facts pb-3">
            <div><dt>Sutradara</dt><dd class="mb-0"><?= esc($film['director']) ?></dd></div>
            <div><dt>Tahun rilis</dt><dd class="mb-0"><?= esc($film['release_year']) ?></dd></div>
            <div><dt>Durasi</dt><dd class="mb-0"><?= esc($film['duration_minutes']) ?> menit</dd></div>
        </dl>
        <h2 class="h6 text-uppercase text-muted">Sinopsis</h2>
        <p class="description mb-0"><?= esc($film['synopsis']) ?></p>
    </div>
</article>
<?= $this->endSection() ?>
