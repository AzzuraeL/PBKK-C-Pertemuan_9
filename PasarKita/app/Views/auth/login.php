<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>
<div class="card pk-card mx-auto" style="max-width:440px">
    <div class="card-body p-4">
        <h1 class="h3 mb-2">Masuk ke PasarKita</h1>
        <p class="text-muted mb-4">Masuk sebagai pelanggan atau administrator toko.</p>
        <?php if (! empty($error)): ?><div class="alert alert-danger" role="alert"><?= esc($error) ?></div><?php endif ?>
        <form method="post" action="<?= esc(url_to('login.submit'), 'attr') ?>">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input class="form-control" id="email" type="email" name="email" value="<?= esc($email ?? '', 'attr') ?>" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label" for="password">Kata sandi</label>
                <input class="form-control" id="password" type="password" name="password" required>
            </div>
            <button class="btn btn-primary w-100" type="submit">Masuk</button>
        </form>
        <p class="text-muted small text-center mt-3 mb-0">Belum punya akun? <a href="<?= esc(url_to('register'), 'attr') ?>">Daftar di sini</a></p>
    </div>
</div>
<?= $this->endSection() ?>
