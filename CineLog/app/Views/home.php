<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<section class="welcome">
    <div>
        <h1>Temukan film pilihan</h1>
        <p>Jelajahi arsip film pendek, dokumenter, dan karya eksperimental independen di katalog CineLog.</p>
        <a class="btn btn-light btn-lg" href="<?= esc(url_to('films'), 'attr') ?>">Jelajahi katalog</a>
    </div>
    <img src="<?= esc(base_url('assets/img/poster-placeholder.png'), 'attr') ?>" alt="">
</section>

<section class="home-collection">
    <div class="section-heading">
        <h2 class="h4 mb-0">Kurasi pilihan</h2>
        <a href="<?= esc(url_to('films'), 'attr') ?>">Lihat semua</a>
    </div>
    <?= $films ? view('partials/film-cards', ['films' => $films]) : '<p class="text-muted">Belum ada film di katalog.</p>' ?>
</section>
<?= $this->endSection() ?>
