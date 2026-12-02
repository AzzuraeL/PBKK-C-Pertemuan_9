<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="section-heading page-heading">
    <div>
        <h1>Daftar film</h1>
        <p>Tambah, perbarui, dan hapus rekaman film di katalog.</p>
    </div>
    <a class="btn btn-primary" href="<?= esc(url_to('admin.create'), 'attr') ?>">Tambah film</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 admin-table">
            <thead>
                <tr>
                    <th scope="col">Judul</th>
                    <th scope="col">Sutradara</th>
                    <th scope="col">Genre</th>
                    <th scope="col">Tahun</th>
                    <th scope="col">Durasi</th>
                    <th scope="col">Tindakan</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($films): ?>
                <?php foreach ($films as $film): ?>
                <tr>
                    <td class="fw-semibold">
                        <a class="text-reset text-decoration-none" href="<?= esc(url_to('film', $film['id']), 'attr') ?>"><?= esc($film['title']) ?></a>
                    </td>
                    <td><?= esc($film['director']) ?></td>
                    <td><?= esc($film['genre']) ?></td>
                    <td><?= esc($film['release_year']) ?></td>
                    <td><?= esc($film['duration_minutes']) ?> mnt</td>
                    <td>
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            <a class="btn btn-sm btn-outline-primary" href="<?= esc(url_to('admin.edit', $film['id']), 'attr') ?>">Edit</a>
                            <details>
                                <summary class="btn btn-sm btn-outline-danger">Hapus</summary>
                                <form class="mt-2" action="<?= esc(url_to('admin.delete', $film['id']), 'attr') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-sm btn-danger" type="submit">Ya, hapus film</button>
                                </form>
                            </details>
                        </div>
                    </td>
                </tr>
                <?php endforeach ?>
            <?php else: ?>
                <tr><td class="text-muted py-4" colspan="6">Belum ada film.</td></tr>
            <?php endif ?>
            </tbody>
        </table>
    </div>
</div>
<?= $pager->links('default', 'bootstrap') ?>
<?= $this->endSection() ?>
