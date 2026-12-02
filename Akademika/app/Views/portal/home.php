<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($profile['campus_name'] ?? 'Akademika') ?></title>
    <link rel="stylesheet" href="<?= esc(base_url('assets/css/akademika.css'), 'attr') ?>">
</head>
<body>
<header class="portal-header">
    <nav class="portal-nav">
        <a class="portal-brand" href="<?= esc(site_url('/'), 'attr') ?>">
            <span class="brand-badge">A</span>
            <span>Akademika</span>
        </a>
        <div class="portal-links">
            <a href="#tentang">Tentang Kampus</a>
            <a href="#jurusan">Jurusan & Prodi</a>
            <a href="#informasi">Informasi Kampus</a>
            <a href="#hubungi-kami">Hubungi Kami</a>
            <a class="btn btn-primary btn-sm" href="<?= esc(site_url('login'), 'attr') ?>">Masuk SIAKAD</a>
        </div>
    </nav>
</header>

<section class="portal-hero">
    <div class="portal-container">
        <h1><?= esc($profile['campus_name']) ?></h1>
        <p><?= esc($profile['tagline']) ?></p>
        <div style="display:flex;gap:12px;flex-wrap:wrap">
            <a class="btn btn-secondary" href="<?= esc(site_url('login'), 'attr') ?>">Portal Login Admin / Dosen / Mahasiswa</a>
            <a class="btn btn-primary" style="border:1px solid #99f6e4" href="#informasi">Lihat Pengumuman Akademik</a>
        </div>
    </div>
</section>

<main class="portal-container">
    <section class="portal-section" id="tentang">
        <h2>Tentang Kampus</h2>
        <p class="section-sub"><?= esc($profile['address']) ?> · <?= esc($profile['email']) ?> · <?= esc($profile['phone']) ?></p>
        <div class="portal-grid-3">
            <article class="card">
                <h3 style="margin-top:0">Sejarah</h3>
                <p style="margin-bottom:0;color:#475569"><?= nl2br(esc($profile['history'])) ?></p>
            </article>
            <article class="card">
                <h3 style="margin-top:0">Visi</h3>
                <p style="margin-bottom:0;color:#475569"><?= nl2br(esc($profile['vision'])) ?></p>
            </article>
            <article class="card">
                <h3 style="margin-top:0">Misi</h3>
                <p style="margin-bottom:0;color:#475569"><?= nl2br(esc($profile['mission'])) ?></p>
            </article>
        </div>
    </section>

    <section class="portal-section" id="jurusan">
        <h2>Jurusan & Program Studi</h2>
        <p class="section-sub">Struktur jurusan dan program studi aktif di <?= esc($profile['campus_name']) ?>.</p>
        <div class="portal-grid-2">
            <div class="card">
                <h3 style="margin-top:0">Daftar Jurusan</h3>
                <ul>
                    <?php foreach ($departments as $dept): ?>
                        <li><strong><?= esc($dept['code']) ?></strong> — <?= esc($dept['name']) ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
            <div class="card">
                <h3 style="margin-top:0">Daftar Program Studi</h3>
                <ul>
                    <?php foreach ($programs as $prog): ?>
                        <li><strong><?= esc($prog['code']) ?></strong> — <?= esc($prog['name']) ?> <?= ! empty($prog['department_name']) ? '(' . esc($prog['department_name']) . ')' : '' ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
        </div>
    </section>

    <section class="portal-section" id="informasi">
        <h2>Informasi Kampus</h2>
        <p class="section-sub">Berita akademik dan pengumuman terbaru.</p>
        <div class="portal-grid-3">
            <?php foreach ($posts as $post): ?>
                <article class="card">
                    <span class="badge badge-published"><?= esc($post['category']) ?></span>
                    <h3 style="margin:10px 0 6px"><?= esc($post['title']) ?></h3>
                    <small style="color:#64748b;display:block;margin-bottom:8px"><?= esc($post['published_at']) ?></small>
                    <p style="margin:0;color:#475569"><?= esc($post['content']) ?></p>
                </article>
            <?php endforeach ?>
        </div>
    </section>

    <section class="portal-section" id="hubungi-kami" style="border-bottom:0">
        <h2>Hubungi Kami</h2>
        <p class="section-sub">Kirim pertanyaan atau masukan ke sekretariat akademik kampus.</p>
        <?php if (! empty($success)): ?><div class="alert alert-success" role="status"><?= esc($success) ?></div><?php endif ?>
        <?php if (! empty($error)): ?><div class="alert alert-error" role="alert"><?= esc($error) ?></div><?php endif ?>
        <div class="card" style="max-width:680px">
            <form method="post" action="<?= esc(site_url('contact'), 'attr') ?>" class="form-grid">
                <?= csrf_field() ?>
                <div class="field">
                    <label for="sender_name">Nama lengkap</label>
                    <input class="control" id="sender_name" name="sender_name" required>
                </div>
                <div class="field">
                    <label for="sender_email">Email</label>
                    <input class="control" id="sender_email" type="email" name="sender_email" required>
                </div>
                <div class="field">
                    <label for="subject">Subjek</label>
                    <input class="control" id="subject" name="subject" required>
                </div>
                <div class="field">
                    <label for="message">Pesan</label>
                    <textarea class="control" id="message" name="message" rows="4" required></textarea>
                </div>
                <div><button class="btn btn-primary" type="submit">Kirim Pesan</button></div>
            </form>
        </div>
    </section>
</main>

<footer style="background:#fff;border-top:1px solid #e2e8f0;padding:18px 20px;text-align:center;color:#64748b">
    <?= esc($profile['campus_name']) ?> · <?= esc($profile['website']) ?> · Sistem Informasi Akademik
</footer>
</body>
</html>
