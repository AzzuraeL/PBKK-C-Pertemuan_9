<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<div class="card account-panel mx-auto">
    <div class="card-body">
        <h1 class="h3 mb-2">Masuk</h1>
        <p class="text-muted mb-4">Masuk dengan akun CineLog Anda.</p>
        <?php if (! empty($error)): ?><div class="alert alert-danger" role="alert"><?= esc($error) ?></div><?php endif ?>
        <form action="<?= esc(url_to('login'), 'attr') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input class="form-control" id="email" type="email" name="email" value="<?= esc($email ?? '', 'attr') ?>" autocomplete="username" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label" for="password">Kata sandi</label>
                <input class="form-control" id="password" type="password" name="password" autocomplete="current-password" required>
            </div>
            <button class="btn btn-primary w-100" type="submit">Masuk</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
