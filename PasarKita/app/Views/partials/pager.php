<?php $pager->setSurroundCount(2); ?>
<?php if (count($pager->links()) > 1): ?>
<nav class="mt-4" aria-label="Halaman katalog">
    <ul class="pagination mb-0 flex-wrap">
        <?php if ($pager->hasPrevious()): ?><li class="page-item"><a class="page-link" href="<?= esc($pager->getPrevious(), 'attr') ?>">Sebelumnya</a></li><?php endif ?>
        <?php foreach ($pager->links() as $link): ?>
            <li class="page-item<?= $link['active'] ? ' active' : '' ?>">
                <?php if ($link['active']): ?><span class="page-link" aria-current="page"><?= esc($link['title']) ?></span><?php else: ?><a class="page-link" href="<?= esc($link['uri'], 'attr') ?>"><?= esc($link['title']) ?></a><?php endif ?>
            </li>
        <?php endforeach ?>
        <?php if ($pager->hasNext()): ?><li class="page-item"><a class="page-link" href="<?= esc($pager->getNext(), 'attr') ?>">Berikutnya</a></li><?php endif ?>
    </ul>
</nav>
<?php endif ?>
