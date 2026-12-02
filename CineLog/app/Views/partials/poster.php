<div class="poster-art<?= $film['poster_image'] ? ' poster-art-uploaded' : ' tone-' . ((int) $film['id'] % 4) ?>">
    <img src="<?= esc(url_to('poster', $film['id']), 'attr') ?>" alt="Poster <?= esc($film['title'], 'attr') ?>">
</div>
