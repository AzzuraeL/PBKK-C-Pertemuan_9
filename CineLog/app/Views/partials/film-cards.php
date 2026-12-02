<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
<?php foreach ($films as $film): ?>
    <div class="col">
        <article class="card h-100 collection-card">
            <?= view('partials/poster', ['film' => $film]) ?>
            <div class="card-body">
                <p class="film-genre mb-1"><?= esc($film['genre']) ?></p>
                <h3 class="card-title h5 mb-1">
                    <a class="stretched-link" href="<?= esc(url_to('film', $film['id']), 'attr') ?>"><?= esc($film['title']) ?></a>
                </h3>
                <p class="film-meta mb-0"><?= esc($film['director']) ?> <span>·</span> <?= esc($film['release_year']) ?> <span>·</span> <?= esc($film['duration_minutes']) ?> mnt</p>
            </div>
        </article>
    </div>
<?php endforeach ?>
</div>
