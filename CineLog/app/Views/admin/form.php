<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$editing = $film !== null;
$value = static fn (string $key): string => (string) ($values[$key] ?? ($film[$key] ?? ''));
?>
<div class="section-heading page-heading">
    <div>
        <h1><?= $editing ? 'Edit film' : 'Tambah film' ?></h1>
        <p><?= $editing ? 'Perbarui informasi dan poster film.' : 'Lengkapi informasi film baru untuk katalog.' ?></p>
    </div>
    <a class="btn btn-outline-primary" href="<?= esc(url_to('admin.films'), 'attr') ?>">Kembali ke daftar</a>
</div>

<?php if (! empty($errors['form'])): ?>
    <div class="alert alert-danger" role="alert"><?= esc($errors['form']) ?></div>
<?php endif ?>

<div class="card admin-form">
    <div class="card-body">
        <form action="<?= esc($editing ? url_to('admin.update', $film['id']) : url_to('admin.store'), 'attr') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="mb-3">
                        <label class="form-label" for="title">Judul film</label>
                        <input class="form-control<?= isset($errors['title']) ? ' is-invalid' : '' ?>" id="title" type="text" name="title" value="<?= esc($value('title'), 'attr') ?>" maxlength="150" required>
                        <?php if (isset($errors['title'])): ?><div class="invalid-feedback"><?= esc($errors['title']) ?></div><?php endif ?>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label" for="director">Sutradara</label>
                            <input class="form-control<?= isset($errors['director']) ? ' is-invalid' : '' ?>" id="director" type="text" name="director" value="<?= esc($value('director'), 'attr') ?>" maxlength="100" required>
                            <?php if (isset($errors['director'])): ?><div class="invalid-feedback"><?= esc($errors['director']) ?></div><?php endif ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="genre">Genre</label>
                            <input class="form-control<?= isset($errors['genre']) ? ' is-invalid' : '' ?>" id="genre" type="text" name="genre" value="<?= esc($value('genre'), 'attr') ?>" maxlength="60" required>
                            <?php if (isset($errors['genre'])): ?><div class="invalid-feedback"><?= esc($errors['genre']) ?></div><?php endif ?>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label" for="release_year">Tahun rilis</label>
                            <input class="form-control<?= isset($errors['release_year']) ? ' is-invalid' : '' ?>" id="release_year" type="number" name="release_year" value="<?= esc($value('release_year'), 'attr') ?>" min="1900" max="<?= esc(date('Y'), 'attr') ?>" required>
                            <?php if (isset($errors['release_year'])): ?><div class="invalid-feedback"><?= esc($errors['release_year']) ?></div><?php endif ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="duration_minutes">Durasi (menit)</label>
                            <input class="form-control<?= isset($errors['duration_minutes']) ? ' is-invalid' : '' ?>" id="duration_minutes" type="number" name="duration_minutes" value="<?= esc($value('duration_minutes'), 'attr') ?>" min="1" max="600" required>
                            <?php if (isset($errors['duration_minutes'])): ?><div class="invalid-feedback"><?= esc($errors['duration_minutes']) ?></div><?php endif ?>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="synopsis">Sinopsis</label>
                        <textarea class="form-control<?= isset($errors['synopsis']) ? ' is-invalid' : '' ?>" id="synopsis" name="synopsis" rows="5" maxlength="2000" required><?= esc($value('synopsis')) ?></textarea>
                        <?php if (isset($errors['synopsis'])): ?><div class="invalid-feedback"><?= esc($errors['synopsis']) ?></div><?php endif ?>
                    </div>
                </div>
                <div class="col-lg-4">
                    <?php if ($editing): ?>
                        <p class="form-label">Poster saat ini</p>
                        <div class="mb-3"><?= view('partials/poster', ['film' => $film]) ?></div>
                    <?php endif ?>
                    <div class="mb-3">
                        <label class="form-label" for="poster">Poster film (opsional)</label>
                        <input class="form-control<?= isset($errors['poster']) ? ' is-invalid' : '' ?>" id="poster" type="file" name="poster" accept="image/jpeg,image/png,image/webp" aria-describedby="poster-help<?= isset($errors['poster']) ? ' poster-error' : '' ?>">
                        <div class="form-text" id="poster-help">Format JPG, PNG, atau WebP maksimal 2 MB.</div>
                        <?php if (isset($errors['poster'])): ?><div class="invalid-feedback" id="poster-error"><?= esc($errors['poster']) ?></div><?php endif ?>
                    </div>
                </div>
            </div>
            <button class="btn btn-primary" type="submit"><?= $editing ? 'Simpan perubahan' : 'Simpan film' ?></button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
