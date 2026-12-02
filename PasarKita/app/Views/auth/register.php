<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>
<div class="card pk-card mx-auto" style="max-width:480px">
    <div class="card-body p-4">
        <h1 class="h3 mb-2">Daftar Akun Pelanggan</h1>
        <p class="text-muted mb-4">Buat akun untuk menyimpan keranjang belanja dan memantau invoice pesanan.</p>
        <form method="post" action="<?= esc(url_to('register.submit'), 'attr') ?>">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label" for="name">Nama Lengkap</label>
                <input class="form-control<?= isset($errors['name']) ? ' is-invalid' : '' ?>" id="name" name="name" value="<?= esc($values['name'] ?? '', 'attr') ?>" required>
                <?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?= esc($errors['name']) ?></div><?php endif ?>
            </div>
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input class="form-control<?= isset($errors['email']) ? ' is-invalid' : '' ?>" id="email" type="email" name="email" value="<?= esc($values['email'] ?? '', 'attr') ?>" required>
                <?php if (isset($errors['email'])): ?><div class="invalid-feedback"><?= esc($errors['email']) ?></div><?php endif ?>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Kata sandi</label>
                <input class="form-control<?= isset($errors['password']) ? ' is-invalid' : '' ?>" id="password" type="password" name="password" minlength="8" required>
                <?php if (isset($errors['password'])): ?><div class="invalid-feedback"><?= esc($errors['password']) ?></div><?php endif ?>
            </div>
            <div class="mb-4">
                <label class="form-label" for="password_confirmation">Konfirmasi Kata Sandi</label>
                <input class="form-control<?= isset($errors['confirm']) ? ' is-invalid' : '' ?>" id="password_confirmation" type="password" name="password_confirmation" minlength="8" required>
                <?php if (isset($errors['confirm'])): ?><div class="invalid-feedback"><?= esc($errors['confirm']) ?></div><?php endif ?>
            </div>
            <button class="btn btn-primary w-100" type="submit">Daftar Sekarang</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
