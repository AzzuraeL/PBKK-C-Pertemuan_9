<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Akademika</title>
    <link rel="stylesheet" href="<?= esc(base_url('assets/css/akademika.css'), 'attr') ?>">
</head>
<body class="login-shell">
<main class="login-card">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px">
        <span class="brand-badge">A</span>
        <div>
            <strong style="font-size:18px">Akademika SIAKAD</strong>
            <div style="font-size:12px;color:#64748b">Portal Admin, Dosen, dan Mahasiswa</div>
        </div>
    </div>
    <h1 style="margin:0 0 6px;font-size:22px">Masuk ke SIAKAD</h1>
    <p style="margin:0 0 18px;color:#64748b">Gunakan email dan kata sandi akun akademik Anda.</p>

    <?php if (! empty($authError)): ?><div class="alert alert-error" role="alert"><?= esc($authError) ?></div><?php endif ?>

    <form method="post" action="<?= esc(site_url('login'), 'attr') ?>" class="form-grid">
        <?= csrf_field() ?>
        <div class="field">
            <label for="email">Email</label>
            <input class="control" id="email" type="email" name="email" value="<?= esc($email ?? '', 'attr') ?>" required autofocus>
            <?php if (! empty($errors['email'])): ?><div class="field-error"><?= esc($errors['email']) ?></div><?php endif ?>
        </div>
        <div class="field">
            <label for="password">Kata sandi</label>
            <input class="control" id="password" type="password" name="password" required>
            <?php if (! empty($errors['password'])): ?><div class="field-error"><?= esc($errors['password']) ?></div><?php endif ?>
        </div>
        <button class="btn btn-primary" type="submit" style="width:100%">Masuk</button>
    </form>
    <div style="margin-top:16px;text-align:center">
        <a href="<?= esc(site_url('/'), 'attr') ?>" style="color:#0f766e;font-weight:600">← Kembali ke Portal Kampus</a>
    </div>
</main>
</body>
</html>
